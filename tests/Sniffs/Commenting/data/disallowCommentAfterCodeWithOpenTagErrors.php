<?php // Comment after open tag

namespace Foo;

function foo()
{
	?>
	<?php echo 'a'; // Comment after code
	if (true) { // Comment after condition
		?>
		<div><?php # Comment after HTML
		doSomething(); ?></div>
		<?= $a // Comment after echo
		?>
	<?php } else { // Comment after else
		?>
		<?php doSomething(); /* Another comment */
	} // Comment after end
}
