<?php

function emptyIf($x)
{
	foo();
	if ($x) {}
}

function emptyIfInLoop($items)
{
	foreach ($items as $item) {
		if ($item) {}
	}
}

function emptyIfWithEarlyExitInElse($x)
{
	if ($x) {} else {
		return false;
	}

	return true;
}

function emptyElse($x)
{
	if ($x) {
		return false;
	} else {}

	return true;
}

function onlyEmpty($x)
{
	if ($x) {
		return 1;
	} elseif ($x > 2) {
		return 2;
	} else {}
}
