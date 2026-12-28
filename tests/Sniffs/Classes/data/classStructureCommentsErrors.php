<?php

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
	#[Attribute(static function (): bool { return true; })]
	public function second()
	{
	}

	// Comment of property
	private $property; // Comment on the same line

	private $heredoc = <<<TEXT
	    text
	    TEXT;

}
