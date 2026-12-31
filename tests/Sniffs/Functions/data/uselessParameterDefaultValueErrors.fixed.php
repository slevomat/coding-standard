<?php // lint >= 7.4

function a(?int $a, $aa)
{

}

function b(
	$b,
	?int $bb,
	$bbb,
	$bbbb
) {

}

function c($c, $cc, ...$ccc)
{

}

fn ($d, $dd, ...$ddd) => $d;

function e(
	#[Whatever(1, 2)] $e,
	#[Whatever(3, 4)] $ee
) {

}
