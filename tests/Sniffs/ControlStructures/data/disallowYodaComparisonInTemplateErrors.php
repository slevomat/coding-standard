<input
	<?= $disabled ? 'disabled' : '' ?>
	<?= $policy === Policy::PUBLIC ? 'checked' : '' ?>
	<?= null === $value ?>
>
<?php if (null === $a): ?>
	<?= $b ?> <?= false === $c ? 'c' : '' ?>
<?php endif ?>
<?php null === $d ?>
