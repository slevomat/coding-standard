<?php

namespace Foo;

class Whatever
{

	public function title(Logger $logger): string
	{
		return "Code {$logger->code(ValidationException::CODE)}";
	}

}
