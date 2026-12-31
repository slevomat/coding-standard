<?php // lint >= 8.5

class Whatever
{

	private $heredoc = <<<TEXT
        text
TEXT;

	// Comment of property
	private $property; // Comment on the same line

	/*
	 * Section
	 */

	/**
	 * Second
	 */
	#[Whatever(static function (): bool { return true; })]
	public function second()
	{
	}

	private function first()
	{
	} // End of first

	private function third()
	{
	}

}
