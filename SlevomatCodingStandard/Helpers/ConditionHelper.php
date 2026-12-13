<?php declare(strict_types = 1);

namespace SlevomatCodingStandard\Helpers;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Util\Tokens;
use function array_filter;
use function array_key_exists;
use function array_merge;
use function array_values;
use function count;
use function in_array;
use function preg_replace;
use function sprintf;
use function strtolower;
use function trim;
use const T_BITWISE_AND;
use const T_BITWISE_OR;
use const T_BITWISE_XOR;
use const T_BOOLEAN_AND;
use const T_BOOLEAN_NOT;
use const T_BOOLEAN_OR;
use const T_COALESCE;
use const T_GREATER_THAN;
use const T_INLINE_THEN;
use const T_INSTANCEOF;
use const T_IS_EQUAL;
use const T_IS_GREATER_OR_EQUAL;
use const T_IS_IDENTICAL;
use const T_IS_NOT_EQUAL;
use const T_IS_NOT_IDENTICAL;
use const T_IS_SMALLER_OR_EQUAL;
use const T_LESS_THAN;
use const T_LOGICAL_AND;
use const T_LOGICAL_OR;
use const T_LOGICAL_XOR;
use const T_OPEN_PARENTHESIS;
use const T_STRING_CONCAT;

/**
 * @internal
 */
class ConditionHelper
{

	private const COMPARISON_REPLACEMENTS = [
		T_IS_EQUAL => '!=',
		T_IS_NOT_EQUAL => '==',
		T_IS_IDENTICAL => '!==',
		T_IS_NOT_IDENTICAL => '===',
		T_IS_GREATER_OR_EQUAL => '<',
		T_IS_SMALLER_OR_EQUAL => '>',
		T_GREATER_THAN => '<=',
		T_LESS_THAN => '>=',
	];

	private const BOOLEAN_OPERATOR_REPLACEMENTS = [
		T_BOOLEAN_AND => '||',
		T_BOOLEAN_OR => '&&',
		T_LOGICAL_AND => 'or',
		T_LOGICAL_OR => 'and',
	];

	public static function conditionReturnsBoolean(
		File $phpcsFile,
		int $conditionBoundaryStartPointer,
		int $conditionBoundaryEndPointer
	): bool
	{
		$tokens = $phpcsFile->getTokens();

		$conditionContent = strtolower(
			trim(TokenHelper::getContent($phpcsFile, $conditionBoundaryStartPointer, $conditionBoundaryEndPointer)),
		);

		if ($conditionContent === 'false' || $conditionContent === 'true') {
			return true;
		}

		// "$a ?? $b === $c" is "$a ?? ($b === $c)"
		$operatorPointers = self::getOperatorPointers($phpcsFile, $conditionBoundaryStartPointer, $conditionBoundaryEndPointer);
		if (self::filterPointers($phpcsFile, $operatorPointers, [T_COALESCE, T_INLINE_THEN]) !== []) {
			return false;
		}

		$actualPointer = $conditionBoundaryStartPointer;

		do {
			$actualPointer = TokenHelper::findNext(
				$phpcsFile,
				array_merge(
					[T_OPEN_PARENTHESIS, T_LESS_THAN, T_GREATER_THAN],
					Tokens::BOOLEAN_OPERATORS,
					Tokens::EQUALITY_TOKENS,
				),
				$actualPointer,
				$conditionBoundaryEndPointer + 1,
			);

			if ($actualPointer === null) {
				break;
			}

			if ($tokens[$actualPointer]['code'] === T_OPEN_PARENTHESIS) {
				$actualPointer = $tokens[$actualPointer]['parenthesis_closer'];
				continue;
			}

			return true;

		} while (true);

		return false;
	}

