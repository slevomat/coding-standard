<?php

function emptyIf($x)
{
	foo();
	if (!$x) {
		return;
	}

}

function emptyIfInLoop($items)
{
	foreach ($items as $item) {
		if (!$item) {
			continue;
		}

	}
}

function emptyIfWithEarlyExitInElse($x)
{
	if (!$x) {
		return false;
	}


	return true;
}

function emptyElse($x)
{
	if ($x) {
		return false;
	}


	return true;
}

function onlyEmpty($x)
{
	if ($x) {
		return 1;
	}

	if ($x > 2) {
		return 2;
	}

}
