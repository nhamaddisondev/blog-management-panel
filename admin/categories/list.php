<?php
session_start();
require "../../includes/connection.php";

if (!isset($_SESSION['userid'])) {
    header("Location: ../../users/login.php");
    exit();
}

// Pagination
$perPage = 10;
$page   = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$start  = ($page - 1) * $perPage;

// Count total categories
$countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM categories");
$countStmt->execute();
$total      = $countStmt->get_result()->fetch_assoc()['total'] ?? 0;
$totalPages = max(1, ceil($total / $perPage));

// Fetch categories
$sql = "SELECT * FROM categories ORDER BY name ASC LIMIT ?, ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $start, $perPage);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Categories - NhaCMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white">

<section class="py-10">
    <div class="max-w-5xl mx-auto px-4">
        <div class="mb-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold">Categories</h1>
                <p class="text-sm text-slate-300">Manage post categories.</p>
            </div>
            <div class="flex gap-2 justify-end">
                <a href="../dashboard.php"
                   class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-slate-700
                          rounded-lg hover:bg-slate-600 focus:outline-none focus:ring-4 focus:ring-slate-500/40">
                    Dashboard
                </a>
                <a href="add.php"
                   class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600
                          rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/40">
                    + Add Category
                </a>
            </div>
        </div>

        <?php if (isset($_GET['added'])): ?>
            <div class="mb-4 p-3 text-sm text-green-800 rounded-lg bg-green-50/80 dark:bg-gray-800 dark:text-green-400">
                Category added successfully.
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['updated'])): ?>
            <div class="mb-4 p-3 text-sm text-blue-800 rounded-lg bg-blue-50/80 dark:bg-gray-800 dark:text-blue-400">
                Category updated successfully.
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['deleted'])): ?>
            <div class="mb-4 p-3 text-sm text-red-800 rounded-lg bg-red-50/80 dark:bg-gray-800 dark:text-red-400">
                Category deleted.
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['error']) && $_GET['error'] === 'has_posts'): ?>
            <div class="mb-4 p-3 text-sm text-amber-800 rounded-lg bg-amber-50/80 dark:bg-gray-800 dark:text-amber-400">
                Cannot delete category: it has posts assigned to it.
            </div>
        <?php endif; ?>

        <div class="bg-white/10 backdrop-blur-lg rounded-xl shadow-lg border border-white/10">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left text-slate-200">
                    <thead class="text-xs uppercase bg-slate-800/80 text-slate-300">
                        <tr>
                            <th scope="col" class="px-4 py-3">ID</th>
                            <th scope="col" class="px-4 py-3">Name</th>
                            <th scope="col" class="px-4 py-3">Slug</th>
                            <th scope="col" class="px-4 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($cat = $result->fetch_assoc()): ?>
                            <tr class="border-b border-slate-700/60 hover:bg-slate-800/60">
                                <td class="px-4 py-3"><?= htmlspecialchars($cat['id']) ?></td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-white">
                                        <?= htmlspecialchars($cat['name']) ?>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-slate-300">
                                    <?= htmlspecialchars($cat['slug']) ?>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex gap-2">
                                        <a href="edit.php?id=<?= $cat['id'] ?>"
                                           class="px-3 py-1 text-xs font-medium rounded-lg
                                                  bg-amber-500/90 text-white hover:bg-amber-600">
                                            Edit
                                        </a>
                                        <a href="delete.php?id=<?= $cat['id'] ?>"
                                           onclick="return confirm('Delete this category?');"
                                           class="px-3 py-1 text-xs font-medium rounded-lg
                                                  bg-red-600/90 text-white hover:bg-red-700">
                                            Delete
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-slate-300">
                                No categories found.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($totalPages > 1): ?>
                <div class="px-4 py-4 flex items-center justify-between border-t border-slate-700/60">
                    <p class="text-xs text-slate-300">
                        Page <?= $page ?> of <?= $totalPages ?> &middot; <?= $total ?> categories
                    </p>
                    <div class="inline-flex gap-1">
                        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                            <?php if ($p == $page): ?>
                                <span class="px-3 py-1 text-xs font-medium rounded-lg bg-blue-600 text-white">
                                    <?= $p ?>
                                </span>
                            <?php else: ?>
                                <a href="?page=<?= $p ?>"
                                   class="px-3 py-1 text-xs font-medium rounded-lg bg-slate-800 text-slate-200 hover:bg-slate-700">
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

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
</body>
</html>