	public static function getNegativeCondition(
		File $phpcsFile,
		int $conditionBoundaryStartPointer,
		int $conditionBoundaryEndPointer,
		bool $nested = false
	): string
	{
		/** @var int $conditionStartPointer */
		$conditionStartPointer = TokenHelper::findNextEffective($phpcsFile, $conditionBoundaryStartPointer);
		/** @var int $conditionEndPointer */
		$conditionEndPointer = TokenHelper::findPreviousEffective($phpcsFile, $conditionBoundaryEndPointer);

		$tokens = $phpcsFile->getTokens();
		if (
			$tokens[$conditionStartPointer]['code'] === T_OPEN_PARENTHESIS
			&& $tokens[$conditionStartPointer]['parenthesis_closer'] === $conditionEndPointer
		) {
			/** @var int $conditionStartPointer */
			$conditionStartPointer = TokenHelper::findNextEffective($phpcsFile, $conditionStartPointer + 1);
			/** @var int $conditionEndPointer */
			$conditionEndPointer = TokenHelper::findPreviousEffective($phpcsFile, $conditionEndPointer - 1);
		}

		return sprintf(
			'%s%s%s',
			$conditionBoundaryStartPointer !== $conditionStartPointer
				? TokenHelper::getContent(
					$phpcsFile,
					$conditionBoundaryStartPointer,
					$conditionStartPointer - 1,
				)
				: '',
			self::getNegativeConditionPart($phpcsFile, $conditionStartPointer, $conditionEndPointer, $nested),
			$conditionBoundaryEndPointer !== $conditionEndPointer
				? TokenHelper::getContent(
					$phpcsFile,
					$conditionEndPointer + 1,
					$conditionBoundaryEndPointer,
				)
				: '',
		);
	}

	private static function getNegativeConditionPart(
		File $phpcsFile,
		int $conditionBoundaryStartPointer,
		int $conditionBoundaryEndPointer,
		bool $nested
	): string
	{
		$tokens = $phpcsFile->getTokens();

		$condition = TokenHelper::getContent($phpcsFile, $conditionBoundaryStartPointer, $conditionBoundaryEndPointer);

		if (strtolower($condition) === 'true') {
			return 'false';
		}
		if (strtolower($condition) === 'false') {
			return 'true';
		}

		// Operators inside parentheses are part of an operand
		$operatorPointers = self::getOperatorPointers($phpcsFile, $conditionBoundaryStartPointer, $conditionBoundaryEndPointer);

		if (self::containsOperatorWithLowerPrecedenceThanBoolean($phpcsFile, $operatorPointers)) {
			return sprintf('!(%s)', $condition);
		}

		$booleanPointers = self::filterPointers($phpcsFile, $operatorPointers, Tokens::BOOLEAN_OPERATORS);
		if ($booleanPointers !== []) {
			return self::getNegativeLogicalCondition(
				$phpcsFile,
				$conditionBoundaryStartPointer,
				$conditionBoundaryEndPointer,
				$booleanPointers,
			);
		}

		// Have lower precedence than comparison
		if (self::filterPointers($phpcsFile, $operatorPointers, [T_BITWISE_AND, T_BITWISE_OR, T_BITWISE_XOR]) !== []) {
			return sprintf('!(%s)', $condition);
		}

		$comparisonPointers = self::filterPointers($phpcsFile, $operatorPointers, Tokens::COMPARISON_TOKENS);
		if (
			count($comparisonPointers) === 1
			&& array_key_exists($tokens[$comparisonPointers[0]]['code'], self::COMPARISON_REPLACEMENTS)
		) {
			return sprintf(
				'%s%s%s',
				TokenHelper::getContent($phpcsFile, $conditionBoundaryStartPointer, $comparisonPointers[0] - 1),
				self::COMPARISON_REPLACEMENTS[$tokens[$comparisonPointers[0]]['code']],
				TokenHelper::getContent($phpcsFile, $comparisonPointers[0] + 1, $conditionBoundaryEndPointer),
			);
		}

		$instanceofPointers = self::filterPointers($phpcsFile, $operatorPointers, [T_INSTANCEOF]);
		if (count($operatorPointers) > count($instanceofPointers)) {
			return sprintf('!(%s)', $condition);
		}

		/** @var int $pointerAfterConditionStart */
		$pointerAfterConditionStart = TokenHelper::findNextEffective($phpcsFile, $conditionBoundaryStartPointer);
		if ($tokens[$pointerAfterConditionStart]['code'] !== T_BOOLEAN_NOT) {
			return sprintf($instanceofPointers !== [] ? '!(%s)' : '!%s', $condition);
		}

		/** @var int $pointerAfterBooleanNot */
		$pointerAfterBooleanNot = TokenHelper::findNextEffective($phpcsFile, $pointerAfterConditionStart + 1);
		if (
			$tokens[$pointerAfterBooleanNot]['code'] !== T_OPEN_PARENTHESIS
			|| $tokens[$pointerAfterBooleanNot]['parenthesis_closer'] !== $conditionBoundaryEndPointer
		) {
			return self::removeBooleanNot($condition);
		}

		if ($nested) {
			$nestedOperatorPointers = self::getOperatorPointers($phpcsFile, $pointerAfterBooleanNot + 1, $conditionBoundaryEndPointer - 1);
			if (
				self::containsOperatorWithLowerPrecedenceThanBoolean($phpcsFile, $nestedOperatorPointers)
				|| self::filterPointers($phpcsFile, $nestedOperatorPointers, Tokens::BOOLEAN_OPERATORS) !== []
			) {
				return self::removeBooleanNot($condition);
			}
		}

		return TokenHelper::getContent($phpcsFile, $pointerAfterBooleanNot + 1, $conditionBoundaryEndPointer - 1);
	}

