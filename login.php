<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    redirect($_SESSION['role'] === 'admin' ? 'admin/index.php' : 'dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = clean($_POST['email']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT id, full_name, password, role FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id']   = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role']      = $user['role'];

        redirect($user['role'] === 'admin' ? 'admin/index.php' : 'dashboard.php');
    } else {
        $error = "Invalid email or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - VitalTrack</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;600&display=swap');
        body { font-family: 'Inter', system_ui, sans-serif; }
        .heading-font { font-family: 'Space Grotesk', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-teal-50 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        <div class="bg-white rounded-3xl shadow-xl p-10">
            <div class="flex justify-center mb-6">
                <div class="w-16 h-16 bg-teal-500 rounded-2xl flex items-center justify-center text-white text-4xl shadow-inner">
                    ❤️
                </div>
            </div>
            <h1 class="heading-font text-4xl font-semibold text-center text-slate-900 mb-2">VitalTrack</h1>
            <p class="text-center text-slate-500 mb-8">Track your health journey</p>

            <?php if ($error): ?>
                <div class="bg-red-50 text-red-600 p-4 rounded-2xl text-sm mb-6">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Email Address</label>
                    <input type="email" name="email" required 
                           class="w-full px-5 py-4 rounded-2xl border border-slate-200 focus:outline-none focus:border-teal-500 transition">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-600 mb-2">Password</label>
                    <input type="password" name="password" required 
                           class="w-full px-5 py-4 rounded-2xl border border-slate-200 focus:outline-none focus:border-teal-500 transition">
                </div>

                <button type="submit" 
                        class="w-full bg-teal-500 hover:bg-teal-600 text-white font-semibold py-4 rounded-3xl text-lg transition">
                    Sign In
                </button>
            </form>

            <div class="text-center mt-8">
                <p class="text-slate-600">
                    Don't have an account? 
                    <a href="register.php" class="text-teal-600 hover:text-teal-700 font-medium">Register here</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>