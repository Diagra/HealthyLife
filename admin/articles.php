<?php
require_once '../config/db.php';
require_once '../includes/functions.php';

if (!isLoggedIn() || !isAdmin()) {
    redirect('../login.php');
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = clean($_POST['title']);
    $content = $_POST['content'];
    $image = $_POST['image'] ?? null;   // You can improve this with file upload later

    $stmt = $pdo->prepare("INSERT INTO articles (title, content, image, created_by) VALUES (?, ?, ?, ?)");
    $stmt->execute([$title, $content, $image, $_SESSION['user_id']]);
    
    $success = "Article added successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Articles - Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">

<div class="flex h-screen">
    <!-- Sidebar (same as admin/index.php) -->
    <div class="w-64 bg-white border-r p-6">
        <!-- Copy the sidebar from admin/index.php -->
        <div class="flex items-center gap-x-3 mb-10">
            <div class="w-10 h-10 bg-teal-500 rounded-2xl flex items-center justify-center text-white text-2xl">❤️</div>
            <h1 class="heading-font text-2xl font-semibold">VitalTrack</h1>
        </div>
        <a href="index.php" class="flex items-center gap-x-3 px-4 py-3 hover:bg-slate-100 rounded-2xl">← Back to Admin</a>
    </div>

    <div class="flex-1 p-10">
        <h2 class="text-3xl font-semibold mb-8">Manage Articles</h2>

        <?php if (isset($success)): ?>
            <div class="bg-green-100 text-green-700 p-4 rounded-2xl mb-6"><?= $success ?></div>
        <?php endif; ?>

        <!-- Add New Article Form -->
        <div class="bg-white rounded-3xl p-8 mb-10">
            <h3 class="text-xl font-semibold mb-6">Add New Article</h3>
            <form method="POST">
                <input type="text" name="title" placeholder="Article Title" required 
                       class="w-full px-5 py-4 rounded-2xl border mb-4">
                <textarea name="content" rows="8" placeholder="Write your article content here..." required
                          class="w-full px-5 py-4 rounded-2xl border mb-6"></textarea>
                <input type="text" name="image" placeholder="Image URL (optional)" 
                       class="w-full px-5 py-4 rounded-2xl border mb-6">
                <button type="submit" class="bg-teal-500 hover:bg-teal-600 text-white px-8 py-4 rounded-3xl">
                    Publish Article
                </button>
            </form>
        </div>

        <!-- List of Articles -->
        <h3 class="text-xl font-semibold mb-4">Published Articles</h3>
        <?php
        $stmt = $pdo->query("SELECT a.*, u.full_name FROM articles a 
                             JOIN users u ON a.created_by = u.id 
                             ORDER BY a.created_at DESC");
        $articles = $stmt->fetchAll();
        ?>
        <div class="space-y-4">
            <?php foreach ($articles as $article): ?>
                <div class="bg-white p-6 rounded-3xl flex justify-between items-center">
                    <div>
                        <h4 class="font-semibold"><?= htmlspecialchars($article['title']) ?></h4>
                        <p class="text-sm text-slate-500">By <?= htmlspecialchars($article['full_name']) ?> • <?= date('M j, Y', strtotime($article['created_at'])) ?></p>
                    </div>
                    <button onclick="if(confirm('Delete this article?')) location.href='delete_article.php?id=<?= $article['id'] ?>'" 
                            class="text-red-500 hover:text-red-600">
                        Delete
                    </button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
</body>
</html>