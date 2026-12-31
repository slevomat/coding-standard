<?php declare(strict_types = 1);

namespace SlevomatCodingStandard\Helpers;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Util\Tokens;
use function array_diff;
use function array_key_exists;
use function array_merge;
use function array_values;
use function count;
use function in_array;
use const T_ANON_CLASS;
use const T_CASE;
use const T_CLOSE_CURLY_BRACKET;
use const T_CLOSE_PARENTHESIS;
use const T_CLOSE_SHORT_ARRAY;
use const T_CLOSE_SQUARE_BRACKET;
use const T_CLOSE_TAG;
use const T_CLOSURE;
use const T_COLON;
use const T_COMMA;
use const T_DOUBLE_ARROW;
use const T_ECHO;
use const T_FN;
use const T_FN_ARROW;
use const T_INCLUDE;
use const T_INCLUDE_ONCE;
use const T_INLINE_ELSE;
use const T_INLINE_THEN;
use const T_LOGICAL_AND;
use const T_LOGICAL_OR;
use const T_LOGICAL_XOR;
use const T_MATCH;
use const T_MATCH_ARROW;
use const T_OPEN_CURLY_BRACKET;
use const T_OPEN_PARENTHESIS;
use const T_OPEN_SHORT_ARRAY;
use const T_OPEN_SQUARE_BRACKET;
use const T_OPEN_TAG;
use const T_OPEN_TAG_WITH_ECHO;
use const T_PRINT;
use const T_REQUIRE;
use const T_REQUIRE_ONCE;
use const T_RETURN;
use const T_SEMICOLON;
use const T_THROW;
use const T_WHITESPACE;
use const T_YIELD;
use const T_YIELD_FROM;

/**
 * @internal
 */
class TernaryOperatorHelper
{

	public static function is(File $phpcsFile, int $pointer): bool
	{
		$previousPointer = TokenHelper::findPreviousEffective($phpcsFile, $pointer - 1);

		return $phpcsFile->getTokens()[$previousPointer]['code'] !== T_OPEN_PARENTHESIS;
	}

	public static function isConditionOfTernaryOperator(File $phpcsFile, int $pointer): bool
	{
		$inlineThenPointer = TokenHelper::findNext($phpcsFile, T_INLINE_THEN, $pointer + 1);

		if ($inlineThenPointer === null) {
			return false;
		}

		$startPointer = self::getStartPointer($phpcsFile, $inlineThenPointer);

		return $startPointer <= $pointer;
	}

	public static function getElsePointer(File $phpcsFile, int $inlineThenPointer): int
	{
		$tokens = $phpcsFile->getTokens();

		$pointer = $inlineThenPointer;
		do {
			$pointer = TokenHelper::findNext(
				$phpcsFile,
				[T_INLINE_THEN, T_INLINE_ELSE, T_OPEN_PARENTHESIS, T_OPEN_SHORT_ARRAY, T_OPEN_SQUARE_BRACKET],
				$pointer + 1,
			);

			if ($tokens[$pointer]['code'] === T_OPEN_PARENTHESIS) {
				$pointer = $tokens[$pointer]['parenthesis_closer'];
				continue;
			}

			if (in_array($tokens[$pointer]['code'], [T_OPEN_SHORT_ARRAY, T_OPEN_SQUARE_BRACKET], true)) {
				$pointer = $tokens[$pointer]['bracket_closer'];
				continue;
			}

			if ($tokens[$pointer]['code'] === T_INLINE_THEN && ScopeHelper::isInSameScope($phpcsFile, $inlineThenPointer, $pointer)) {
				$pointer = self::getElsePointer($phpcsFile, $pointer);
				continue;
			}

			if (ScopeHelper::isInSameScope($phpcsFile, $inlineThenPointer, $pointer)) {
				break;
			}
		} while ($pointer !== null);

		return $pointer;
	}

