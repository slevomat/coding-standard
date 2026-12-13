<?php

function condition1($a, $b, $c, $d)
{
	if (($a || $b) === $c) {
		doSomething();
		doSomethingElse();
	}
}

function condition2($a, $b, $c, $d)
{
	if (!$a === $b) {
		doSomething();
		doSomethingElse();
	}
}

function condition3($a, $b, $c, $d)
{
	if (!in_array($a, $b, true) === true) {
		doSomething();
		doSomethingElse();
	}
}

function condition4($a, $b, $c, $d)
{
	if ($a % 2) {
		doSomething();
		doSomethingElse();
	}
}

function condition5($a, $b, $c, $d)
{
	if (count($a) - 1) {
		doSomething();
		doSomethingElse();
	}
}

function condition6($a, $b, $c, $d)
{
	if ($a | $b) {
		doSomething();
		doSomethingElse();
	}
}

function condition7($a, $b, $c, $d)
{
	if ($a . $b) {
		doSomething();
		doSomethingElse();
	}
}

function condition8($a, $b, $c, $d)
{
	if ($a = foo()) {
		doSomething();
		doSomethingElse();
	}
}

function condition9($a, $b, $c, $d)
{
	if (($a = foo()) === null) {
		doSomething();
		doSomethingElse();
	}
}

function condition10($a, $b, $c, $d)
{
	if ($a && $b = foo()) {
		doSomething();
		doSomethingElse();
	}
}

function condition11($a, $b, $c, $d)
{
	if ($a && !($b ?? true)) {
		doSomething();
		doSomethingElse();
	}
}

function condition12($a, $b, $c, $d)
{
	if ($a && !($b || $c)) {
		doSomething();
		doSomethingElse();
	}
}

function condition13($a, $b, $c, $d)
{
	if (!($a || $b) && $c) {
		doSomething();
		doSomethingElse();
	}
}

function condition14($a, $b, $c, $d)
{
	if ((($a && $b) || $c) && $d) {
		doSomething();
		doSomethingElse();
	}
}

function condition15($a, $b, $c, $d)
{
	if ($a instanceof Foo) {
		doSomething();
		doSomethingElse();
	}
}

function condition16($a, $b, $c, $d)
{
	if (!$a instanceof Foo) {
		doSomething();
		doSomethingElse();
	}
}

function condition17($a, $b, $c, $d)
{
	if (foo($a ?? $b, $a === $b)) {
		doSomething();
		doSomethingElse();
	}
}

function condition18($a, $b, $c, $d)
{
	if ($a + 1 > $b) {
		doSomething();
		doSomethingElse();
	}
}

function condition19($a, $b, $c, $d)
{
	if ($a <=> $b) {
		doSomething();
		doSomethingElse();
	}
}

function condition20($a, $b, $c, $d)
{
	if ([$a || $b] === $c) {
		doSomething();
		doSomethingElse();
	}
}

function condition21($a, $b, $c, $d)
{
	if ($a & $b && $c) {
		doSomething();
		doSomethingElse();
	}
}

function condition22($a, $b, $c, $d)
{
	if ($a & $b === $c) {
		doSomething();
		doSomethingElse();
	}
}
