<?php
session_start();
require "../includes/connection.php";

// use same key as login (checkuser.php sets 'userid')
if (!isset($_SESSION['userid'])) {
    header("Location: ../users/login.php");
    exit();
}

// Totals
$totals = [];
$tables = ['posts', 'categories', 'comments', 'users'];
foreach ($tables as $t) {
    $r = $conn->query("SELECT COUNT(*) as c FROM " . $t);
    $totals[$t] = $r->fetch_assoc()['c'] ?? 0;
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Admin Dashboard - NhaCMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white">

    <section class="py-10">
        <div class="max-w-6xl mx-auto px-4">
            <!-- Header -->
            <div class="mb-8 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold">Dashboard</h1>
                    <p class="text-sm text-slate-300">
                        Welcome
                        back<?= isset($_SESSION['username']) ? ', ' . htmlspecialchars($_SESSION['username']) : '' ?>.
                    </p>
                </div>
                <div class="flex gap-2">
                    <a href="posts/list.php" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600
                          rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/40">
                        Manage Posts
                    </a>
                    <a href="categories/list.php" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-slate-700
                          rounded-lg hover:bg-slate-600 focus:outline-none focus:ring-4 focus:ring-slate-500/40">
                        Categories
                    </a>
                </div>
            </div>

            <!-- Stats cards -->
            <div class="grid gap-4 md:grid-cols-4">
                <div class="bg-white/10 border border-white/10 rounded-xl p-4">
                    <p class="text-sm text-slate-300">Posts</p>
                    <p class="mt-1 text-3xl font-bold"><?= (int) $totals['posts'] ?></p>
                </div>
                <div class="bg-white/10 border border-white/10 rounded-xl p-4">
                    <p class="text-sm text-slate-300">Categories</p>
                    <p class="mt-1 text-3xl font-bold"><?= (int) $totals['categories'] ?></p>
                </div>
                <div class="bg-white/10 border border-white/10 rounded-xl p-4">
                    <p class="text-sm text-slate-300">Comments</p>
                    <p class="mt-1 text-3xl font-bold"><?= (int) $totals['comments'] ?></p>
                </div>
                <div class="bg-white/10 border border-white/10 rounded-xl p-4">
                    <p class="text-sm text-slate-300">Users</p>
                    <p class="mt-1 text-3xl font-bold"><?= (int) $totals['users'] ?></p>
                </div>
            </div>

            <!-- Quick links -->
            <div class="mt-8 grid gap-4 md:grid-cols-2">
                <a href="posts/add.php" class="block bg-blue-600/90 hover:bg-blue-700 text-white rounded-xl p-4 transition
                      border border-blue-400/40">
                    <h2 class="text-lg font-semibold mb-1">Create new post</h2>
                    <p class="text-sm text-blue-100">
                        Quickly write and publish a new article.
                    </p>
                </a>
                <a href="users/list.php" class="block bg-slate-800/80 hover:bg-slate-700 text-white rounded-xl p-4 transition
                      border border-slate-500/40">
                    <h2 class="text-lg font-semibold mb-1">Manage users</h2>
                    <p class="text-sm text-slate-200">
                        View and manage CMS user accounts.
                    </p>
                </a>
            </div>
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</body>

</html>
```