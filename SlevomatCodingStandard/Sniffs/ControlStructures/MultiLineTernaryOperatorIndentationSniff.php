<?php declare(strict_types = 1);

namespace SlevomatCodingStandard\Sniffs\ControlStructures;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;
use SlevomatCodingStandard\Helpers\IndentationHelper;
use SlevomatCodingStandard\Helpers\TernaryOperatorHelper;
use SlevomatCodingStandard\Helpers\TokenHelper;
use const T_INLINE_ELSE;
use const T_INLINE_THEN;
use const T_OPEN_TAG;
use const T_WHITESPACE;

class MultiLineTernaryOperatorIndentationSniff implements Sniff
{

	public const CODE_INVALID_MULTI_LINE_TERNARY_OPERATOR_INDENTATION = 'InvalidMultiLineTernaryOperatorIndentation';

	/**
	 * @return array<int, (int|string)>
	 */
	public function register(): array
	{
		IndentationHelper::prioritizeOpenTagListener($this);

		return [
			T_OPEN_TAG,
			T_INLINE_THEN,
		];
	}

	public function process(File $phpcsFile, int $inlineThenPointer): void
	{
		$tokens = $phpcsFile->getTokens();

		if ($tokens[$inlineThenPointer]['code'] === T_OPEN_TAG) {
			foreach (TokenHelper::findNextAll($phpcsFile, T_INLINE_THEN, $inlineThenPointer + 1) as $ternaryPointer) {
				TernaryOperatorHelper::ignoreConflictingIndentationSniffs($phpcsFile, $ternaryPointer);
			}

			return;
		}

		$nextPointer = TokenHelper::findNextEffective($phpcsFile, $inlineThenPointer + 1);
		if ($tokens[$nextPointer]['code'] === T_INLINE_ELSE) {
			return;
		}

		$inlineElsePointer = TernaryOperatorHelper::getElsePointer($phpcsFile, $inlineThenPointer);

		$pointerBeforeInlineThen = TokenHelper::findPreviousExcluding($phpcsFile, [T_WHITESPACE], $inlineThenPointer - 1);
		$pointerAfterInlineThen = TokenHelper::findNextExcluding($phpcsFile, [T_WHITESPACE], $inlineThenPointer + 1);
		$pointerBeforeInlineElse = TokenHelper::findPreviousExcluding($phpcsFile, [T_WHITESPACE], $inlineElsePointer - 1);
		$pointerAfterInlineElse = TokenHelper::findNextExcluding($phpcsFile, [T_WHITESPACE], $inlineElsePointer + 1);
		$nextEffectiveAfterInlineElse = TokenHelper::findNextEffective($phpcsFile, $inlineElsePointer + 1);

		$startPointer = IndentationHelper::getExpressionStartPointer($phpcsFile, $inlineThenPointer, [T_INLINE_THEN, T_INLINE_ELSE]);
		$indentation = IndentationHelper::addIndentation(
			$phpcsFile,
			IndentationHelper::getIndentation(
				$phpcsFile,
				TokenHelper::findFirstNonWhitespaceOnLine($phpcsFile, $startPointer),
			),
		);

		$isInlineThenLeading = TokenHelper::findFirstNonWhitespaceOnLine($phpcsFile, $inlineThenPointer) === $inlineThenPointer;
		$isInlineElseLeading = TokenHelper::findFirstNonWhitespaceOnLine($phpcsFile, $inlineElsePointer) === $inlineElsePointer;

		if (!$isInlineThenLeading && $tokens[$inlineThenPointer]['line'] !== $tokens[$nextPointer]['line']) {
			$fix = $phpcsFile->addFixableError(
				'Ternary operator should be reformatted as leading the line.',
				$inlineThenPointer,
				self::CODE_INVALID_MULTI_LINE_TERNARY_OPERATOR_INDENTATION,
			);

			if (!$fix) {
				return;
			}

			$phpcsFile->fixer->beginChangeset();
			IndentationHelper::reformatOperatorAsLeading(
				$phpcsFile,
				$pointerBeforeInlineThen,
				$inlineThenPointer,
				$pointerAfterInlineThen,
				$indentation,
			);
			IndentationHelper::reformatOperatorAsLeading(
				$phpcsFile,
				$pointerBeforeInlineElse,
				$inlineElsePointer,
				$pointerAfterInlineElse,
				$indentation,
			);
			$phpcsFile->fixer->endChangeset();
			return;
		}

		if ($isInlineThenLeading) {
			$this->checkLeadingOperator($phpcsFile, $inlineThenPointer, $pointerAfterInlineThen, $indentation);

			if (!$isInlineElseLeading && $tokens[$inlineElsePointer]['line'] !== $tokens[$nextEffectiveAfterInlineElse]['line']) {
				$fix = $phpcsFile->addFixableError(
					'Ternary operator should be reformatted as leading the line.',
					$inlineElsePointer,
					self::CODE_INVALID_MULTI_LINE_TERNARY_OPERATOR_INDENTATION,
				);

				if ($fix) {
					$phpcsFile->fixer->beginChangeset();
					IndentationHelper::reformatOperatorAsLeading(
						$phpcsFile,
						$pointerBeforeInlineElse,
						$inlineElsePointer,
						$pointerAfterInlineElse,
						$indentation,
					);
					$phpcsFile->fixer->endChangeset();
				}

				return;
			}
		}

		if ($isInlineElseLeading) {
			$this->checkLeadingOperator($phpcsFile, $inlineElsePointer, $pointerAfterInlineElse, $indentation);
		}
	}

	private function checkLeadingOperator(
		File $phpcsFile,
		int $operatorPointer,
		int $pointerAfterOperator,
		string $expectedIndentation
	): void
	{
		IndentationHelper::checkLeadingOperatorIndentation(
			$phpcsFile,
			$operatorPointer,
			$pointerAfterOperator,
			$expectedIndentation,
			'Ternary operator has invalid indentation.',
			self::CODE_INVALID_MULTI_LINE_TERNARY_OPERATOR_INDENTATION,
		);
	}

}
