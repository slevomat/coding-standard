<?php
// Comment after open tag

namespace Foo;

function foo()
{
	?>
	<?php
	// Comment after code
	echo 'a';
	// Comment after condition
	if (true) {
		?>
		<div><?php
		# Comment after HTML
		doSomething(); ?></div>
		<?=
		// Comment after echo
		$a
		?>
	<?php } else {
	// Comment after else
		?>
		<?php
		/* Another comment */
		doSomething();
	}
	// Comment after end
}
