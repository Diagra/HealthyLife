<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - VitalTrack</title>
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
        <div class="w-64 bg-white border-r shadow-sm p-6">
            <div class="flex items-center gap-x-3 mb-10">
                <div class="w-10 h-10 bg-teal-500 rounded-2xl flex items-center justify-center text-white text-2xl">❤️</div>
                <h1 class="heading-font text-2xl font-semibold">VitalTrack</h1>
            </div>
            
            <div class="space-y-2">
                <a href="index.php" class="flex items-center gap-x-3 px-4 py-3 bg-teal-50 text-teal-700 rounded-2xl font-medium">
                    <i class="fa-solid fa-house"></i> Dashboard
                </a>
                <a href="users.php" class="flex items-center gap-x-3 px-4 py-3 hover:bg-slate-100 rounded-2xl">
                    <i class="fa-solid fa-users"></i> Manage Users
                </a>
                <a href="articles.php" class="flex items-center gap-x-3 px-4 py-3 hover:bg-slate-100 rounded-2xl">
                    <i class="fa-solid fa-newspaper"></i> Manage Articles
                </a>
                <a href="../dashboard.php" class="flex items-center gap-x-3 px-4 py-3 hover:bg-slate-100 rounded-2xl">
                    <i class="fa-solid fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-10 overflow-auto">
            <h2 class="text-4xl font-semibold heading-font mb-8">Admin Dashboard</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-3xl p-8">
                    <h3 class="text-lg text-slate-500">Total Users</h3>
                    <?php 
                    $totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn(); 
                    ?>
                    <p class="text-5xl font-semibold mt-4"><?= $totalUsers ?></p>
                </div>
                <div class="bg-white rounded-3xl p-8">
                    <h3 class="text-lg text-slate-500">Total Articles</h3>
                    <?php 
                    $totalArticles = $pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn(); 
                    ?>
                    <p class="text-5xl font-semibold mt-4"><?= $totalArticles ?></p>
                </div>
                <div class="bg-white rounded-3xl p-8">
                    <h3 class="text-lg text-slate-500">Health Entries</h3>
                    <?php 
                    $totalEntries = $pdo->query("SELECT COUNT(*) FROM health_entries")->fetchColumn(); 
                    ?>
                    <p class="text-5xl font-semibold mt-4"><?= $totalEntries ?></p>
                </div>
            </div>

            <div class="mt-10">
                <a href="articles.php" 
                   class="inline-flex items-center gap-x-3 bg-teal-500 hover:bg-teal-600 text-white px-8 py-4 rounded-3xl font-semibold">
                    <i class="fa-solid fa-plus"></i> Add New Article
                </a>
            </div>
        </div>
    </div>
</body>
</html>