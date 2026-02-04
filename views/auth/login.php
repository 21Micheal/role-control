<?php require __DIR__ . '/../partials/flash.php'; ?>

<form method="POST">
    <?= csrf_field() ?>
    <input type="email" name="email">

    <?php if (!empty($errors['email'])): ?>
        <small><?= htmlspecialchars($errors['email'][0]) ?></small>
    <?php endif; ?>

    <input type="password" name="password">

    <?php if (!empty($errors['password'])): ?>
        <small><?= htmlspecialchars($errors['password'][0]) ?></small>
    <?php endif; ?>

    <button type="submit">Login</button>
</form>
