<?php

class Whatever
{

	// Comment of property
	private $property; // Comment on the same line

	private $heredoc = <<<TEXT
	    text
	    TEXT;

	/*
	 * Section
	 */

	/**
	 * Second
	 */
	#[Attribute(static function (): bool { return true; })]
	public function second()
	{
	}

	private function first()
	{
	} // End of first

}
