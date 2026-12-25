<?php

function ($bool) {
	$b = $bool ? true : false;
};

function ($bool) {
	$c = ($bool ? false : true);
};

function ($bool) {
	$d = $bool ? true : true;
};

function ($bool) {
	$e = $bool ? false : false;
};

function ($bool) {
	$f = $bool ?: true;
};

function ($bool) {
	$g = $bool ?: false;
};
