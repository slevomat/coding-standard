<?php declare(strict_types = 1);

namespace SlevomatCodingStandard\Helpers;

use PHP_CodeSniffer\Config;
use PHP_CodeSniffer\Files\DummyFile;
use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Runner;
use PHP_CodeSniffer\Sniffs\Sniff;
use PHP_CodeSniffer\Standards\Generic\Sniffs\WhiteSpace\ScopeIndentSniff;
use PHP_CodeSniffer\Util\IgnoreList;
use ReflectionClass;
use function array_keys;
use const PHP_VERSION_ID;
use const T_OPEN_TAG;
use const T_STRING_CONCAT;

class IndentationHelperTest extends TestCase
{

	public function testPrioritizeOpenTagListener(): void
	{
		$sniffClass = $this->loadPrioritySniffClass();
		$sniff = new $sniffClass();

		$codeSniffer = new Runner();
		$codeSniffer->config = new Config(['-s']);
		$codeSniffer->init();

		$codeSniffer->ruleset->sniffs = [
			ScopeIndentSniff::class => new ScopeIndentSniff(),
			$sniffClass => $sniff,
		];

		$codeSniffer->ruleset->populateTokenListeners();

		$openTagListenerClasses = array_keys($codeSniffer->ruleset->tokenListeners[T_OPEN_TAG]);
		self::assertSame($sniffClass, $openTagListenerClasses[0]);
	}

	public function testIgnoreConflictingIndentationSniffsOnLine(): void
	{
		$phpcsFile = $this->getCodeSnifferFile(__DIR__ . '/data/indentationHelper.php');

		IndentationHelper::ignoreConflictingIndentationSniffsOnLine($phpcsFile, 3);
		$ignoreList = $phpcsFile->tokenizer->ignoredLines[3];
		self::assertInstanceOf(IgnoreList::class, $ignoreList);
		self::assertTrue($ignoreList->isIgnored('Generic.WhiteSpace.ScopeIndent.Incorrect'));
		self::assertTrue($ignoreList->isIgnored('Generic.WhiteSpace.ScopeIndent.IncorrectExact'));
		self::assertTrue($ignoreList->isIgnored('PEAR.Functions.FunctionDeclaration.Indent'));
		self::assertTrue($ignoreList->isIgnored('Squiz.Functions.MultiLineFunctionDeclaration.Indent'));

		$existingIgnoreList = IgnoreList::getNewInstanceFrom(null);
		$existingIgnoreList->set('Custom.Sniff.Code', true);
		$phpcsFile->tokenizer->ignoredLines[4] = $existingIgnoreList;

		IndentationHelper::ignoreConflictingIndentationSniffsOnLine($phpcsFile, 4);
		$mergedIgnoreList = $phpcsFile->tokenizer->ignoredLines[4];
		self::assertInstanceOf(IgnoreList::class, $mergedIgnoreList);
		self::assertTrue($mergedIgnoreList->isIgnored('Custom.Sniff.Code'));
		self::assertTrue($mergedIgnoreList->isIgnored('Generic.WhiteSpace.ScopeIndent.Incorrect'));
	}

	public function testReformatOperatorAsLeading(): void
	{
		$phpcsFile = $this->processWithPrioritySniff(
			"<?php\n\$a = 'foo' .\n'bar';\n",
			function (File $file): void {
				$operatorPointer = $this->findPointerByLineAndType($file, 2, T_STRING_CONCAT);
				$beforePointer = TokenHelper::findPreviousEffective($file, $operatorPointer - 1);
				$afterPointer = TokenHelper::findNextEffective($file, $operatorPointer + 1);

				$file->fixer->beginChangeset();
				IndentationHelper::reformatOperatorAsLeading($file, $beforePointer, $operatorPointer, $afterPointer, '    ');
				$file->fixer->endChangeset();
			},
			true,
		);

		self::assertSame("<?php\n\$a = 'foo'\n\t. 'bar';\n", $phpcsFile->fixer->getContents());
	}

	public function testCheckLeadingOperatorIndentationValid(): void
	{
		$phpcsFile = $this->processWithPrioritySniff(
			"<?php\n\$a = 'foo'\n    . 'bar';\n",
			function (File $file): void {
				$operatorPointer = $this->findPointerByLineAndType($file, 3, T_STRING_CONCAT);
				$afterPointer = TokenHelper::findNextEffective($file, $operatorPointer + 1);

				IndentationHelper::checkLeadingOperatorIndentation(
					$file,
					$operatorPointer,
					$afterPointer,
					'    ',
					'Operator has invalid indentation.',
					'InvalidOperatorIndentation',
				);
			},
		);

		self::assertSame(0, $phpcsFile->getErrorCount());
	}

	public function testCheckLeadingOperatorIndentationReportsWithoutFixer(): void
	{
		$phpcsFile = $this->processWithPrioritySniff(
			"<?php\n\$a = 'foo'\n.  'bar';\n",
			function (File $file): void {
				$operatorPointer = $this->findPointerByLineAndType($file, 3, T_STRING_CONCAT);
				$afterPointer = TokenHelper::findNextEffective($file, $operatorPointer + 1);

				IndentationHelper::checkLeadingOperatorIndentation(
					$file,
					$operatorPointer,
					$afterPointer,
					'    ',
					'Operator has invalid indentation.',
					'InvalidOperatorIndentation',
				);
			},
		);

		self::assertSame(1, $phpcsFile->getErrorCount());
	}

