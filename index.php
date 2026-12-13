<?php
session_start();
require 'autoload.php';

use App\Models\Admin;
use App\Models\RegularUser;
use App\Services\AuthService;

// --- Hardcoded users for Version 1 (no database yet) ---
$users = [
    'alice@example.com' => new Admin("Alice", "alice@example.com", "admin123"),
    'bob@example.com'   => new RegularUser("Bob", "bob@example.com", "user123"),
];

$authService = new AuthService();
$error       = '';
$success     = '';

// Handle logout
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    if (isset($_SESSION['user_email'])) {
        $email = $_SESSION['user_email'];
        if (isset($users[$email])) {
            $users[$email]->logout();
        }
    }
    session_destroy();
    header('Location: index.php');
    exit;
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $error = 'Please fill in both fields.';
    } elseif (!isset($users[$email])) {
        $error = 'No account found with that email.';
    } else {
        $ok = $authService->authenticate($users[$email], $email, $password);
        if ($ok) {
            $success = 'Login successful! Redirecting...';
        } else {
            $error = 'Wrong password. Please try again.';
        }
    }
}

$loggedIn = isset($_SESSION['user_role']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Management – Version 1 (Sessions)</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; display: flex;
               justify-content: center; align-items: center; min-height: 100vh; }
        .card { background: #fff; border-radius: 10px; padding: 40px;
                box-shadow: 0 4px 20px rgba(0,0,0,.1); width: 100%; max-width: 420px; }
        h1 { font-size: 1.5rem; margin-bottom: 6px; color: #333; }
        p.sub { color: #888; font-size: .9rem; margin-bottom: 24px; }
        label { display: block; font-size: .85rem; color: #555; margin-bottom: 4px; }
        input { width: 100%; padding: 10px 12px; border: 1px solid #ddd;
                border-radius: 6px; font-size: .95rem; margin-bottom: 16px; }
        button { width: 100%; padding: 12px; background: #4f46e5; color: #fff;
                 border: none; border-radius: 6px; font-size: 1rem; cursor: pointer; }
        button:hover { background: #4338ca; }
        .alert { padding: 12px; border-radius: 6px; margin-bottom: 16px; font-size: .9rem; }
        .error   { background: #fee2e2; color: #b91c1c; }
        .success { background: #d1fae5; color: #065f46; }
        .profile { text-align: center; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px;
                 font-size: .8rem; font-weight: bold; margin: 10px 0 20px; }
        .Admin        { background: #fef3c7; color: #92400e; }
        .Regular.User { background: #dbeafe; color: #1e40af; }
        a.btn-logout  { display: block; padding: 11px; background: #ef4444; color: #fff;
                        border-radius: 6px; text-align: center; text-decoration: none;
                        font-size: .95rem; margin-top: 16px; }
        a.btn-logout:hover { background: #dc2626; }
        .hint { font-size: .78rem; color: #aaa; margin-top: 18px; text-align: center; }
    </style>
</head>
<body>
<div class="card">
<?php if ($loggedIn): ?>
    <div class="profile">
        <h1>Welcome, <?= htmlspecialchars($_SESSION['user_name']) ?>!</h1>
        <span class="badge <?= htmlspecialchars($_SESSION['user_role']) ?>">
            <?= htmlspecialchars($_SESSION['user_role']) ?>
        </span>
        <p>Email: <strong><?= htmlspecialchars($_SESSION['user_email']) ?></strong></p>
        <?php if ($_SESSION['user_role'] === 'Admin'): ?>
            <p style="margin-top:10px;color:#6b7280;font-size:.88rem;">
                You have admin access. You can manage all users.
            </p>
        <?php else: ?>
            <p style="margin-top:10px;color:#6b7280;font-size:.88rem;">
                You are logged in as a regular user.
            </p>
        <?php endif; ?>
        <a class="btn-logout" href="index.php?action=logout">Log Out</a>
    </div>
<?php else: ?>
    <h1>Sign In</h1>
    <p class="sub">Version 1 &mdash; PHP Sessions</p>

    <?php if ($error):   echo "<div class='alert error'>$error</div>";   endif; ?>
    <?php if ($success): echo "<div class='alert success'>$success</div>"; endif; ?>

    <form method="POST">
        <label>Email</label>
        <input type="email" name="email" placeholder="you@example.com"
               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
        <label>Password</label>
        <input type="password" name="password" placeholder="••••••••" required>
        <button type="submit">Login</button>
    </form>

    <p class="hint">
        Test accounts:<br>
        Admin — alice@example.com / admin123<br>
        User &nbsp;— bob@example.com / user123
    </p>
<?php endif; ?>
</div>
</body>
</html>
