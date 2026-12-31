<?php declare(strict_types = 1);

namespace TestStandard\Sniffs\Indentation;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;
use SlevomatCodingStandard\Helpers\IndentationHelper;
use const T_OPEN_TAG;

class PrioritySniff implements Sniff
{

	/** @var (callable(File, int): void)|null */
	public static $callback = null;

	/**
	 * @return array<int, (int|string)>
	 */
	public function register(): array
	{
		IndentationHelper::prioritizeOpenTagListener($this);

		return [T_OPEN_TAG];
	}

	/**
	 * @param int $stackPtr
	 */
	public function process(File $phpcsFile, $stackPtr): void
	{
		if (self::$callback !== null) {
			(self::$callback)($phpcsFile, $stackPtr);
		}
	}

}
