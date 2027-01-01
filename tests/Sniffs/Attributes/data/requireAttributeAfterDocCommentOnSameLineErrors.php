<?php // lint >= 8.0

class Whatever
{

	#[A1]
	/** @var int $a */ private $a;

	#[A1] /** @var int $b */
	private $b;

	#[A1] /** @var int $c */ private $c;

	#[A1]
	#[A2] /** @var int $d */ private $d;

	public function __construct(
		#[A1] /** Promoted $e. */ private $e,
		private $f, #[A1] /** Promoted $g. */ private $g,
		private $h, #[A1]
		/** Promoted $i. */
		private $i
	) {
	}

	#[A1] /** First comment for $k. */ #[A2] /** Second comment for $k. */ private $k;

	#[A1]
	/** @var int $l */ // phpcs:ignore Generic.Commenting.DocComment.MissingShort
	private $l;

	#[A1]
	/** @var int $m */ /* Block comment. */
	private $m;

	#[A1]
	/** @var int $n */
	// Line comment.
	private $n;

	private $o; #[A1]
	/** @var int $p */ // phpcs:ignore Generic.Commenting.DocComment.MissingShort
	private $p;

	#[A1] /** @var int $q */ // phpcs:ignore Generic.Commenting.DocComment.MissingShort
	private $q;

	#[A1] /** @var int $r */ /* Explanation. */ // phpcs:ignore Generic.Commenting.DocComment.MissingShort
	private $r;

	#[A1]
	/** @var int $s */ /* Block comment
	 * continues here. */
	private $s;

}
