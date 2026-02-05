<?php
$errors = $errors ?? [];
$old = $old ?? [];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Create Account</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&display=swap');
        :root {
            --bg-1: #f5efe6;
            --bg-2: #d9e5f6;
            --ink: #1f2937;
            --muted: #6b7280;
            --accent: #1a936f;
            --accent-dark: #147255;
            --surface: #ffffff;
            --shadow: 0 24px 60px rgba(15, 23, 42, 0.18);
            --radius: 18px;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: "Space Grotesk", "Segoe UI", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(1100px 600px at 10% 10%, rgba(26, 147, 111, 0.14), transparent 60%),
                radial-gradient(900px 650px at 90% 20%, rgba(228, 87, 46, 0.1), transparent 55%),
                linear-gradient(135deg, var(--bg-1), var(--bg-2));
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px;
        }
        .auth-shell {
            width: min(980px, 100%);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 28px;
        }
        .card {
            background: var(--surface);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 36px 38px;
            position: relative;
            overflow: hidden;
        }
        .card::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, rgba(26, 147, 111, 0.1), transparent 60%);
            pointer-events: none;
        }
        .brand {
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            font-size: 0.75rem;
            color: var(--muted);
        }
        h1 {
            font-size: 2.2rem;
            margin: 10px 0 8px;
        }
        p {
            margin: 0 0 20px;
            color: var(--muted);
        }
        form {
            display: grid;
            gap: 14px;
            position: relative;
            z-index: 1;
        }
        label {
            display: grid;
            gap: 6px;
            font-weight: 600;
            font-size: 0.92rem;
        }
        input {
            padding: 12px 14px;
            border-radius: 12px;
            border: 1px solid rgba(31, 41, 55, 0.15);
            font-size: 1rem;
            font-family: inherit;
        }
        input:focus {
            outline: 2px solid rgba(26, 147, 111, 0.35);
            border-color: rgba(26, 147, 111, 0.6);
        }
        .error {
            font-size: 0.85rem;
            color: var(--accent-dark);
        }
        .primary {
            background: var(--accent);
            color: white;
            border: none;
            padding: 12px 16px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
        }
        .primary:hover {
            background: var(--accent-dark);
        }
        .divider {
            margin: 18px 0 12px;
            text-transform: uppercase;
            font-size: 0.7rem;
            color: var(--muted);
            letter-spacing: 0.3em;
        }
        .ghost {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 11px 16px;
            border-radius: 12px;
            border: 1px dashed rgba(31, 41, 55, 0.3);
            color: var(--ink);
            text-decoration: none;
            font-weight: 600;
        }
        .panel {
            background: rgba(255, 255, 255, 0.72);
            border-radius: var(--radius);
            padding: 34px;
            backdrop-filter: blur(14px);
            display: grid;
            gap: 16px;
            align-content: center;
        }
        .panel h2 {
            margin: 0;
            font-size: 1.6rem;
        }
        .panel ul {
            margin: 0;
            padding: 0;
            list-style: none;
            display: grid;
            gap: 10px;
            color: var(--muted);
        }
        .panel li {
            padding-left: 22px;
            position: relative;
        }
        .panel li::before {
            content: "•";
            position: absolute;
            left: 0;
            color: var(--accent);
        }
        @media (max-width: 860px) {
            .auth-shell {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <main class="auth-shell">
        <section class="card">
            <div class="brand">E-Procurement</div>
            <h1>Create your account</h1>
            <p>Join as a vendor and start tracking your tenders in one place.</p>

            <?php require __DIR__ . '/../partials/flash.php'; ?>

            <form method="POST">
                <?= csrf_field() ?>
                <?php if (!empty($errors['_token'])): ?>
                    <span class="error"><?= htmlspecialchars($errors['_token'][0]) ?></span>
                <?php endif; ?>
                <label>
                    Email address
                    <input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>" autocomplete="email" required>
                    <?php if (!empty($errors['email'])): ?>
                        <span class="error"><?= htmlspecialchars($errors['email'][0]) ?></span>
                    <?php endif; ?>
                </label>

                <label>
                    Password
                    <input type="password" name="password" autocomplete="new-password" required>
                    <?php if (!empty($errors['password'])): ?>
                        <span class="error"><?= htmlspecialchars($errors['password'][0]) ?></span>
                    <?php endif; ?>
                </label>

                <label>
                    Confirm password
                    <input type="password" name="password_confirm" autocomplete="new-password" required>
                    <?php if (!empty($errors['password_confirm'])): ?>
                        <span class="error"><?= htmlspecialchars($errors['password_confirm'][0]) ?></span>
                    <?php endif; ?>
                </label>

                <button class="primary" type="submit">Create account</button>
            </form>

            <div class="divider">Or</div>
            <a class="ghost" href="/login">I already have an account</a>
        </section>

        <aside class="panel">
            <h2>Start with clarity</h2>
            <p>Set up your vendor profile and keep bids aligned with each stage.</p>
            <ul>
                <li>Submit tenders with structured checklists.</li>
                <li>Track approvals without email chains.</li>
                <li>Stay notified on every decision.</li>
            </ul>
        </aside>
    </main>
</body>
</html>
