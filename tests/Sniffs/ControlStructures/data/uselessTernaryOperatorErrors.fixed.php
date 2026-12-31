<?php

function () {
	return true;
};

function () {
	$a = false;
};

function ($bool) {
	$b = $bool ? true : false;
};

function ($bool) {
	$c = ($bool ? false : true);
};

function ($array) {
	echo count($array) > 0;
};

function ($array) {
	if (count($array) <= 0) {

	}
};

function () {
	$d = [10 !== 100];
};

function () {
	$e = [
		1,
		10 !== 100,
		3,
	];
};

function () {
	$f = [
		1 => 10 !== 100,
	];
};

function () {
	switch (true) {
		case 10 !== 100:
			break;
	}
};

function () {
	return true;
};

function () {
	return false ?: true;
};

function ($request) {
	$withFiles = \count($request->request->all()) !== 0
		&& \array_key_exists('with_files', $request->request->get('form'))
		&& $request->request->get('form')['with_files'] === '1';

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
	return !in_array($a, [1, 2], true) || !$b;
};

function ($a, $b) {
	$string = 'a';
	$string .= $a !== $b;
	echo $a !== $b;
	if ($a) {
		$b = fn () => $a !== $b;
	}
	$a !== $b;

	return $a === $b ? ['a' => $a, 'b' => foo($a, $b) <= 1] : $b;
};

function ($a, $b, $c) {
	return $a ?? $b === $c ? true : false;
};

function ($a, $b) {
	return $a->{'b'} !== $b;
};

function ($a) {
	$r = $a === 1 and sideEffect();
};

function ($a) {
	$r = (print $a === 1) ? true : false;
};

function ($a) {
	$r = $a === 1 ?: sideEffect();
};

function ($a, $b) {
	$r = $a === 1;
};

function ($key, $a) {
	$r = [$key === 'x' => $a ? true : false];
};

function ($a) {
	$r = $a === 1 ?>Hello<?php echo 'retained';
};

function ($a) {
	$r = $a === 1;
};

function ($a) {
	$r = $a === 1;
};

function ($a) {
	$r = $a === 1;
};

function ($a) {
	$r = $a === 1 ? true : false ?? yield 1;
};

function ($a) {
	foo($a === 1, 2);
};

function ($flag) {
	$r = !$flag || function (): void {} === null;
};

function ($flag) {
	$r = !$flag || static function (): int {} === null;
};

function ($flag) {
	$r = !$flag || new class () { public function foo(): void {} } === null;
};

function ($a) {
	$r = [$a === 1 => 2];
};

function ($flag, $a) {
	$r = !$flag || ![0 => $a === 1, 1 => 'fallback'];
};

function ($override, $a) {
	$r = $override ?? [0 => $a] === [0 => 1] ? true : false;
};

echo !$a !== $b;
$r = $ready ? true : null;
$r = $a === 1;
$r = true;
$r = $a === 1;
$r = true;
$r = true and $c = 4;
