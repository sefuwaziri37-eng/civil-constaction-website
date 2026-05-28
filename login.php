<?php
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Email and password are required.';
    } elseif (login_admin($email, $password)) {
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid email or password.';
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="auth-card">
    <div class="auth-intro">
        <h1>Admin Login</h1>
        <p>Manage student records, attendance, grades, reports, and notifications from one secure dashboard.</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error); ?></div>
    <?php endif; ?>

    <form method="post" class="form-card" novalidate>
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" value="<?= e($_POST['email'] ?? ''); ?>" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit" class="btn btn-primary">Login</button>
        <p class="hint">Demo login: admin@example.com / Admin@12345</p>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
