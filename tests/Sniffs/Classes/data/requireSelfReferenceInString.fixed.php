<?php

namespace Foo;

class Status
{

	public const ACTIVE = 'active';

	public function title(Translator $translator): string
	{
		return "Status: {$translator->trans(Status::ACTIVE)}";
	}

}
