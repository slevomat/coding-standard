<?php echo $condition === 'some long value'
	? 'some long value'
	: 'some other long value'; ?>
<p>
	<?php echo $condition ? 'short' : 'value'; ?>
	<?= $condition === 'some long value'
	? 'some long value'
	: 'some other long value'; ?>
</p>
