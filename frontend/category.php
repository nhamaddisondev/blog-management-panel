<?php
session_start();
require "../includes/connection.php";

$slug = isset($_GET['slug']) ? $_GET['slug'] : '';

$catStmt = $conn->prepare("SELECT * FROM categories WHERE slug = ? LIMIT 1");
$catStmt->bind_param("s", $slug);
$catStmt->execute();
$category = $catStmt->get_result()->fetch_assoc();
if (!$category) {
    echo "Category not found.";
    exit();
}

$stmt = $conn->prepare("SELECT * FROM posts WHERE category_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $category['id']);
$stmt->execute();
$posts = $stmt->get_result();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Category: <?= htmlspecialchars($category['name']) ?> - NhaCMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 text-white">

<?php include "../partials/header.php"; ?>

<main class="py-10">
    <div class="max-w-5xl mx-auto px-4">
        <!-- Category title -->
        <div class="mb-8">
            <p class="text-sm uppercase tracking-wide text-blue-300/80">
                Category
            </p>
            <h1 class="mt-1 text-3xl md:text-4xl font-bold">
                <?= htmlspecialchars($category['name']) ?>
            </h1>
            <?php if (!empty($category['description'] ?? '')): ?>
                <p class="mt-2 text-sm text-slate-300">
                    <?= htmlspecialchars($category['description']) ?>
                </p>
            <?php endif; ?>
        </div>

        <!-- Posts list -->
        <?php if ($posts->num_rows > 0): ?>
            <div class="space-y-6">
                <?php while ($p = $posts->fetch_assoc()): ?>
                    <article
                        class="bg-white/5 border border-white/10 rounded-xl p-5 hover:bg-white/10 transition">
                        <header class="mb-2 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                            <div>
                                <h2 class="text-xl font-semibold">
                                    <a href="post.php?slug=<?= urlencode($p['slug']) ?>"
                                       class="hover:text-blue-400">
                                        <?= htmlspecialchars($p['title']) ?>
                                    </a>
                                </h2>
                            </div>
                            <time class="text-xs text-slate-300">
                                <?= htmlspecialchars($p['created_at']) ?>
                            </time>
                        </header>

                        <p class="text-sm text-slate-200">
                            <?= nl2br(htmlspecialchars(substr($p['content'], 0, 200))) ?>...
                        </p>

                        <div class="mt-3">
                            <a href="post.php?slug=<?= urlencode($p['slug']) ?>"
                               class="inline-flex items-center text-sm font-medium text-blue-400 hover:text-blue-300">
                                Read more
                                <svg class="w-4 h-4 ml-1" xmlns="http://www.w3.org/2000/svg" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="rounded-xl bg-white/5 border border-white/10 p-6 text-center text-slate-200">
                No posts found in this category.
            </div>
        <?php endif; ?>
    </div>
</main>

<?php include "../partials/footer.php"; ?>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</body>
</html>
