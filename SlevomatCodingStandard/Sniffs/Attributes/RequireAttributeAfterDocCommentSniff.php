<?php declare(strict_types = 1);

namespace SlevomatCodingStandard\Sniffs\Attributes;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;
use SlevomatCodingStandard\Helpers\AttributeHelper;
use SlevomatCodingStandard\Helpers\CommentHelper;
use SlevomatCodingStandard\Helpers\FixerHelper;
use SlevomatCodingStandard\Helpers\IndentationHelper;
use SlevomatCodingStandard\Helpers\TokenHelper;
use function strpos;
use const T_ATTRIBUTE;
use const T_ATTRIBUTE_END;
use const T_DOC_COMMENT_OPEN_TAG;
use const T_WHITESPACE;

class RequireAttributeAfterDocCommentSniff implements Sniff
{

	public const CODE_ATTRIBUTE_BEFORE_DOC_COMMENT = 'AttributeBeforeDocComment';

	/**
	 * @return array<int, (int|string)>
	 */
	public function register(): array
	{
		return [T_ATTRIBUTE];
	}

	public function process(File $phpcsFile, int $attributeOpenerPointer): void
	{
		if (!AttributeHelper::isValidAttribute($phpcsFile, $attributeOpenerPointer)) {
			return;
		}

		$tokens = $phpcsFile->getTokens();

		$docCommentOpenerPointer = TokenHelper::findNextExcluding(
			$phpcsFile,
			T_WHITESPACE,
			$tokens[$attributeOpenerPointer]['attribute_closer'] + 1,
		);

		if ($tokens[$docCommentOpenerPointer]['code'] !== T_DOC_COMMENT_OPEN_TAG) {
			return;
		}

		$firstAttributeOpenerPointer = $attributeOpenerPointer;
		do {
			$nonWhitespacePointerBefore = TokenHelper::findPreviousNonWhitespace($phpcsFile, $firstAttributeOpenerPointer - 1);

			if ($tokens[$nonWhitespacePointerBefore]['code'] !== T_ATTRIBUTE_END) {
				break;
			}

			$firstAttributeOpenerPointer = $tokens[$nonWhitespacePointerBefore]['attribute_opener'];
		} while (true);

		$fix = $phpcsFile->addFixableError(
			'Attribute should be placed after documentation comment.',
			$attributeOpenerPointer,
			self::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT,
		);

		if (!$fix) {
			return;
		}

		$docCommentCloserPointer = $tokens[$docCommentOpenerPointer]['comment_closer'];
		$docCommentStartPointer = TokenHelper::findFirstTokenOnLine($phpcsFile, $docCommentOpenerPointer);
		$docCommentEndPointer = TokenHelper::findLastTokenOnLine($phpcsFile, $docCommentCloserPointer);
		$attributeStartPointer = TokenHelper::findFirstTokenOnLine($phpcsFile, $firstAttributeOpenerPointer);
		$nextNonWhitespacePointer = TokenHelper::findNextNonWhitespace($phpcsFile, $docCommentCloserPointer + 1)
			?? TokenHelper::getLastTokenPointer($phpcsFile) + 1;
		$firstNonWhitespaceOnDocCommentLine = TokenHelper::findFirstNonWhitespaceOnLine($phpcsFile, $docCommentOpenerPointer);
		$docCommentStartsLine = $firstNonWhitespaceOnDocCommentLine === $docCommentOpenerPointer;
		$docCommentEndsLine = $nextNonWhitespacePointer > $docCommentEndPointer;
		$lastTrailingCommentPointer = TokenHelper::findPreviousNonWhitespace($phpcsFile, $docCommentEndPointer, $docCommentCloserPointer);
		$hasTrailingComment = $lastTrailingCommentPointer !== null
			&& TokenHelper::findNextExcluding(
				$phpcsFile,
				[T_WHITESPACE, ...TokenHelper::INLINE_COMMENT_TOKEN_CODES],
				$nextNonWhitespacePointer,
				$docCommentEndPointer + 1,
			) === null
			&& (CommentHelper::isLineComment($phpcsFile, $lastTrailingCommentPointer)
				|| strpos($tokens[$lastTrailingCommentPointer]['content'], '*/', 2) !== false);
		$docCommentOccupiesWholeLine = $docCommentStartsLine && ($docCommentEndsLine || $hasTrailingComment);
		$attributeStartsLine = TokenHelper::findNextNonWhitespace($phpcsFile, $attributeStartPointer) === $firstAttributeOpenerPointer;

		$phpcsFile->fixer->beginChangeset();

		if ($docCommentOccupiesWholeLine && $attributeStartsLine) {
			$docComment = TokenHelper::getContent($phpcsFile, $docCommentStartPointer, $docCommentEndPointer);
			FixerHelper::addBefore($phpcsFile, $attributeStartPointer, $docComment);
			FixerHelper::removeBetweenIncluding($phpcsFile, $docCommentStartPointer, $docCommentEndPointer);
		} elseif ($hasTrailingComment) {
			$docComment = TokenHelper::getContent($phpcsFile, $docCommentOpenerPointer, $docCommentEndPointer);
			$indentation = IndentationHelper::getIndentation($phpcsFile, $firstNonWhitespaceOnDocCommentLine);
			FixerHelper::addBefore($phpcsFile, $firstAttributeOpenerPointer, $docComment . $indentation);
			if ($docCommentStartsLine) {
				FixerHelper::removeBetweenIncluding($phpcsFile, $docCommentStartPointer, $docCommentEndPointer);
			} else {
				/** @var int $previousNonWhitespacePointer */
				$previousNonWhitespacePointer = TokenHelper::findPreviousNonWhitespace($phpcsFile, $docCommentOpenerPointer - 1);
				FixerHelper::change($phpcsFile, $previousNonWhitespacePointer + 1, $docCommentEndPointer, $phpcsFile->eolChar);
			}
		} else {
			$docComment = TokenHelper::getContent($phpcsFile, $docCommentOpenerPointer, $docCommentCloserPointer);
			FixerHelper::addBefore($phpcsFile, $firstAttributeOpenerPointer, $docComment . ' ');
			if (!$docCommentEndsLine) {
				FixerHelper::removeBetween($phpcsFile, $docCommentOpenerPointer - 1, $nextNonWhitespacePointer);
			} elseif ($docCommentStartsLine) {
				FixerHelper::removeBetweenIncluding($phpcsFile, $docCommentStartPointer, $docCommentEndPointer);
			} else {
				/** @var int $previousNonWhitespacePointer */
				$previousNonWhitespacePointer = TokenHelper::findPreviousNonWhitespace($phpcsFile, $docCommentOpenerPointer - 1);
				FixerHelper::removeBetween($phpcsFile, $previousNonWhitespacePointer, $docCommentCloserPointer + 1);
			}
		}

		$phpcsFile->fixer->endChangeset();
	}

}
