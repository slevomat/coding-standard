<?php // lint >= 8.5

class Whatever
{

	private function first()
	{
	} // End of first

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

	private function third()
	{
	}

	private $heredoc = <<<TEXT
        text
TEXT;

	// Comment of property
	private $property; // Comment on the same line

}
