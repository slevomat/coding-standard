<?php // lint >= 8.0

class Whatever
{

	/** @var int $a */ #[A1]
	private $a;

	/** @var int $b */ #[A1]
	private $b;

	/** @var int $c */ #[A1] private $c;

	/** @var int $d */ #[A1]
	#[A2] private $d;

	public function __construct(
		/** Promoted $e. */ #[A1] private $e,
		private $f, /** Promoted $g. */ #[A1] private $g,
		private $h, /** Promoted $i. */ #[A1]
		private $i
	) {
	}

	/** First comment for $k. */ /** Second comment for $k. */ #[A1] #[A2] private $k;

	/** @var int $l */ // phpcs:ignore Generic.Commenting.DocComment.MissingShort
	#[A1]
	private $l;

	/** @var int $m */ /* Block comment. */
	#[A1]
	private $m;

	/** @var int $n */
	#[A1]
	// Line comment.
	private $n;

	private $o; /** @var int $p */ // phpcs:ignore Generic.Commenting.DocComment.MissingShort
	#[A1]
	private $p;

	/** @var int $q */ // phpcs:ignore Generic.Commenting.DocComment.MissingShort
	#[A1]
	private $q;

	/** @var int $r */ /* Explanation. */ // phpcs:ignore Generic.Commenting.DocComment.MissingShort
	#[A1]
	private $r;

	/** @var int $s */ #[A1]
	/* Block comment
	 * continues here. */
	private $s;

}
