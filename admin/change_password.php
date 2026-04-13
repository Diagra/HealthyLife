<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'];
    $new_password     = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    // Verify current password
    $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($current_password, $user['password'])) {
        $error = "Current password is incorrect.";
    } elseif ($new_password !== $confirm_password) {
        $error = "New passwords do not match.";
    } elseif (strlen($new_password) < 6) {
        $error = "New password must be at least 6 characters.";
    } else {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->execute([$hashed, $_SESSION['user_id']]);
        
        $success = "Password changed successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">

<div class="max-w-lg mx-auto mt-20 bg-white rounded-3xl p-10 shadow">
    <h2 class="text-3xl font-semibold heading-font mb-8 text-center">Change Admin Password</h2>

    <?php if ($success): ?>
        <div class="bg-green-100 text-green-700 p-4 rounded-2xl mb-6"><?= $success ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="bg-red-100 text-red-700 p-4 rounded-2xl mb-6"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">
        <div class="mb-6">
            <label class="block text-sm font-medium mb-2">Current Password</label>
            <input type="password" name="current_password" required 
                   class="w-full px-5 py-4 rounded-2xl border border-slate-200">
        </div>
        <div class="mb-6">
            <label class="block text-sm font-medium mb-2">New Password</label>
            <input type="password" name="new_password" required minlength="6"
                   class="w-full px-5 py-4 rounded-2xl border border-slate-200">
        </div>
        <div class="mb-8">
            <label class="block text-sm font-medium mb-2">Confirm New Password</label>
            <input type="password" name="confirm_password" required minlength="6"
                   class="w-full px-5 py-4 rounded-2xl border border-slate-200">
        </div>

        <button type="submit" 
                class="w-full bg-teal-500 hover:bg-teal-600 text-white py-4 rounded-3xl font-semibold">
            Update Password
        </button>
    </form>

    <div class="text-center mt-6">
        <a href="index.php" class="text-teal-600 hover:underline">← Back to Admin Dashboard</a>
    </div>
</div>
</body>
</html>