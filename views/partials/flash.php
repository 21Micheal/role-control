<?php if (Session::hasFlash('success')): ?>
    <p style="color:green;">
        <?= htmlspecialchars(Session::getFlash('success')) ?>
    </p>
<?php endif; ?>

<?php if (Session::hasFlash('error')): ?>
    <p style="color:red;">
        <?= htmlspecialchars(Session::getFlash('error')) ?>
    </p>
<?php endif; ?>
