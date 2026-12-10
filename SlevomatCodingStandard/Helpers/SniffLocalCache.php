<?php declare(strict_types = 1);

namespace SlevomatCodingStandard\Helpers;

use Closure;
use PHP_CodeSniffer\Files\File;
use function array_key_exists;

/**
 * @internal
 */
final class SniffLocalCache
{

	/**
	 * Values for the current content of the file being processed only: a different file or a further fixer loop
	 * means different content, for which the previous values are never read again.
	 *
	 * @phpcsSuppress SlevomatCodingStandard.TypeHints.DisallowMixedTypeHint
	 * @var array<string, mixed>
	 */
	private static array $cache = [];

	private static ?string $filename = null;

	private static ?int $fixerLoops = null;

	/**
	 * @phpcsSuppress SlevomatCodingStandard.TypeHints.DisallowMixedTypeHint
	 * @return mixed
	 */
	public static function getAndSetIfNotCached(File $phpcsFile, string $key, Closure $lazyValue)
	{
		$filename = $phpcsFile->getFilename();
		$fixerLoops = $phpcsFile->fixer !== null ? $phpcsFile->fixer->loops : 0;

		if ($filename !== self::$filename || $fixerLoops !== self::$fixerLoops) {
			self::$cache = [];
			self::$filename = $filename;
			self::$fixerLoops = $fixerLoops;
		}

		if (!array_key_exists($key, self::$cache)) {
			self::$cache[$key] = $lazyValue();
		}

		return self::$cache[$key];
	}

}
