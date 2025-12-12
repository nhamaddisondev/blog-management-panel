<?php
session_start();
require "../../includes/connection.php";

// session key must match login (checkuser.php uses 'userid')
if (!isset($_SESSION['userid'])) {
    header("Location: ../../users/login.php");
    exit();
}

// Pagination
$perPage = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$start = ($page - 1) * $perPage;

// Count total posts
$countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM posts");
$countStmt->execute();
$total = $countStmt->get_result()->fetch_assoc()['total'] ?? 0;
$totalPages = max(1, ceil($total / $perPage));

// Fetch posts with category + author (users.username)
$sql = "SELECT posts.*, categories.name AS category_name, users.username AS author
        FROM posts
        LEFT JOIN categories ON posts.category_id = categories.id
        LEFT JOIN users ON posts.user_id = users.id
        ORDER BY posts.created_at DESC
        LIMIT ?, ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $start, $perPage);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Posts - NhaCMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white">

    <section class="py-10">
        <div class="max-w-6xl mx-auto px-4">
            <!-- Header -->
            <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold">Posts</h1>
                    <p class="text-sm text-slate-300">
                        Manage all blog posts in your CMS.
                    </p>
                </div>

                <div class="flex gap-2 justify-end">
                    <a href="../dashboard.php" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-slate-700
                          rounded-lg hover:bg-slate-600 focus:outline-none focus:ring-4 focus:ring-slate-500/40">
                        Dashboard
                    </a>
                    <a href="add.php" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600
                          rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/40">
                        + Add New Post
                    </a>
                </div>
            </div>

            <!-- Flash message -->
            <?php if (isset($_GET['success'])): ?>
                <div class="mb-4 p-3 text-sm text-green-800 rounded-lg bg-green-50/80 dark:bg-gray-800 dark:text-green-400">
                    Post created successfully.
                </div>
            <?php endif; ?>

            <!-- Table -->
            <div class="bg-white/10 backdrop-blur-lg rounded-xl shadow-lg border border-white/10">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left text-slate-200">
                        <thead class="text-xs uppercase bg-slate-800/80 text-slate-300">
                            <tr>
                                <th scope="col" class="px-4 py-3">ID</th>
                                <th scope="col" class="px-4 py-3">Title</th>
                                <th scope="col" class="px-4 py-3">Category</th>
                                <th scope="col" class="px-4 py-3">Author</th>
                                <th scope="col" class="px-4 py-3">Image</th>
                                <th scope="col" class="px-4 py-3">Date</th>
                                <th scope="col" class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php while ($post = $result->fetch_assoc()): ?>
                                    <tr class="border-b border-slate-700/60 hover:bg-slate-800/60">
                                        <td class="px-4 py-3 align-top">
                                            <?= htmlspecialchars($post['id']) ?>
                                        </td>
                                        <td class="px-4 py-3 align-top">
                                            <div class="font-medium text-white">
                                                <?= htmlspecialchars($post['title']) ?>
                                            </div>
                                            <?php if (!empty($post['slug'])): ?>
                                                <div class="text-xs text-slate-400">
                                                    /<?= htmlspecialchars($post['slug']) ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3 align-top">
                                            <?= htmlspecialchars($post['category_name'] ?? 'Uncategorized') ?>
                                        </td>
                                        <td class="px-4 py-3 align-top">
                                            <?= htmlspecialchars($post['author'] ?? 'Unknown') ?>
                                        </td>
                                        <td class="px-4 py-3 align-top">
                                            <?php
                                            $imgPath = "../../assets/uploads/" . ($post['image'] ?? '');
                                            if (!empty($post['image']) && file_exists($imgPath)): ?>
                                                <img src="../../assets/uploads/<?= rawurlencode($post['image']) ?>" alt=""
                                                    class="h-14 w-20 object-cover rounded border border-slate-600">
                                            <?php else: ?>
                                                <span class="text-xs text-slate-400">No image</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-4 py-3 align-top text-sm">
                                            <?= htmlspecialchars($post['created_at']) ?>
                                        </td>
                                        <td class="px-4 py-3 align-top text-right">
                                            <div class="inline-flex gap-2">
                                                <a href="edit.php?id=<?= $post['id'] ?>" class="px-3 py-1 text-xs font-medium rounded-lg
                                                  bg-amber-500/90 text-white hover:bg-amber-600">
                                                    Edit
                                                </a>
                                                <a href="delete.php?id=<?= $post['id'] ?>"
                                                    onclick="return confirm('Delete this post?');" class="px-3 py-1 text-xs font-medium rounded-lg
                                                  bg-red-600/90 text-white hover:bg-red-700">
                                                    Delete
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="px-4 py-6 text-center text-slate-300">
                                        No posts found.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <div class="px-4 py-4 flex items-center justify-between border-t border-slate-700/60">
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
        </div>
    </section>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</body>

</html>