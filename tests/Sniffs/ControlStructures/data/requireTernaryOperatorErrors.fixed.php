<?php

function () {
	return true ? true : false;
};

function () {
	if (true) {
		// Comment
		return true;
	} else {
		return false;
	}
};

function () {
	if (true) {
		return true;
	} else {
		// Comment
		return false;
	}
};

$a = doSomething() ? 'a' : 'aa';

if (doAnything()) {
	// Comment
	$a = 'a';
} else {
	$a = 'aa';
}

if (doNothing()) {
	$a = 'a';
} else {
	// Comment
	$a = 'aa';
}

class Whatever
{

	public function __construct()
	{
		$this->${'a'}[0]->$$b[1][2]::$c[3][4][5]->{" $d"} = true ? true : false;
	}

}

$a = ! (
		$newValue instanceof GhostObjectInterface
		&& ! $newValue->isProxyInitialized()
	)
	&& $association->getInversedBy()
	&& $association instanceof OneToOneAssociationMetadata
 ? 'a' : 'aa';

if (doAnything() and doNothing()) {
	$a = 'a';
} else {
	$a = 'aa';
}

function () {
	if (doAnything() and doNothing()) {
		return 'a';
	} else {
		return 'aa';
	}
};

function () {
	return ($a = doAnything()) ? $a : null;
};

function () {
	return (! $a = doAnything()) ? 'a' : $a;
};

$c = ($a !== null && $b = $a->doAnything()) ? $b : null;

$c = ($a ??= doAnything()) ? $a : null;

$c = ($a ? $b : doAnything()) ? 'c' : 'cc';

function () {
	return (yield doAnything()) ? 'a' : 'aa';
};

$a = (include 'anything.php') ? 'a' : 'aa';

$c = ($a = doAnything()) !== null ? $a : null;

$a = array_filter([$a = 1], function ($b) { return $c = $b; }) ? 'a' : 'aa';