	public static function getStartPointer(File $phpcsFile, int $inlineThenPointer): int
	{
		$tokens = $phpcsFile->getTokens();

		$pointerBeforeCondition = $inlineThenPointer;
		$nestedTernaryOperatorsCount = 0;

		while ($pointerBeforeCondition > 0) {
			$pointerBeforeCondition--;
			$token = $tokens[$pointerBeforeCondition];

			// Skip content of parentheses, arrays, closures and so on
			if ($token['code'] === T_CLOSE_CURLY_BRACKET) {
				$scopeOpener = $tokens[$pointerBeforeCondition]['scope_opener'] ?? $tokens[$pointerBeforeCondition]['bracket_opener'] ?? null;
				if ($scopeOpener !== null && !self::isEndOfStatement($phpcsFile, $pointerBeforeCondition)) {
					$scopeCondition = $tokens[$pointerBeforeCondition]['scope_condition'] ?? $tokens[$scopeOpener]['scope_condition'] ?? null;
					$pointerBeforeCondition = $scopeCondition !== null
						&& in_array($tokens[$scopeCondition]['code'], [T_ANON_CLASS, T_CLOSURE, T_MATCH], true)
						? $scopeCondition
						: $scopeOpener;
					continue;
				}
			} else {
				$openerPointer = $tokens[$pointerBeforeCondition]['parenthesis_opener'] ?? $tokens[$pointerBeforeCondition]['bracket_opener'] ?? null;
				if ($openerPointer !== null && $openerPointer < $pointerBeforeCondition) {
					$pointerBeforeCondition = $openerPointer;
					continue;
				}
			}

			// "?:" in "$a ?: $b ? 1 : 2" is part of the condition
			if ($token['code'] === T_INLINE_ELSE) {
				$nestedTernaryOperatorsCount++;
				continue;
			}

			if ($token['code'] === T_INLINE_THEN && $nestedTernaryOperatorsCount > 0) {
				$nestedTernaryOperatorsCount--;
				continue;
			}

			if (in_array($token['code'], self::getTokenCodesBeforeCondition(), true)) {
				break;
			}
		}

		return TokenHelper::findNextEffective($phpcsFile, $pointerBeforeCondition + 1);
	}

