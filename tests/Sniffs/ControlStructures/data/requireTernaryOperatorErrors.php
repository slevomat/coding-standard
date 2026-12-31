<?php

function () {
	if(true) {
		return true;
	} else {
		return false;
	}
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

if (doSomething()) {
	$a = 'a';
} else {
	$a = 'aa';
}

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
		if (true) {
			$this->${'a'}[0]->$$b[1][2]::$c[3][4][5]->{" $d"} = true;
		} else {
			$this->${'a'}[0]->$$b[1][2]::$c[3][4][5]->{" $d"} = false;
		}
	}

}

if (! (
		$newValue instanceof GhostObjectInterface
		&& ! $newValue->isProxyInitialized()
	)
	&& $association->getInversedBy()
	&& $association instanceof OneToOneAssociationMetadata
) {
	$a = 'a';
} else {
	$a = 'aa';
}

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
	if ($a = doAnything()) {
		return $a;
	} else {
		return null;
	}
};

function () {
	if(! $a = doAnything()) {
		return 'a';
	} else {
		return $a;
	}
};

if ($a !== null && $b = $a->doAnything()) {
	$c = $b;
} else {
	$c = null;
}

if ($a ??= doAnything()) {
	$c = $a;
} else {
	$c = null;
}

if ($a ? $b : doAnything()) {
	$c = 'c';
} else {
	$c = 'cc';
}

function () {
	if (yield doAnything()) {
		return 'a';
	} else {
		return 'aa';
	}
};

if (include 'anything.php') {
	$a = 'a';
} else {
	$a = 'aa';
}

if (($a = doAnything()) !== null) {
	$c = $a;
} else {
	$c = null;
}

if (array_filter([$a = 1], function ($b) { return $c = $b; })) {
	$a = 'a';
} else {
	$a = 'aa';
}
