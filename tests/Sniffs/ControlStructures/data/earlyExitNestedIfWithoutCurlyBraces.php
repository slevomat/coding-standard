<?php

function ($values, $a) {
	foreach ($values as $value) {
		if ($value) {
			if ($a) echo $value;
			return;
		}
	}
};

function ($a, $b) {
	if ($a) {
		if ($b) return 1;
		return 2;
	} else {
		return 3;
	}
};

// Following code is still checked
function ($a) {
	if ($a) {
		return 1;
	} else {
		return 2;
	}
};