	public static function getEndPointer(File $phpcsFile, int $inlineThenPointer, int $inlineElsePointer): int
	{
		$tokens = $phpcsFile->getTokens();

		$pointerAfterInlineElseEnd = $inlineElsePointer;
		$hasNestedExpressionPrefix = false;
		$logicalOperandTernaryDepth = null;
		$nestedTernaryDepth = 0;
		/** @var list<int|string> $searchTokens */
		$searchTokens = array_merge(
			[
				T_SEMICOLON,
				T_CLOSE_TAG,
				T_COLON,
				T_COMMA,
				T_DOUBLE_ARROW,
				T_MATCH_ARROW,
				T_CLOSE_PARENTHESIS,
				T_CLOSE_SHORT_ARRAY,
				T_CLOSE_SQUARE_BRACKET,
				T_CLOSE_CURLY_BRACKET,
				T_OPEN_PARENTHESIS,
				T_OPEN_SHORT_ARRAY,
				T_OPEN_SQUARE_BRACKET,
				T_OPEN_CURLY_BRACKET,
				T_INLINE_THEN,
				T_INLINE_ELSE,
				T_LOGICAL_AND,
				T_LOGICAL_OR,
				T_LOGICAL_XOR,
				T_CLOSURE,
				T_ANON_CLASS,
				T_FN,
				T_THROW,
				T_YIELD,
				T_YIELD_FROM,
				T_PRINT,
				T_INCLUDE,
				T_INCLUDE_ONCE,
				T_REQUIRE,
				T_REQUIRE_ONCE,
			],
			array_values(Tokens::$assignmentTokens),
		);
		do {
			$pointerAfterInlineElseEnd = TokenHelper::findNext($phpcsFile, $searchTokens, $pointerAfterInlineElseEnd + 1);

			if ($pointerAfterInlineElseEnd === null) {
				continue;
			}

			if (
				in_array($tokens[$pointerAfterInlineElseEnd]['code'], [T_CLOSURE, T_ANON_CLASS], true)
				&& isset($tokens[$pointerAfterInlineElseEnd]['scope_closer'])
			) {
				// Skip the whole signature (including a return type colon) and body
				$pointerAfterInlineElseEnd = $tokens[$pointerAfterInlineElseEnd]['scope_closer'];
				continue;
			}

			if ($tokens[$pointerAfterInlineElseEnd]['code'] === T_FN) {
				if (isset($tokens[$pointerAfterInlineElseEnd]['scope_closer'])) {
					// The arrow function closer is the token terminating its expression, so it has to be inspected again
					$pointerAfterInlineElseEnd = $tokens[$pointerAfterInlineElseEnd]['scope_closer'] - 1;
				}
				continue;
			}

			if ($tokens[$pointerAfterInlineElseEnd]['code'] === T_OPEN_PARENTHESIS) {
				$pointerAfterInlineElseEnd = $tokens[$pointerAfterInlineElseEnd]['parenthesis_closer'];
				continue;
			}

			if (in_array($tokens[$pointerAfterInlineElseEnd]['code'], [T_OPEN_SHORT_ARRAY, T_OPEN_SQUARE_BRACKET], true)) {
				$pointerAfterInlineElseEnd = $tokens[$pointerAfterInlineElseEnd]['bracket_closer'];
				continue;
			}

			if (
				$tokens[$pointerAfterInlineElseEnd]['code'] === T_OPEN_CURLY_BRACKET
				&& isset($tokens[$pointerAfterInlineElseEnd]['bracket_closer'])
			) {
				$pointerAfterInlineElseEnd = $tokens[$pointerAfterInlineElseEnd]['bracket_closer'];
				continue;
			}

			if (
				in_array(
					$tokens[$pointerAfterInlineElseEnd]['code'],
					[T_THROW, T_YIELD, T_YIELD_FROM, T_PRINT, T_INCLUDE, T_INCLUDE_ONCE, T_REQUIRE, T_REQUIRE_ONCE],
					true,
				)
				|| (
					$tokens[$pointerAfterInlineElseEnd]['code'] !== T_DOUBLE_ARROW
					&& isset(Tokens::$assignmentTokens[$tokens[$pointerAfterInlineElseEnd]['code']])
				)
			) {
				$hasNestedExpressionPrefix = true;
				if (
					in_array(
						$tokens[$pointerAfterInlineElseEnd]['code'],
						[T_THROW, T_INCLUDE, T_INCLUDE_ONCE, T_REQUIRE, T_REQUIRE_ONCE],
						true,
					)
				) {
					$logicalOperandTernaryDepth ??= $nestedTernaryDepth;
				}
				continue;
			}

			if ($tokens[$pointerAfterInlineElseEnd]['code'] === T_INLINE_THEN && $hasNestedExpressionPrefix) {
				$nestedTernaryDepth++;
				continue;
			}

			if ($tokens[$pointerAfterInlineElseEnd]['code'] === T_INLINE_ELSE && $nestedTernaryDepth > 0) {
				$nestedTernaryDepth--;
				if ($logicalOperandTernaryDepth !== null && $nestedTernaryDepth < $logicalOperandTernaryDepth) {
					$logicalOperandTernaryDepth = null;
				}
				continue;
			}

			if (
				in_array($tokens[$pointerAfterInlineElseEnd]['code'], [T_LOGICAL_AND, T_LOGICAL_OR, T_LOGICAL_XOR], true)
				&& (
					$nestedTernaryDepth > 0
					|| $logicalOperandTernaryDepth !== null
				)
			) {
				continue;
			}

			if ($tokens[$pointerAfterInlineElseEnd]['code'] === T_CLOSE_PARENTHESIS) {
				if ($tokens[$pointerAfterInlineElseEnd]['parenthesis_opener'] < $inlineThenPointer) {
					break;
				}
			} elseif (in_array($tokens[$pointerAfterInlineElseEnd]['code'], [T_CLOSE_SHORT_ARRAY, T_CLOSE_SQUARE_BRACKET], true)) {
				if ($tokens[$pointerAfterInlineElseEnd]['bracket_opener'] < $inlineThenPointer) {
					break;
				}
			} elseif ($tokens[$pointerAfterInlineElseEnd]['code'] === T_CLOSE_CURLY_BRACKET) {
				$opener = $tokens[$pointerAfterInlineElseEnd]['bracket_opener'] ?? $tokens[$pointerAfterInlineElseEnd]['scope_opener'] ?? null;
				if ($opener === null || $opener < $inlineThenPointer) {
					break;
				}
			} elseif ($tokens[$pointerAfterInlineElseEnd]['code'] === T_MATCH_ARROW) {
				break;
			} elseif (in_array($tokens[$pointerAfterInlineElseEnd]['code'], [T_COMMA, T_DOUBLE_ARROW], true)) {
				$previousPointer = TokenHelper::findPrevious(
					$phpcsFile,
					[T_OPEN_PARENTHESIS, T_OPEN_SHORT_ARRAY, T_OPEN_SQUARE_BRACKET],
					$pointerAfterInlineElseEnd - 1,
					$inlineThenPointer,
				);

				if ($previousPointer === null) {
					break;
				}

				if (
					$tokens[$previousPointer]['code'] === T_OPEN_PARENTHESIS
					&& $tokens[$previousPointer]['parenthesis_closer'] < $pointerAfterInlineElseEnd
				) {
					break;
				}

				if (
					in_array($tokens[$previousPointer]['code'], [T_OPEN_SHORT_ARRAY, T_OPEN_SQUARE_BRACKET], true)
					&& $tokens[$previousPointer]['bracket_closer'] < $pointerAfterInlineElseEnd
				) {
					break;
				}
			} elseif (ScopeHelper::isInSameScope($phpcsFile, $inlineElsePointer, $pointerAfterInlineElseEnd)) {
				break;
			}
		} while ($pointerAfterInlineElseEnd !== null);

		if ($pointerAfterInlineElseEnd !== null) {
			return TokenHelper::findPreviousEffective($phpcsFile, $pointerAfterInlineElseEnd - 1);
		}

		return TokenHelper::findPreviousEffective($phpcsFile, count($tokens) - 1);
	}

