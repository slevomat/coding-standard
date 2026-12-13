<?php

function condition1($a, $b, $c, $d)
{
	if (($a || $b) !== $c) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition2($a, $b, $c, $d)
{
	if (!$a !== $b) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition3($a, $b, $c, $d)
{
	if (!in_array($a, $b, true) !== true) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition4($a, $b, $c, $d)
{
	if (!($a % 2)) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition5($a, $b, $c, $d)
{
	if (!(count($a) - 1)) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition6($a, $b, $c, $d)
{
	if (!($a | $b)) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition7($a, $b, $c, $d)
{
	if (!($a . $b)) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition8($a, $b, $c, $d)
{
	if (!($a = foo())) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition9($a, $b, $c, $d)
{
	if (($a = foo()) !== null) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition10($a, $b, $c, $d)
{
	if (!($a && $b = foo())) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition11($a, $b, $c, $d)
{
	if (!$a || ($b ?? true)) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition12($a, $b, $c, $d)
{
	if (!$a || ($b || $c)) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition13($a, $b, $c, $d)
{
	if (($a || $b) || !$c) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition14($a, $b, $c, $d)
{
	if (((!$a || !$b) && !$c) || !$d) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition15($a, $b, $c, $d)
{
	if (!($a instanceof Foo)) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition16($a, $b, $c, $d)
{
	if ($a instanceof Foo) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition17($a, $b, $c, $d)
{
	if (!foo($a ?? $b, $a === $b)) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition18($a, $b, $c, $d)
{
	if ($a + 1 <= $b) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition19($a, $b, $c, $d)
{
	if (!($a <=> $b)) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition20($a, $b, $c, $d)
{
	if ([$a || $b] !== $c) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition21($a, $b, $c, $d)
{
	if (!($a & $b) || !$c) {
		return;
	}

	doSomething();
	doSomethingElse();
}

function condition22($a, $b, $c, $d)
{
	if (!($a & $b === $c)) {
		return;
	}

	doSomething();
	doSomethingElse();
}
