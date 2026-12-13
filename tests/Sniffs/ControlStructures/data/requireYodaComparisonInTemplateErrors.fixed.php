<input
	<?= $disabled ? 'disabled' : '' ?>
	<?= Policy::PUBLIC === $policy ? 'checked' : '' ?>
	<?= null === $value ?>
>
<?php if (null === $a): ?>
	<?= $b ?> <?= false === $c ? 'c' : '' ?>
<?php endif ?>
<?php null === $d ?>