	private static function removeBooleanNot(string $condition): string
	{
		return preg_replace('~^!\\s*~', '', $condition);
	}

	/**
	 * @param list<int> $booleanPointers
	 */
	private static function getNegativeLogicalCondition(
		File $phpcsFile,
		int $conditionBoundaryStartPointer,
		int $conditionBoundaryEndPointer,
		array $booleanPointers
	): string
	{
		$tokens = $phpcsFile->getTokens();

		$booleanCode = $tokens[$booleanPointers[0]]['code'];
		if (
			$booleanCode === T_LOGICAL_XOR
			|| count(self::filterPointers($phpcsFile, $booleanPointers, [$booleanCode])) !== count($booleanPointers)
		) {
			return sprintf('!(%s)', TokenHelper::getContent($phpcsFile, $conditionBoundaryStartPointer, $conditionBoundaryEndPointer));
		}

		$negativeCondition = '';
		$nestedConditionStartPointer = $conditionBoundaryStartPointer;

		foreach ($booleanPointers as $booleanPointer) {
			$negativeCondition .= self::getNegativeCondition($phpcsFile, $nestedConditionStartPointer, $booleanPointer - 1, true);
			$negativeCondition .= self::BOOLEAN_OPERATOR_REPLACEMENTS[$booleanCode];

			$nestedConditionStartPointer = $booleanPointer + 1;
		}

		return $negativeCondition . self::getNegativeCondition(
			$phpcsFile,
			$nestedConditionStartPointer,
			$conditionBoundaryEndPointer,
			true,
		);
	}

	/**
	 * @param list<int> $operatorPointers
	 */
	private static function containsOperatorWithLowerPrecedenceThanBoolean(File $phpcsFile, array $operatorPointers): bool
	{
		return self::filterPointers(
			$phpcsFile,
			$operatorPointers,
			array_merge([T_COALESCE, T_INLINE_THEN], Tokens::ASSIGNMENT_TOKENS),
		) !== [];
	}

	/**
	 * @param list<int> $pointers
	 * @param array<int|string, int|string> $tokenCodes
	 * @return list<int>
	 */
	private static function filterPointers(File $phpcsFile, array $pointers, array $tokenCodes): array
	{
		$tokens = $phpcsFile->getTokens();

		return array_values(
			array_filter($pointers, static fn (int $pointer): bool => in_array($tokens[$pointer]['code'], $tokenCodes, true)),
		);
	}

	/**
	 * Returns only operators that are not inside parentheses, arrays, closures, etc.
	 *
	 * @return list<int>
	 */
	private static function getOperatorPointers(File $phpcsFile, int $startPointer, int $endPointer): array
	{
		$tokens = $phpcsFile->getTokens();

		$operatorCodes = array_merge(
			Tokens::OPERATORS,
			Tokens::COMPARISON_TOKENS,
			Tokens::BOOLEAN_OPERATORS,
			Tokens::ASSIGNMENT_TOKENS,
			[T_INLINE_THEN, T_INSTANCEOF, T_STRING_CONCAT],
		);

		$operatorPointers = [];

		for ($i = $startPointer; $i <= $endPointer; $i++) {
			$closerPointer = $tokens[$i]['parenthesis_closer'] ?? $tokens[$i]['bracket_closer'] ?? $tokens[$i]['scope_closer'] ?? $i;

			if ($closerPointer > $i) {
				$i = $closerPointer;
			} elseif (in_array($tokens[$i]['code'], $operatorCodes, true)) {
				$operatorPointers[] = $i;
			}
		}

		return $operatorPointers;
	}

}
