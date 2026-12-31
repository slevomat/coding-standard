<?php

// "else if" on the last position in scope
function () {
	if ($a) {
		doA();
	} else if ($b) {
		doB();
	}
};

function () {
	if ($a) {
		return 1;
	} else if ($b) {
		doB();
	}
};

foreach ($values as $value) {
	if ($a) {
		doA();
	}
	else
		if ($b) {
			doB();
		}
}

// Code of the last branch would be called for $a too
function () {
	if ($a) {
		doA();
	} else if ($b) {
		return 1;
	} else {
		doC();
	}

	doD();
};

function () {
	if ($a) {
		doA();
	} else if ($b) {
		doB();
	} else {
		return 1;
	}

	doD();
};

function () {
	if ($a) {
		doA();
	} else if ($b) {
		return 1;
	} elseif ($c) {
		doC();
	}

	doD();
};

function () {
	if ($a) doA();
	else if ($b) {
		return 1;
	} else {
		doC();
	}

	doD();
};
