<?php

function () {
	if ($a) {
		return 1;
	} else if ($b) {
		return 2;
	}

	if ($c) {
		doC();
	}

	doD();
};

function () {
	if ($a) {
		return 1;
	} else if ($b) {
		return 2;
	}

	if ($c) {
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

	doD();
}
