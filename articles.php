<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Articles - VitalTrack</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;600&display=swap');
        body { font-family: 'Inter', system_ui, sans-serif; }
        .heading-font { font-family: 'Space Grotesk', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-teal-50 min-h-screen">

    <!-- Simple Navbar -->
    <nav class="bg-white border-b shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">
            <div class="flex items-center gap-x-3">
                <div class="w-10 h-10 bg-teal-500 rounded-2xl flex items-center justify-center text-white text-2xl">❤️</div>
                <h1 class="heading-font text-3xl font-semibold text-slate-900">VitalTrack</h1>
            </div>
            <div class="flex items-center gap-x-6 text-sm">
                <a href="dashboard.php" class="hover:text-teal-600">Dashboard</a>
                <a href="articles.php" class="text-teal-600 font-medium">Articles</a>
                <a href="logout.php" class="text-red-500 hover:text-red-600">Logout</a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-6 py-10">
        <h2 class="text-4xl font-semibold heading-font tracking-tight mb-8">Health Articles & Tips</h2>

        <?php
        $stmt = $pdo->query("SELECT a.*, u.full_name FROM articles a 
                             JOIN users u ON a.created_by = u.id 
                             ORDER BY a.created_at DESC");
        $articles = $stmt->fetchAll();

        if (empty($articles)): 
        ?>
            <div class="text-center py-20 text-slate-400">
                <p>No articles yet. Admin will add some soon!</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($articles as $article): ?>
                    <div class="bg-white rounded-3xl overflow-hidden shadow-sm hover:shadow-md transition">
                        <?php if ($article['image']): ?>
                            <img src="<?= htmlspecialchars($article['image']) ?>" 
                                 class="w-full h-48 object-cover" alt="<?= htmlspecialchars($article['title']) ?>">
                        <?php else: ?>
                            <div class="w-full h-48 bg-gradient-to-br from-teal-100 to-blue-100 flex items-center justify-center">
                                <span class="text-6xl">❤️</span>
                            </div>
                        <?php endif; ?>
                        
                        <div class="p-6">
                            <h3 class="font-semibold text-xl leading-tight mb-3"><?= htmlspecialchars($article['title']) ?></h3>
                            <p class="text-slate-600 line-clamp-3 mb-4">
                                <?= htmlspecialchars(substr(strip_tags($article['content']), 0, 180)) ?>...
                            </p>
                            <div class="flex justify-between items-center text-sm text-slate-500">
                                <span>By <?= htmlspecialchars($article['full_name']) ?></span>
                                <span><?= date('M j, Y', strtotime($article['created_at'])) ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>