	public static function ignoreConflictingIndentationSniffs(File $phpcsFile, int $inlineThenPointer): void
	{
		$tokens = $phpcsFile->getTokens();

		$nextPointer = TokenHelper::findNextEffective($phpcsFile, $inlineThenPointer + 1);
		if ($tokens[$nextPointer]['code'] === T_INLINE_ELSE) {
			return;
		}

		$inlineElsePointer = self::getElsePointer($phpcsFile, $inlineThenPointer);
		$pointerAfterInlineElse = TokenHelper::findNextExcluding($phpcsFile, [T_WHITESPACE], $inlineElsePointer + 1);
		$nextEffectiveAfterInlineElse = TokenHelper::findNextEffective($phpcsFile, $inlineElsePointer + 1);

		$isInlineThenLeading = TokenHelper::findFirstNonWhitespaceOnLine($phpcsFile, $inlineThenPointer) === $inlineThenPointer;
		$isInlineElseLeading = TokenHelper::findFirstNonWhitespaceOnLine($phpcsFile, $inlineElsePointer) === $inlineElsePointer;

		if (!$isInlineThenLeading && $tokens[$inlineThenPointer]['line'] !== $tokens[$nextPointer]['line']) {
			IndentationHelper::ignoreConflictingIndentationSniffsOnLine($phpcsFile, $tokens[$nextPointer]['line']);
			IndentationHelper::ignoreConflictingIndentationSniffsOnLine($phpcsFile, $tokens[$pointerAfterInlineElse]['line']);
			return;
		}

		if ($isInlineThenLeading) {
			IndentationHelper::ignoreConflictingIndentationSniffsOnLine($phpcsFile, $tokens[$inlineThenPointer]['line']);

			if (!$isInlineElseLeading && $tokens[$inlineElsePointer]['line'] !== $tokens[$nextEffectiveAfterInlineElse]['line']) {
				IndentationHelper::ignoreConflictingIndentationSniffsOnLine($phpcsFile, $tokens[$nextEffectiveAfterInlineElse]['line']);
				return;
			}
		}

		if ($isInlineElseLeading) {
			IndentationHelper::ignoreConflictingIndentationSniffsOnLine($phpcsFile, $tokens[$inlineElsePointer]['line']);
		}
	}

