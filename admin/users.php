<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

// Handle Delete User
if (isset($_GET['delete'])) {
    $user_id = (int)$_GET['delete'];
    
    // Prevent admin from deleting themselves
    if ($user_id == $_SESSION['user_id']) {
        $error = "You cannot delete your own account!";
    } else {
        try {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $success = "User deleted successfully.";
        } catch (Exception $e) {
            $error = "Failed to delete user.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;600&display=swap');
        body { font-family: 'Inter', system_ui, sans-serif; }
        .heading-font { font-family: 'Space Grotesk', sans-serif; }
    </style>
</head>
<body class="bg-slate-100 min-h-screen">

<div class="flex h-screen">
    <!-- Sidebar -->
    <div class="w-64 bg-white border-r p-6">
        <div class="flex items-center gap-x-3 mb-10">
            <div class="w-10 h-10 bg-teal-500 rounded-2xl flex items-center justify-center text-white text-2xl">❤️</div>
            <h1 class="heading-font text-2xl font-semibold">VitalTrack</h1>
        </div>
        <div class="space-y-2">
            <a href="index.php" class="flex items-center gap-x-3 px-4 py-3 hover:bg-slate-100 rounded-2xl">
                <i class="fa-solid fa-house"></i> Dashboard
            </a>
            <a href="users.php" class="flex items-center gap-x-3 px-4 py-3 bg-teal-50 text-teal-700 rounded-2xl font-medium">
                <i class="fa-solid fa-users"></i> Manage Users
            </a>
            <a href="articles.php" class="flex items-center gap-x-3 px-4 py-3 hover:bg-slate-100 rounded-2xl">
                <i class="fa-solid fa-newspaper"></i> Manage Articles
            </a>
            <a href="../dashboard.php" class="flex items-center gap-x-3 px-4 py-3 hover:bg-slate-100 rounded-2xl">
                <i class="fa-solid fa-arrow-left"></i> Back to Main Site
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-10 overflow-auto">
        <h2 class="text-4xl font-semibold heading-font mb-8">Manage Users</h2>

        <?php if (isset($success)): ?>
            <div class="bg-green-100 text-green-700 p-4 rounded-2xl mb-6"><?= $success ?></div>
        <?php endif; ?>
        <?php if (isset($error)): ?>
            <div class="bg-red-100 text-red-700 p-4 rounded-2xl mb-6"><?= $error ?></div>
        <?php endif; ?>

        <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
            <table class="w-full">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-left">ID</th>
                        <th class="px-6 py-4 text-left">Full Name</th>
                        <th class="px-6 py-4 text-left">Email</th>
                        <th class="px-6 py-4 text-left">Role</th>
                        <th class="px-6 py-4 text-left">Joined</th>
                        <th class="px-6 py-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $pdo->query("SELECT id, full_name, email, role, created_at FROM users ORDER BY created_at DESC");
                    while ($user = $stmt->fetch()):
                    ?>
                    <tr class="border-t hover:bg-slate-50">
                        <td class="px-6 py-4"><?= $user['id'] ?></td>
                        <td class="px-6 py-4 font-medium"><?= htmlspecialchars($user['full_name']) ?></td>
                        <td class="px-6 py-4"><?= htmlspecialchars($user['email']) ?></td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 text-xs rounded-full <?= $user['role'] === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' ?>">
                                <?= strtoupper($user['role']) ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-slate-500"><?= date('M j, Y', strtotime($user['created_at'])) ?></td>
                        <td class="px-6 py-4 text-center">
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <a href="?delete=<?= $user['id'] ?>" 
                                   onclick="return confirm('Delete this user permanently?')" 
                                   class="text-red-500 hover:text-red-600">
                                    <i class="fa-solid fa-trash"></i>
                                </a>
                            <?php else: ?>
                                <span class="text-slate-400">Self</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>