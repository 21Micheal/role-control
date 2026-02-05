<?php if (Gate::allows('approve', $tender)): ?>
    <form method="POST" action="/tenders/<?= $tender['id'] ?>/approve">
        <?= csrf_field() ?>
        <button>Approve</button>
    </form>
<?php endif; ?>
