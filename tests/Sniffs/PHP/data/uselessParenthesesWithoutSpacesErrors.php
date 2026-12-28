<?php

function ($a, $b) {
	echo($a);
	print(foo());
	$c = ($a)and $b;
	foreach (($a)as $e) {
	}
	switch ($a) {
		case(1):
			return(1 + 2);
		case 2:
			throw(new Exception());
		case 3:
			return('string');
	}
	return(foo());
};
