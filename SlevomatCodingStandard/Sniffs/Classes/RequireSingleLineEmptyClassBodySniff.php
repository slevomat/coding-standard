<?php declare(strict_types = 1);

namespace SlevomatCodingStandard\Sniffs\Classes;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;
use PHP_CodeSniffer\Util\IgnoreList;
use PHP_CodeSniffer\Util\Tokens;
use SlevomatCodingStandard\Helpers\FixerHelper;
use SlevomatCodingStandard\Helpers\IndentationHelper;
use SlevomatCodingStandard\Helpers\StringHelper;
use SlevomatCodingStandard\Helpers\TokenHelper;
use function array_key_exists;
use function array_values;
use function in_array;
use function sprintf;
use function strtolower;
use const T_OPEN_TAG;

class RequireSingleLineEmptyClassBodySniff implements Sniff
{

	public const CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED = 'EmptyClassBodyNotAbbreviated';

	private const CONFLICTING_SINGLE_LINE_SNIFF_CODES = [
		'PEAR.Classes.ClassDeclaration.OpenBraceNewLine',
		'PSR2.Classes.ClassDeclaration.OpenBraceNewLine',
		'PSR12.Classes.AnonClassDeclaration.OpenBraceSameLine',
		'Squiz.WhiteSpace.ScopeClosingBrace.ContentBefore',
	];

	private const CONFLICTING_EMPTY_BRACE_SNIFF_CODES = [
		'PSR12.Classes.OpeningBraceSpace.Found',
		'SlevomatCodingStandard.Classes.EmptyLinesAroundClassBraces.' . EmptyLinesAroundClassBracesSniff::CODE_NO_EMPTY_LINE_AFTER_OPENING_BRACE,
		'SlevomatCodingStandard.Classes.EmptyLinesAroundClassBraces.' . EmptyLinesAroundClassBracesSniff::CODE_MULTIPLE_EMPTY_LINES_AFTER_OPENING_BRACE,
		'SlevomatCodingStandard.Classes.EmptyLinesAroundClassBraces.' . EmptyLinesAroundClassBracesSniff::CODE_INCORRECT_EMPTY_LINES_AFTER_OPENING_BRACE,
		'SlevomatCodingStandard.Classes.EmptyLinesAroundClassBraces.' . EmptyLinesAroundClassBracesSniff::CODE_NO_EMPTY_LINE_BEFORE_CLOSING_BRACE,
		'SlevomatCodingStandard.Classes.EmptyLinesAroundClassBraces.' . EmptyLinesAroundClassBracesSniff::CODE_MULTIPLE_EMPTY_LINES_BEFORE_CLOSING_BRACE,
		'SlevomatCodingStandard.Classes.EmptyLinesAroundClassBraces.' . EmptyLinesAroundClassBracesSniff::CODE_INCORRECT_EMPTY_LINES_BEFORE_CLOSING_BRACE,
	];

	/**
	 * @return array<int, (int|string)>
	 */
	public function register(): array
	{
		IndentationHelper::prioritizeOpenTagListener($this);

		return [
			T_OPEN_TAG,
			...array_values(Tokens::OO_SCOPE_TOKENS),
		];
	}

