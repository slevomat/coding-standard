<?php

function () {
	if ($a) {
		return 1;
	} else if ($b) {
		return 2;
	} else {
		if ($c) {
			doC();
		}
	}

	doD();
};

function () {
	if ($a) {
		return 1;
	} else if ($b) {
		return 2;
	} elseif ($c) {
		doC();
	}

	doD();
};

foreach ($values as $value) {
	if ($a) {
		continue;
	}
	else if ($b) {
		break;
	}
	else if ($c) {
		continue;
	}
	else {
		doD();
	}
}
