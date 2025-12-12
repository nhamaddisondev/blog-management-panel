<?php
// filepath: c:\xampp\htdocs\Blog-CMS\frontend\index.php
session_start();
require "../includes/connection.php";

// Pagination
$perPage = 6;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$start = ($page - 1) * $perPage;

// total posts
$countRes = $conn->query("SELECT COUNT(*) AS c FROM posts");
$total = $countRes->fetch_assoc()['c'] ?? 0;
$totalPages = max(1, ceil($total / $perPage));

// posts
$stmt = $conn->prepare(
    "SELECT posts.*, categories.name AS category_name
     FROM posts
     LEFT JOIN categories ON posts.category_id = categories.id
     ORDER BY posts.created_at DESC
     LIMIT ?, ?"
);
$stmt->bind_param("ii", $start, $perPage);
$stmt->execute();
$posts = $stmt->get_result();
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>NhaCMS Blog</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 text-white">

    <?php include "../partials/header.php"; ?>

    <main class="py-10">
        <div class="max-w-5xl mx-auto px-4">
            <!-- Page title -->
            <header class="mb-8">
                <p class="text-sm uppercase tracking-wide text-blue-300/80">
                    Blog
                </p>
                <h1 class="mt-1 text-3xl md:text-4xl font-bold">
                    Latest Posts
                </h1>
                <p class="mt-2 text-sm text-slate-300">
                    Read the newest articles from NhaCMS.
                </p>
            </header>

            <!-- Posts grid -->
            <?php if ($posts->num_rows > 0): ?>
                <div class="grid gap-6 md:grid-cols-2">
                    <?php while ($p = $posts->fetch_assoc()): ?>
                        <article
                            class="bg-white/5 border border-white/10 rounded-xl overflow-hidden flex flex-col hover:bg-white/10 transition">
                            <?php
                            $imgPath = "../assets/uploads/" . ($p['image'] ?? '');
                            if (!empty($p['image']) && file_exists($imgPath)): ?>
                                <a href="post.php?slug=<?= urlencode($p['slug']) ?>">
                                    <img src="../assets/uploads/<?= rawurlencode($p['image']) ?>" alt=""
                                        class="h-40 w-full object-cover">
                                </a>
                            <?php endif; ?>

                            <div class="p-5 flex-1 flex flex-col">
                                <div class="mb-2 flex items-center justify-between gap-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                             bg-blue-500/10 text-blue-300 border border-blue-500/30">
                                        <?= htmlspecialchars($p['category_name'] ?? 'Uncategorized') ?>
                                    </span>
                                    <time class="text-xs text-slate-300">
                                        <?= htmlspecialchars($p['created_at']) ?>
                                    </time>
                                </div>

                                <h2 class="text-lg font-semibold mb-2">
                                    <a href="post.php?slug=<?= urlencode($p['slug']) ?>" class="hover:text-blue-400">
                                        <?= htmlspecialchars($p['title']) ?>
                                    </a>
                                </h2>

                                <p class="text-sm text-slate-200 flex-1">
                                    <?= nl2br(htmlspecialchars(substr($p['content'], 0, 180))) ?>...
                                </p>

                                <div class="mt-4">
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
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="rounded-xl bg-white/5 border border-white/10 p-6 text-center text-slate-200">
                    No posts published yet.
                </div>
            <?php endif; ?>

            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
                <div class="mt-8 flex items-center justify-between">
                    <p class="text-xs text-slate-300">
                        Page <?= $page ?> of <?= $totalPages ?> &middot; <?= $total ?> posts
                    </p>
                    <div class="inline-flex gap-1">
                        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                            <?php if ($p == $page): ?>
                                <span class="px-3 py-1 text-xs font-medium rounded-lg bg-blue-600 text-white">
                                    <?= $p ?>
                                </span>
                            <?php else: ?>
                                <a href="?page=<?= $p ?>" class="px-3 py-1 text-xs font-medium rounded-lg
                                      bg-slate-800 text-slate-200 hover:bg-slate-700">
                                    <?= $p ?>
                                </a>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>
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