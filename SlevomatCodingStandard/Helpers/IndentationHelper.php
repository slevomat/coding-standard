<?php declare(strict_types = 1);

namespace SlevomatCodingStandard\Helpers;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Ruleset;
use PHP_CodeSniffer\Sniffs\Sniff;
use PHP_CodeSniffer\Util\IgnoreList;
use PHP_CodeSniffer\Util\Tokens;
use function array_key_exists;
use function array_merge;
use function array_values;
use function count;
use function current;
use function debug_backtrace;
use function floor;
use function get_class;
use function in_array;
use function ltrim;
use function preg_replace_callback;
use function rtrim;
use function str_repeat;
use function strlen;
use function strtr;
use function substr;
use const DEBUG_BACKTRACE_PROVIDE_OBJECT;
use const T_ANON_CLASS;
use const T_CASE;
use const T_CLOSE_CURLY_BRACKET;
use const T_CLOSE_PARENTHESIS;
use const T_CLOSE_SHORT_ARRAY;
use const T_CLOSE_SQUARE_BRACKET;
use const T_CLOSURE;
use const T_COLON;
use const T_COMMA;
use const T_DOUBLE_ARROW;
use const T_ECHO;
use const T_FN_ARROW;
use const T_INCLUDE;
use const T_INCLUDE_ONCE;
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
use const T_YIELD;
use const T_YIELD_FROM;

/**
 * @internal
 */
class IndentationHelper
{

	public const DEFAULT_INDENTATION_WIDTH = 4;

	private const CONFLICTING_INDENTATION_SNIFF_CODES = [
		'Generic.WhiteSpace.ScopeIndent.Incorrect',
		'Generic.WhiteSpace.ScopeIndent.IncorrectExact',
		'PEAR.Functions.FunctionDeclaration.Indent',
		'Squiz.Functions.MultiLineFunctionDeclaration.Indent',
	];

	public static function prioritizeOpenTagListener(Sniff $sniff): void
	{
		$sniffClass = get_class($sniff);
		$backtrace = debug_backtrace(DEBUG_BACKTRACE_PROVIDE_OBJECT, 3);
		foreach ($backtrace as $frame) {
			$object = $frame['object'] ?? null;
			if ($object instanceof Ruleset) {
				$openTagListeners = $object->tokenListeners[T_OPEN_TAG] ?? [];
				$object->tokenListeners[T_OPEN_TAG] = [$sniffClass => null] + $openTagListeners;
				break;
			}
		}
	}

	public static function ignoreConflictingIndentationSniffsOnLine(File $phpcsFile, int $line): void
	{
		$existingIgnoreList = $phpcsFile->tokenizer->ignoredLines[$line] ?? null;
		$ignoreList = IgnoreList::getNewInstanceFrom($existingIgnoreList instanceof IgnoreList ? $existingIgnoreList : null);
		foreach (self::CONFLICTING_INDENTATION_SNIFF_CODES as $sniffCode) {
			$ignoreList->set($sniffCode, true);
		}

		$phpcsFile->tokenizer->ignoredLines[$line] = $ignoreList;
	}

	public static function getIndentation(File $phpcsFile, int $pointer): string
	{
		$firstPointerOnLine = TokenHelper::findFirstTokenOnLine($phpcsFile, $pointer);

		return TokenHelper::getContent($phpcsFile, $firstPointerOnLine, $pointer - 1);
	}

	public static function addIndentation(File $phpcsFile, string $indentation, int $level = 1): string
	{
		return $indentation . str_repeat(self::getOneIndentationLevel($phpcsFile), $level);
	}

	public static function getOneIndentationLevel(File $phpcsFile): string
	{
		return str_repeat(' ', $phpcsFile->config->tabWidth !== 0 ? $phpcsFile->config->tabWidth : self::DEFAULT_INDENTATION_WIDTH);
	}

	/**
	 * Content of strings is kept.
	 *
	 * @param list<int> $codePointers
	 */
	public static function removeIndentation(File $phpcsFile, array $codePointers, string $defaultIndentation): string
	{
		$tokens = $phpcsFile->getTokens();

		$eolLength = strlen($phpcsFile->eolChar);

		$code = '';

		$indentation = self::getOneIndentationLevel($phpcsFile);
		$indentationLength = strlen($indentation);

		foreach ($codePointers as $no => $codePointer) {
			$content = $tokens[$codePointer]['content'];

			if (
				$no === 0
				|| (
					substr($tokens[$codePointer - 1]['content'], -$eolLength) === $phpcsFile->eolChar
					&& !self::isInsideString($phpcsFile, $codePointer)
				)
			) {
				if ($content === $phpcsFile->eolChar) {
					// Nothing
				} elseif (substr($content, 0, $indentationLength) === $indentation) {
					$content = substr($content, $indentationLength);
				} else {
					$content = $defaultIndentation . ltrim($content);
				}
			}

			$code .= $content;
		}

		return rtrim($code);
	}

