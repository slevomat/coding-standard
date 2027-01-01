<?php declare(strict_types = 1);

namespace SlevomatCodingStandard\Sniffs\Attributes;

use SlevomatCodingStandard\Sniffs\TestCase;
use const PHP_VERSION_ID;

class RequireAttributeAfterDocCommentSniffTest extends TestCase
{

	public function testNoErrors(): void
	{
		$report = self::checkFile(__DIR__ . '/data/requireAttributeAfterDocCommentNoErrors.php');
		self::assertNoSniffErrorInFile($report);
	}

	public function testErrors(): void
	{
		$report = self::checkFile(__DIR__ . '/data/requireAttributeAfterDocCommentErrors.php');

		self::assertSame(3, $report->getErrorCount());

		self::assertSniffError($report, 4, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);
		self::assertSniffError($report, 10, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);
		self::assertSniffError($report, 17, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);

		self::assertAllFixedInFile($report);
	}

	public function testOnSameLineErrors(): void
	{
		$report = self::checkFile(__DIR__ . '/data/requireAttributeAfterDocCommentOnSameLineErrors.php');

		self::assertSame(16, $report->getErrorCount());

		self::assertSniffError($report, 6, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);
		self::assertSniffError($report, 9, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);
		self::assertSniffError($report, 12, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);
		self::assertSniffError($report, 15, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);
		self::assertSniffError($report, 18, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);
		self::assertSniffError($report, 19, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);
		self::assertSniffError($report, 20, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);
		self::assertSniffError($report, 26, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);
		self::assertSniffError($report, 28, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);
		self::assertSniffError($report, 32, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);
		self::assertSniffError($report, 36, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);
		self::assertSniffError($report, 41, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);
		self::assertSniffError($report, 45, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);
		self::assertSniffError($report, 48, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);
		self::assertSniffError($report, 51, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);

		self::assertAllFixedInFile($report);
	}

	public function testMultilineErrors(): void
	{
		if (PHP_VERSION_ID < 80000) {
			self::markTestSkipped('A multiline doc comment starting on the attribute line requires PHP 8.0+.');
		}

		$report = self::checkFile(__DIR__ . '/data/requireAttributeAfterDocCommentMultilineErrors.php');

		self::assertSame(1, $report->getErrorCount());
		self::assertSniffError($report, 6, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);

		self::assertAllFixedInFile($report);
	}

	public function testLiveCodingErrors(): void
	{
		$report = self::checkFile(__DIR__ . '/data/requireAttributeAfterDocCommentLiveCodingErrors.php');

		self::assertSame(1, $report->getErrorCount());
		self::assertSniffError($report, 3, RequireAttributeAfterDocCommentSniff::CODE_ATTRIBUTE_BEFORE_DOC_COMMENT);

		// Run one fixer pass because the resulting attribute is still at the end of an unfinished file.
		$report->disableCaching();
		$report->fixer->enabled = true;
		$report->process();

		self::assertStringEqualsFile(
			__DIR__ . '/data/requireAttributeAfterDocCommentLiveCodingErrors.fixed.php',
			$report->fixer->getContents(),
		);
	}

	public function testInvalidAttributePriorPhp80(): void
	{
		$report = self::checkFile(__DIR__ . '/data/requireAttributeAfterDocCommentInvalidAttribute.php');
		self::assertNoSniffErrorInFile($report);
	}

}
