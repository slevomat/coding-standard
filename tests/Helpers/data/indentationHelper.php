<?php

$a = $x . 'y';

$b = ['k' => 'v'] . 'y';

$c = ($x) . 'y';

$d = function () {
} . 'y';

$e = new class () {
} . 'y';

$f = $obj->{$prop} . 'y';