	/**
	 * Strings from the file are kept with their original content.
	 */
	public static function convertSpacesToTabs(File $phpcsFile, string $code): string
	{
		// @codeCoverageIgnoreStart
		if ($phpcsFile->config->tabWidth === 0) {
			return $code;
		}
		// @codeCoverageIgnoreEnd

		return strtr(self::convertLeadingSpacesToTabs($phpcsFile, $code), self::getStringsChangedByConversion($phpcsFile));
	}

	public static function reformatOperatorAsLeading(
		File $phpcsFile,
		int $pointerBeforeOperator,
		int $operatorPointer,
		int $pointerAfterOperator,
		string $expectedIndentation
	): void
	{
		FixerHelper::removeBetween($phpcsFile, $pointerBeforeOperator, $operatorPointer);
		FixerHelper::removeBetween($phpcsFile, $operatorPointer, $pointerAfterOperator);

		FixerHelper::addBefore($phpcsFile, $operatorPointer, $phpcsFile->eolChar . $expectedIndentation);
		FixerHelper::addBefore($phpcsFile, $pointerAfterOperator, ' ');
	}

	public static function checkLeadingOperatorIndentation(
		File $phpcsFile,
		int $operatorPointer,
		int $pointerAfterOperator,
		string $expectedIndentation,
		string $errorMessage,
		string $errorCode
	): void
	{
		$tokens = $phpcsFile->getTokens();
		$actualIndentation = self::getIndentation($phpcsFile, $operatorPointer);
		$hasSingleSpaceAfter = $pointerAfterOperator === $operatorPointer + 2 && $tokens[$operatorPointer + 1]['content'] === ' ';

		if ($actualIndentation === $expectedIndentation && $hasSingleSpaceAfter) {
			return;
		}

		$fix = $phpcsFile->addFixableError($errorMessage, $operatorPointer, $errorCode);

		if (!$fix) {
			return;
		}

		$phpcsFile->fixer->beginChangeset();

		self::fixLineIndentation($phpcsFile, $operatorPointer, $expectedIndentation);
		FixerHelper::removeBetween($phpcsFile, $operatorPointer, $pointerAfterOperator);
		FixerHelper::addBefore($phpcsFile, $pointerAfterOperator, ' ');

		$phpcsFile->fixer->endChangeset();
	}

	public static function fixLineIndentation(File $phpcsFile, int $pointer, string $expectedIndentation): void
	{
		$firstTokenOnLine = TokenHelper::findFirstTokenOnLine($phpcsFile, $pointer);

		if ($firstTokenOnLine < $pointer) {
			FixerHelper::removeBetweenIncluding($phpcsFile, $firstTokenOnLine, $pointer - 1);
		}

		FixerHelper::addBefore($phpcsFile, $pointer, $expectedIndentation);
	}

