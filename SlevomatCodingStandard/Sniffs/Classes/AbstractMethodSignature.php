<?php declare(strict_types = 1);

namespace SlevomatCodingStandard\Sniffs\Classes;

use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;
use SlevomatCodingStandard\Helpers\TokenHelper;
use function in_array;
use function strpos;
use function substr;
use const T_CLOSE_PARENTHESIS;
use const T_DOC_COMMENT_WHITESPACE;
use const T_FUNCTION;
use const T_OPEN_CURLY_BRACKET;
use const T_SEMICOLON;
use const T_WHITESPACE;

/**
 * @internal
 */
abstract class AbstractMethodSignature implements Sniff
{

	/**
	 * @return array<int, (int|string)>
	 */
	public function register(): array
	{
		return [T_FUNCTION];
	}

	/**
	 * @return array<int, int>
	 */
	protected function getSignatureStartAndEndPointers(File $phpcsFile, int $methodPointer): array
	{
		$signatureStartPointer = TokenHelper::findFirstTokenOnLine($phpcsFile, $methodPointer);

		/** @var int $pointerAfterSignatureEnd */
		$pointerAfterSignatureEnd = TokenHelper::findNext($phpcsFile, [T_OPEN_CURLY_BRACKET, T_SEMICOLON], $methodPointer + 1);
		if ($phpcsFile->getTokens()[$pointerAfterSignatureEnd]['code'] === T_SEMICOLON) {
			return [$signatureStartPointer, $pointerAfterSignatureEnd];
		}

		/** @var int $signatureEndPointer */
		$signatureEndPointer = TokenHelper::findPreviousEffective($phpcsFile, $pointerAfterSignatureEnd - 1);

		return [$signatureStartPointer, $signatureEndPointer];
	}

	protected function getSignature(File $phpcsFile, int $signatureStartPointer, int $signatureEndPointer): string
	{
		$tokens = $phpcsFile->getTokens();

		$signature = '';
		$whitespace = '';

		for ($i = $signatureStartPointer; $i <= $signatureEndPointer; $i++) {
			if (in_array($tokens[$i]['code'], [T_WHITESPACE, T_DOC_COMMENT_WHITESPACE], true)) {
				$whitespace .= $tokens[$i]['content'];
				continue;
			}

			$isAfterParenthesisOpener = substr($signature, -1) === '(';
			if (!$isAfterParenthesisOpener && $tokens[$i]['code'] !== T_CLOSE_PARENTHESIS) {
				$signature .= strpos($whitespace, $phpcsFile->eolChar) === false ? $whitespace : ' ';
			}

			$signature .= $tokens[$i]['content'];
			$whitespace = '';
		}

		return $signature;
	}

}