	public function testCheckLeadingOperatorIndentationFixesInvalidIndentationAndSpacing(): void
	{
		$errorCounts = [];
		$phpcsFile = $this->processWithPrioritySniff(
			"<?php\n\$a = 'foo'\n  .   'bar';\n",
			function (File $file) use (&$errorCounts): void {
				$operatorPointer = $this->findPointerByLineAndType($file, 3, T_STRING_CONCAT);
				$afterPointer = TokenHelper::findNextEffective($file, $operatorPointer + 1);

				IndentationHelper::checkLeadingOperatorIndentation(
					$file,
					$operatorPointer,
					$afterPointer,
					'    ',
					'Operator has invalid indentation.',
					'InvalidOperatorIndentation',
				);

				$errorCounts[] = $file->getErrorCount();
			},
			true,
		);

		self::assertSame([1, 0], $errorCounts);
		self::assertSame(0, $phpcsFile->getErrorCount());
		self::assertSame("<?php\n\$a = 'foo'\n\t. 'bar';\n", $phpcsFile->fixer->getContents());
	}

	public function testFixLineIndentationWithoutLeadingWhitespace(): void
	{
		$phpcsFile = $this->processWithPrioritySniff(
			"<?php\n\$a = 'foo'\n. 'bar';\n",
			function (File $file): void {
				$operatorPointer = $this->findPointerByLineAndType($file, 3, T_STRING_CONCAT);

				$file->fixer->beginChangeset();
				IndentationHelper::fixLineIndentation($file, $operatorPointer, '    ');
				$file->fixer->endChangeset();
			},
			true,
		);

		self::assertSame("<?php\n\$a = 'foo'\n\t. 'bar';\n", $phpcsFile->fixer->getContents());
	}

	public function testGetExpressionStartPointer(): void
	{
		$phpcsFile = $this->getCodeSnifferFile(__DIR__ . '/data/indentationHelper.php');
		$tokens = $phpcsFile->getTokens();

		// Simple assignment
		$op = $this->findPointerByLineAndType($phpcsFile, 3, T_STRING_CONCAT);
		self::assertSame('$x', $tokens[IndentationHelper::getExpressionStartPointer($phpcsFile, $op)]['content']);

		// Short array literal
		$op = $this->findPointerByLineAndType($phpcsFile, 5, T_STRING_CONCAT);
		self::assertSame('[', $tokens[IndentationHelper::getExpressionStartPointer($phpcsFile, $op)]['content']);

		// Parenthesized expression
		$op = $this->findPointerByLineAndType($phpcsFile, 7, T_STRING_CONCAT);
		self::assertSame('(', $tokens[IndentationHelper::getExpressionStartPointer($phpcsFile, $op)]['content']);

		// Closure expression
		$op = $this->findPointerByLineAndType($phpcsFile, 10, T_STRING_CONCAT);
		self::assertSame('function', $tokens[IndentationHelper::getExpressionStartPointer($phpcsFile, $op)]['content']);

		// Anonymous class expression
		$op = $this->findPointerByLineAndType($phpcsFile, 13, T_STRING_CONCAT);
		self::assertSame('new', $tokens[IndentationHelper::getExpressionStartPointer($phpcsFile, $op)]['content']);

		// Dynamic property curly brace (non-closure/anon-class/match closer)
		$op = $this->findPointerByLineAndType($phpcsFile, 15, T_STRING_CONCAT);
		self::assertSame('$obj', $tokens[IndentationHelper::getExpressionStartPointer($phpcsFile, $op)]['content']);
	}

	public function testGetExpressionStartPointerMatch(): void
	{
		if (PHP_VERSION_ID < 80000) {
			self::markTestSkipped('Match expressions require PHP 8.0 or newer.');
		}

		$phpcsFile = $this->getCodeSnifferFile(__DIR__ . '/data/indentationHelperMatch.php');
		$tokens = $phpcsFile->getTokens();

		$op = $this->findPointerByLineAndType($phpcsFile, 5, T_STRING_CONCAT);
		self::assertSame('match', $tokens[IndentationHelper::getExpressionStartPointer($phpcsFile, $op)]['content']);
	}

	/**
	 * @return class-string<Sniff>
	 */
	private function loadPrioritySniffClass(): string
	{
		require_once __DIR__ . '/data/indentationHelperSniff.php';

		/** @var class-string<Sniff> $sniffClass */
		$sniffClass = 'TestStandard\\Sniffs\\Indentation\\PrioritySniff';

		return $sniffClass;
	}

	/**
	 * @param callable(File, int): void $callback
	 */
	private function processWithPrioritySniff(string $code, callable $callback, bool $enableFixer = false): DummyFile
	{
		$sniffClass = $this->loadPrioritySniffClass();

		$codeSniffer = new Runner();
		$codeSniffer->config = new Config(['-s']);
		$codeSniffer->init();
		$codeSniffer->config->tabWidth = 4;

		$codeSniffer->ruleset->sniffs = [
			$sniffClass => new $sniffClass(),
		];
		$codeSniffer->ruleset->populateTokenListeners();

		$phpcsFile = new DummyFile($code, $codeSniffer->ruleset, $codeSniffer->config);
		$reflection = new ReflectionClass($sniffClass);
		$reflection->setStaticPropertyValue('callback', $callback);

		try {
			if ($enableFixer) {
				$phpcsFile->fixer->enabled = true;
			}
			$phpcsFile->process();
			if ($enableFixer) {
				$phpcsFile->fixer->fixFile();
			}
		} finally {
			$reflection->setStaticPropertyValue('callback', null);
		}

		return $phpcsFile;
	}

}
