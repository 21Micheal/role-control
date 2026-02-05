<h1>Admin Dashboard</h1>

<ul>
    <li><a href="/tenders">View Tenders</a></li>

    <?php if (Gate::allows('create', ['_model' => 'Tender'])): ?>
        <li><a href="/tenders/create">Create Tender</a></li>
    <?php endif; ?>
</ul>

<form method="POST" action="/logout">
    <?= csrf_field() ?>
    <button>Logout</button>
</form>
