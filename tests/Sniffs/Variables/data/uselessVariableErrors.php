<?php

function () {
	$a = true;
	return $a;
};

function () {
	$b += 1;
	return $b;
};

function () {
	$c -= 1;
	return $c;
};

function () {
	$d *= 1;
	return $d;
};

function () {
	$e /= 1;
	return $e;
};

function () {
	$f **= 1;
	return $f;
};

function () {
	$g %= 1;
	return $g;
};

function () {
	$h &= 1;
	return $h;
};

function () {
	$i |= 1;
	return $i;
};

function () {
	$j ^= 1;
	return $j;
};

function () {
	$k <<= 1;
	return $k;
};

function () {
	$l >>= 1;
	return $l;
};

function () {
	$m .= 1;
	return $m;
};

function sameVariableInDifferentScope() {
	$n = array_map(function () {
		return $n + 1;
	}, []);

	return $n;
}

function moreVariableOneWithoutAssignment() {
	$o++;
	$o = 10;

	return $o;
}

function afterIfStatement(float $seconds): string
{
	if ($seconds < 1) {
		return round($seconds * 1000, 2) . 'ms';
	}

	$r = round($seconds, 2) . 's';
	return $r;
}

function moreAssignments($object) {
	$object->title = $s = $object->url ?: $object->somethingElse;
	return $s;
}

$z = null;
return $z;

$closure = function () use ($value): int {
	$value = 1;
	return $value;
};

function globalInNestedFunction(): int {
	$callback = function (): void {
		global $value;
	};
	$value = 1;
	return $value;
}
