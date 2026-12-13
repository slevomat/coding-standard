<input
	<?= $disabled ? 'disabled' : '' ?>
	<?= $policy === Policy::PUBLIC ? 'checked' : '' ?>
	<?= $value === null ?>
>
<?php if ($a === null): ?>
	<?= $b ?> <?= $c === false ? 'c' : '' ?>
<?php endif ?>
<?php $d === null ?>