	public static function hasUnparenthesizedTernary(File $phpcsFile, int $startPointer, int $endPointer): bool
	{
		return self::hasTopLevelOperator($phpcsFile, $startPointer, $endPointer, [T_INLINE_THEN]);
	}

	public static function hasUnparenthesizedLowPrecedenceExpression(File $phpcsFile, int $startPointer, int $endPointer): bool
	{
		return self::hasTopLevelOperator($phpcsFile, $startPointer, $endPointer, array_merge(
			[
				T_INLINE_THEN,
				T_LOGICAL_AND,
				T_LOGICAL_OR,
				T_LOGICAL_XOR,
				T_FN,
				T_THROW,
				T_YIELD,
				T_YIELD_FROM,
				T_PRINT,
				T_INCLUDE,
				T_INCLUDE_ONCE,
				T_REQUIRE,
				T_REQUIRE_ONCE,
			],
			array_values(array_diff(Tokens::ASSIGNMENT_TOKENS, [T_DOUBLE_ARROW])),
		));
	}

	/**
	 * @param list<int|string> $operatorTokens
	 */
	public static function hasTopLevelOperator(File $phpcsFile, int $startPointer, int $endPointer, array $operatorTokens): bool
	{
		$tokens = $phpcsFile->getTokens();

		for ($i = $startPointer; $i <= $endPointer; $i++) {
			if ($tokens[$i]['code'] === T_OPEN_PARENTHESIS) {
				$i = $tokens[$i]['parenthesis_closer'];
				continue;
			}

			if (in_array($tokens[$i]['code'], [T_OPEN_SHORT_ARRAY, T_OPEN_SQUARE_BRACKET], true)) {
				$i = $tokens[$i]['bracket_closer'];
				continue;
			}

			if ($tokens[$i]['code'] === T_OPEN_CURLY_BRACKET) {
				$closer = $tokens[$i]['bracket_closer'] ?? $tokens[$i]['scope_closer'] ?? null;
				if ($closer !== null) {
					$i = $closer;
					continue;
				}
			}

			if (in_array($tokens[$i]['code'], $operatorTokens, true)) {
				return true;
			}
		}

		return false;
	}

	private static function isEndOfStatement(File $phpcsFile, int $pointer): bool
	{
		$tokens = $phpcsFile->getTokens();

		if (!array_key_exists('scope_condition', $tokens[$pointer])) {
			return false;
		}

		return !in_array($tokens[$tokens[$pointer]['scope_condition']]['code'], [T_ANON_CLASS, T_CLOSURE, T_MATCH], true);
	}

	/**
	 * @return array<int|string, int|string>
	 */
	private static function getTokenCodesBeforeCondition(): array
	{
		return array_merge(
			Tokens::ASSIGNMENT_TOKENS,
			[
				T_CASE,
				T_CLOSE_CURLY_BRACKET,
				T_CLOSE_TAG,
				T_COLON,
				T_COMMA,
				T_ECHO,
				T_FN_ARROW,
				T_INCLUDE,
				T_INCLUDE_ONCE,
				T_INLINE_THEN,
				T_LOGICAL_AND,
				T_LOGICAL_OR,
				T_LOGICAL_XOR,
				T_MATCH_ARROW,
				T_OPEN_CURLY_BRACKET,
				T_OPEN_PARENTHESIS,
				T_OPEN_SHORT_ARRAY,
				T_OPEN_SQUARE_BRACKET,
				T_OPEN_TAG,
				T_OPEN_TAG_WITH_ECHO,
				T_PRINT,
				T_REQUIRE,
				T_REQUIRE_ONCE,
				T_RETURN,
				T_SEMICOLON,
				T_THROW,
				T_YIELD,
				T_YIELD_FROM,
			],
		);
	}

}