	/**
	 * @param list<int|string> $additionalStopTokens
	 */
	public static function getExpressionStartPointer(File $phpcsFile, int $operatorPointer, array $additionalStopTokens = []): int
	{
		$tokens = $phpcsFile->getTokens();

		$stopTokens = array_merge(
			[
				T_RETURN,
				T_THROW,
				T_YIELD,
				T_YIELD_FROM,
				T_ECHO,
				T_PRINT,
				T_INCLUDE,
				T_INCLUDE_ONCE,
				T_REQUIRE,
				T_REQUIRE_ONCE,
				T_CASE,
				T_OPEN_TAG,
				T_OPEN_TAG_WITH_ECHO,
				T_DOUBLE_ARROW,
				T_FN_ARROW,
				T_MATCH_ARROW,
				T_COLON,
				T_SEMICOLON,
				T_OPEN_SQUARE_BRACKET,
				T_OPEN_SHORT_ARRAY,
				T_OPEN_PARENTHESIS,
				T_OPEN_CURLY_BRACKET,
				T_CLOSE_PARENTHESIS,
				T_CLOSE_SHORT_ARRAY,
				T_CLOSE_SQUARE_BRACKET,
				T_CLOSE_CURLY_BRACKET,
				T_COMMA,
			],
			array_values(Tokens::ASSIGNMENT_TOKENS),
			$additionalStopTokens,
		);

		$pointerBeforeExpression = $operatorPointer;
		do {
			$pointerBeforeExpression = TokenHelper::findPrevious($phpcsFile, $stopTokens, $pointerBeforeExpression - 1);

			if (
				in_array(
					$tokens[$pointerBeforeExpression]['code'],
					[T_CLOSE_SQUARE_BRACKET, T_CLOSE_SHORT_ARRAY],
					true,
				)
			) {
				$pointerBeforeExpression = $tokens[$pointerBeforeExpression]['bracket_opener'];
				continue;
			}

			if ($tokens[$pointerBeforeExpression]['code'] === T_CLOSE_CURLY_BRACKET) {
				$scopeOpener = $tokens[$pointerBeforeExpression]['scope_opener'] ?? $tokens[$pointerBeforeExpression]['bracket_opener'] ?? null;
				if ($scopeOpener !== null) {
					$scopeCondition = $tokens[$pointerBeforeExpression]['scope_condition'] ?? $tokens[$scopeOpener]['scope_condition'] ?? null;
					if (
						$scopeCondition !== null
						&& in_array($tokens[$scopeCondition]['code'], [T_CLOSURE, T_ANON_CLASS, T_MATCH], true)
					) {
						$pointerBeforeExpression = $scopeCondition;
						continue;
					}

					$pointerBeforeExpression = $scopeOpener;
					continue;
				}
			}

			if ($tokens[$pointerBeforeExpression]['code'] === T_CLOSE_PARENTHESIS) {
				$pointerBeforeExpression = $tokens[$pointerBeforeExpression]['parenthesis_opener'];
				continue;
			}

			break;

		} while (true);

		return TokenHelper::findNextEffective($phpcsFile, $pointerBeforeExpression + 1);
	}

	private static function isInsideString(File $phpcsFile, int $pointer): bool
	{
		$tokens = $phpcsFile->getTokens();

		// Every line of string has its own token
		return in_array($tokens[$pointer]['code'], TokenHelper::STRING_TOKEN_CODES, true)
			&& in_array($tokens[$pointer - 1]['code'], TokenHelper::STRING_TOKEN_CODES, true);
	}

	private static function convertLeadingSpacesToTabs(File $phpcsFile, string $code): string
	{
		return preg_replace_callback('~^([ ]+)~m', static function (array $matches) use ($phpcsFile): string {
			$tabsCount = (int) floor(strlen($matches[1]) / $phpcsFile->config->tabWidth);
			$spacesCountToRemove = $tabsCount * $phpcsFile->config->tabWidth;

			return str_repeat("\t", $tabsCount) . substr($matches[1], $spacesCountToRemove);
		}, $code);
	}

	/**
	 * @return array<string, string>
	 */
	private static function getStringsChangedByConversion(File $phpcsFile): array
	{
		$lazyValue = static function () use ($phpcsFile): array {
			$types = TokenHelper::STRING_TOKEN_CODES;
			$tokensCount = count($phpcsFile->getTokens());
			$strings = [];

			$startPointer = TokenHelper::findNext($phpcsFile, $types, 0);
			while ($startPointer !== null) {
				$pointerAfter = TokenHelper::findNextExcluding($phpcsFile, $types, $startPointer + 1) ?? $tokensCount;

				$content = $phpcsFile->getTokensAsString($startPointer, $pointerAfter - $startPointer);
				$originalContent = $phpcsFile->getTokensAsString($startPointer, $pointerAfter - $startPointer, true);

				$strings[self::convertLeadingSpacesToTabs($phpcsFile, $content)][$originalContent] = $originalContent;

				$startPointer = TokenHelper::findNext($phpcsFile, $types, $pointerAfter);
			}

			$changedStrings = [];
			foreach ($strings as $convertedContent => $originalContents) {
				// Different strings with the same converted content cannot be distinguished
				if (count($originalContents) === 1 && !array_key_exists($convertedContent, $originalContents)) {
					$changedStrings[$convertedContent] = current($originalContents);
				}
			}

			return $changedStrings;
		};

		return SniffLocalCache::getAndSetIfNotCached($phpcsFile, 'stringsChangedByConversion', $lazyValue);
	}

}
