<?php

namespace Foo {
	const BAR = 1;
}

namespace {
	echo \Foo\BAR;
}
