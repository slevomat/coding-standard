<?php

namespace App;

final class Report
{

	public function title(object $date): string
	{
		return "Report of {$date->format(\DateTimeInterface::ATOM)}";
	}

}
