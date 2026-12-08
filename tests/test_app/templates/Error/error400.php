<?php
/**
 * @var \Cake\View\View $this
 * @var string $message
 * @var array<string, array<string, string>>|null $errors
 */
?>
<h2><?= h($message) ?></h2>
<?php if (!empty($errors)) : ?>
<ul>
<?php foreach ($errors as $field => $fieldErrors) : ?>
    <?php foreach ($fieldErrors as $rule => $error) : ?>
    <li><?= h($field) ?>: <?= h($error) ?></li>
    <?php endforeach; ?>
<?php endforeach; ?>
</ul>
<?php endif; ?>
