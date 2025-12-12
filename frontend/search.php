<?php
session_start();
require "../includes/connection.php";

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$posts = [];

if ($q !== '') {
    $like = "%{$q}%";
    $stmt = $conn->prepare(
        "SELECT posts.*, categories.name AS category_name 
         FROM posts 
         LEFT JOIN categories ON posts.category_id = categories.id 
         WHERE posts.title LIKE ? OR posts.content LIKE ? 
         ORDER BY posts.created_at DESC"
    );
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $posts = $stmt->get_result();
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Search: <?= htmlspecialchars($q) ?> - NhaCMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-950 via-slate-900 to-slate-950 text-white">

<?php include "../partials/header.php"; ?>

<main class="py-10">
    <div class="max-w-5xl mx-auto px-4">

        <!-- Search header -->
        <div class="mb-8">
            <p class="text-sm uppercase tracking-wide text-blue-300/80">
                Search Results
            </p>
            <h1 class="mt-1 text-3xl md:text-4xl font-bold">
                <?php if ($q !== ''): ?>
                    "<?= htmlspecialchars($q) ?>"
                <?php else: ?>
                    Enter a search term
                <?php endif; ?>
            </h1>
            <?php if ($q !== '' && $posts->num_rows > 0): ?>
                <p class="mt-2 text-sm text-slate-300">
                    Found <?= $posts->num_rows ?> result(s)
                </p>
            <?php endif; ?>
        </div>

        <!-- Search form -->
        <div class="mb-8">
            <form method="get" action="search.php" class="flex gap-2">
                <input type="text" name="q" value="<?= htmlspecialchars($q) ?>"
                       placeholder="Search posts..."
                       class="flex-1 bg-slate-900/60 border border-slate-600 text-white text-sm rounded-lg
                              focus:ring-blue-500 focus:border-blue-500 p-2.5"
                       required>
                <button type="submit"
                        class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-white
                               bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none
                               focus:ring-4 focus:ring-blue-500/40">
                    Search
                </button>
            </form>
        </div>

        <!-- Results -->
        <?php if ($q === ''): ?>
            <div class="rounded-xl bg-white/5 border border-white/10 p-6 text-center text-slate-200">
                Type a search term above to find posts.
            </div>
        <?php elseif ($posts->num_rows === 0): ?>
            <div class="rounded-xl bg-white/5 border border-white/10 p-6 text-center text-slate-200">
                No posts found matching "<?= htmlspecialchars($q) ?>".
            </div>
        <?php else: ?>
            <div class="space-y-6">
                <?php while ($p = $posts->fetch_assoc()): ?>
                    <article class="bg-white/5 border border-white/10 rounded-xl p-5 hover:bg-white/10 transition">
                        <header class="mb-2 flex flex-col md:flex-row md:items-center md:justify-between gap-2">
                            <div class="flex items-center gap-2">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                             bg-blue-500/10 text-blue-300 border border-blue-500/40">
                                    <?= htmlspecialchars($p['category_name'] ?? 'Uncategorized') ?>
                                </span>
                            </div>
                            <time class="text-xs text-slate-300">
                                <?= htmlspecialchars($p['created_at']) ?>
                            </time>
                        </header>

                        <h2 class="text-xl font-semibold mb-2">
                            <a href="post.php?slug=<?= urlencode($p['slug']) ?>"
                               class="hover:text-blue-400">
                                <?= htmlspecialchars($p['title']) ?>
                            </a>
                        </h2>

                        <p class="text-sm text-slate-200 mb-3">
                            <?= nl2br(htmlspecialchars(substr($p['content'], 0, 200))) ?>...
                        </p>

                        <a href="post.php?slug=<?= urlencode($p['slug']) ?>"
                           class="inline-flex items-center text-sm font-medium text-blue-400 hover:text-blue-300">
                            Read more
                            <svg class="w-4 h-4 ml-1" xmlns="http://www.w3.org/2000/svg" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </article>
                <?php endwhile; ?>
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