	public function process(File $phpcsFile, int $stackPointer): void
	{
		$tokens = $phpcsFile->getTokens();

		if ($tokens[$stackPointer]['code'] === T_OPEN_TAG) {
			if (TokenHelper::findPrevious($phpcsFile, T_OPEN_TAG, $stackPointer - 1) !== null) {
				return;
			}

			foreach (TokenHelper::findNextAll($phpcsFile, Tokens::OO_SCOPE_TOKENS, $stackPointer + 1) as $classPointer) {
				$this->ignoreConflictingSniffs($phpcsFile, $classPointer);
			}

			return;
		}

		$emptyClass = $this->findEmptyClassBraces($phpcsFile, $stackPointer);
		if ($emptyClass === null) {
			return;
		}

		[$openerPointer, $closerPointer, $previousNonWhitespacePointer] = $emptyClass;

		$whitespaceBefore = TokenHelper::getContent($phpcsFile, $previousNonWhitespacePointer + 1, $openerPointer - 1);
		$whitespaceInside = TokenHelper::getContent($phpcsFile, $openerPointer + 1, $closerPointer - 1);

		if ($whitespaceBefore === ' ' && $whitespaceInside === '') {
			return;
		}

		$fix = $phpcsFile->addFixableError(
			sprintf(
				'Empty %s body should be abbreviated as "{}" and placed on the same line as the previous symbol, separated by a space.',
				strtolower($tokens[$stackPointer]['content']),
			),
			$openerPointer,
			self::CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED,
		);

		if (!$fix) {
			return;
		}

		$phpcsFile->fixer->beginChangeset();

		if ($whitespaceBefore !== ' ') {
			FixerHelper::removeBetween($phpcsFile, $previousNonWhitespacePointer, $openerPointer);
			$phpcsFile->fixer->addContentBefore($openerPointer, ' ');
		}

		if ($whitespaceInside !== '') {
			FixerHelper::removeBetween($phpcsFile, $openerPointer, $closerPointer);
		}

		$phpcsFile->fixer->endChangeset();
	}

	/**
	 * @return array{int, int, int}|null
	 */
	private function findEmptyClassBraces(File $phpcsFile, int $classPointer): ?array
	{
		$tokens = $phpcsFile->getTokens();
		if (!array_key_exists('scope_opener', $tokens[$classPointer])) {
			return null;
		}

		$openerPointer = $tokens[$classPointer]['scope_opener'];
		$closerPointer = $tokens[$classPointer]['scope_closer'];

		if (TokenHelper::findNextNonWhitespace($phpcsFile, $openerPointer + 1, $closerPointer) !== null) {
			return null;
		}

		/** @var int $previousNonWhitespacePointer */
		$previousNonWhitespacePointer = TokenHelper::findPreviousNonWhitespace($phpcsFile, $openerPointer - 1);
		$previousToken = $tokens[$previousNonWhitespacePointer];
		if (
			in_array($previousToken['code'], TokenHelper::INLINE_COMMENT_TOKEN_CODES, true)
			&& StringHelper::endsWith($previousToken['content'], $phpcsFile->eolChar)
		) {
			return null;
		}

		return [$openerPointer, $closerPointer, $previousNonWhitespacePointer];
	}

	private function ignoreConflictingSniffs(File $phpcsFile, int $classPointer): void
	{
		$emptyClass = $this->findEmptyClassBraces($phpcsFile, $classPointer);
		if ($emptyClass === null) {
			return;
		}

		[$openerPointer, $closerPointer] = $emptyClass;

		$tokens = $phpcsFile->getTokens();
		$openerLine = $tokens[$openerPointer]['line'];
		$closerLine = $tokens[$closerPointer]['line'];

		$this->ignoreSniffCodesOnLine($phpcsFile, $openerLine, self::CONFLICTING_EMPTY_BRACE_SNIFF_CODES);
		if ($closerLine !== $openerLine) {
			$this->ignoreSniffCodesOnLine($phpcsFile, $closerLine, self::CONFLICTING_EMPTY_BRACE_SNIFF_CODES);
		}

		if ($openerLine === $closerLine) {
			$this->ignoreSniffCodesOnLine($phpcsFile, $openerLine, self::CONFLICTING_SINGLE_LINE_SNIFF_CODES);
		}
	}

	/**
	 * @param list<string> $sniffCodes
	 */
	private function ignoreSniffCodesOnLine(File $phpcsFile, int $line, array $sniffCodes): void
	{
		$existingIgnoreList = $phpcsFile->tokenizer->ignoredLines[$line] ?? null;
		$ignoreList = IgnoreList::getNewInstanceFrom($existingIgnoreList instanceof IgnoreList ? $existingIgnoreList : null);

		foreach ($sniffCodes as $sniffCode) {
			$ignoreList->set($sniffCode, true);
		}

		$phpcsFile->tokenizer->ignoredLines[$line] = $ignoreList;
	}

}
