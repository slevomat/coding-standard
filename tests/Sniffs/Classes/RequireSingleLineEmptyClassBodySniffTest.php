<?php declare(strict_types = 1);

namespace SlevomatCodingStandard\Sniffs\Classes;

use SlevomatCodingStandard\Sniffs\TestCase;

class RequireSingleLineEmptyClassBodySniffTest extends TestCase
{

	public function testNoErrors(): void
	{
		$report = self::checkFile(__DIR__ . '/data/requireSingleLineEmptyClassBodyNoErrors.php');
		self::assertNoSniffErrorInFile($report);
	}

	public function testErrors(): void
	{
		$report = self::checkFile(__DIR__ . '/data/requireSingleLineEmptyClassBodyErrors.php');

		self::assertSame(18, $report->getErrorCount());

		self::assertSniffError($report, 4, RequireSingleLineEmptyClassBodySniff::CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED);
		self::assertSniffError($report, 8, RequireSingleLineEmptyClassBodySniff::CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED);
		self::assertSniffError($report, 13, RequireSingleLineEmptyClassBodySniff::CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED);
		self::assertSniffError($report, 16, RequireSingleLineEmptyClassBodySniff::CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED);
		self::assertSniffError($report, 18, RequireSingleLineEmptyClassBodySniff::CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED);
		self::assertSniffError($report, 20, RequireSingleLineEmptyClassBodySniff::CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED);
		self::assertSniffError($report, 22, RequireSingleLineEmptyClassBodySniff::CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED);
		self::assertSniffError($report, 24, RequireSingleLineEmptyClassBodySniff::CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED);
		self::assertSniffError($report, 30, RequireSingleLineEmptyClassBodySniff::CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED);
		self::assertSniffError($report, 34, RequireSingleLineEmptyClassBodySniff::CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED);
		self::assertSniffError($report, 38, RequireSingleLineEmptyClassBodySniff::CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED);
		self::assertSniffError($report, 42, RequireSingleLineEmptyClassBodySniff::CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED);
		self::assertSniffError($report, 46, RequireSingleLineEmptyClassBodySniff::CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED);
		self::assertSniffError($report, 50, RequireSingleLineEmptyClassBodySniff::CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED);
		self::assertSniffError($report, 54, RequireSingleLineEmptyClassBodySniff::CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED);
		self::assertSniffError($report, 61, RequireSingleLineEmptyClassBodySniff::CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED);
		self::assertSniffError($report, 64, RequireSingleLineEmptyClassBodySniff::CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED);
		self::assertSniffError($report, 68, RequireSingleLineEmptyClassBodySniff::CODE_EMPTY_CLASS_BODY_NOT_ABBREVIATED);

		self::assertAllFixedInFile($report);
	}

	public function testMultipleOpenTagsNoErrors(): void
	{
		$report = self::checkFile(__DIR__ . '/data/requireSingleLineEmptyClassBodyMultipleOpenTagsNoErrors.php');
		self::assertNoSniffErrorInFile($report);
	}

	public function testLiveCodingNoErrors(): void
	{
		$report = self::checkFile(__DIR__ . '/data/requireSingleLineEmptyClassBodyLiveCodingNoErrors.php');
		self::assertNoSniffErrorInFile($report);
	}

}
