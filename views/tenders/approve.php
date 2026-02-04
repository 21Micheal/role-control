<form method="POST" action="/tenders/approve?id=<?= $tender['id'] ?>">
    <?= csrf_field() ?>
    <button>Approve</button>
</form>
