<?php

function () {
	return true ? true : false;
};

function () {
	$a = false ? true : false;
};

function ($bool) {
	$b = $bool ? true : false;
};

function ($bool) {
	$c = ($bool ? false : true);
};

function ($array) {
	echo count($array) > 0 ? true : false;
};

function ($array) {
	if (count($array) > 0 ? false : true) {

	}
};

function () {
	$d = [10 === 100 ? false : true];
};

function () {
	$e = [
		1,
		10 === 100 ? false : true,
		3,
	];
};

function () {
	$f = [
		1 => 10 === 100 ? false : true,
	];
};

function () {
	switch (true) {
		case 10 === 100 ? false : true:
			break;
	}
};

function () {
	return true ?: false;
};

function () {
	return false ?: true;
};

function ($request) {
	$withFiles = \count($request->request->all()) !== 0
		&& \array_key_exists('with_files', $request->request->get('form'))
		&& $request->request->get('form')['with_files'] === '1' ? true : false;

	return $withFiles;
};

function ($a) {
	return $a === 1 ? true : true;
};

function ($a) {
	return $a === 1 ? false : false;
};

function ($a) {
	return $a === 1 ?: true;
};

function ($a) {
	return $a ? true : true;
};

function ($a) {
	return $a ? false : false;
};

function ($a, $b) {
	return in_array($a, [1, 2], true) && $b ? false : true;
};

function ($a, $b) {
	$string = 'a';
	$string .= $a === $b ? false : true;
	echo $a === $b ? false : true;
	if ($a) {
		$b = fn () => $a === $b ? false : true;
	}
	$a === $b ? false : true;

	return $a === $b ? ['a' => $a, 'b' => foo($a, $b) > 1 ? false : true] : $b;
};

function ($a, $b, $c) {
	return $a ?? $b === $c ? true : false;
};

function ($a, $b) {
	return $a->{'b'} === $b ? false : true;
};
