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
$page   = isset($_GET['page']) && is_numeric($_GET['page']) ? (int) $_GET['page'] : 1;
$start  = ($page - 1) * $perPage;

// Count total users
$countStmt = $conn->prepare("SELECT COUNT(*) AS total FROM users");
$countStmt->execute();
$total      = $countStmt->get_result()->fetch_assoc()['total'] ?? 0;
$totalPages = max(1, ceil($total / $perPage));

// Fetch users
$sql = "SELECT id, username, role, created_at FROM users ORDER BY created_at DESC LIMIT ?, ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $start, $perPage);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Users - NhaCMS</title>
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
                <h1 class="text-2xl md:text-3xl font-bold">Users</h1>
                <p class="text-sm text-slate-300">
                    Manage CMS user accounts.
                </p>
            </div>

            <div class="flex gap-2 justify-end">
                <a href="../dashboard.php"
                   class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-slate-700
                          rounded-lg hover:bg-slate-600 focus:outline-none focus:ring-4 focus:ring-slate-500/40">
                    Dashboard
                </a>
            </div>
        </div>

        <!-- Flash messages -->
        <?php if (isset($_GET['added'])): ?>
            <div class="mb-4 p-3 text-sm text-green-800 rounded-lg bg-green-50/80 dark:bg-gray-800 dark:text-green-400">
                User added successfully.
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['updated'])): ?>
            <div class="mb-4 p-3 text-sm text-blue-800 rounded-lg bg-blue-50/80 dark:bg-gray-800 dark:text-blue-400">
                User updated successfully.
            </div>
        <?php endif; ?>
        <?php if (isset($_GET['deleted'])): ?>
            <div class="mb-4 p-3 text-sm text-red-800 rounded-lg bg-red-50/80 dark:bg-gray-800 dark:text-red-400">
                User deleted.
            </div>
        <?php endif; ?>

        <!-- Table -->
        <div class="bg-white/10 backdrop-blur-lg rounded-xl shadow-lg border border-white/10">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm text-left text-slate-200">
                    <thead class="text-xs uppercase bg-slate-800/80 text-slate-300">
                        <tr>
                            <th scope="col" class="px-4 py-3">ID</th>
                            <th scope="col" class="px-4 py-3">Username</th>
                            <th scope="col" class="px-4 py-3">Role</th>
                            <th scope="col" class="px-4 py-3">Created</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($user = $result->fetch_assoc()): ?>
                            <tr class="border-b border-slate-700/60 hover:bg-slate-800/60">
                                <td class="px-4 py-3">
                                    <?= htmlspecialchars($user['id']) ?>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-white">
                                        <?= htmlspecialchars($user['username']) ?>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                 <?= $user['role'] === 'admin' ? 'bg-purple-500/10 text-purple-300 border border-purple-500/40' : 'bg-blue-500/10 text-blue-300 border border-blue-500/40' ?>">
                                        <?= htmlspecialchars($user['role']) ?>
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <?= htmlspecialchars($user['created_at']) ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-slate-300">
                                No users found.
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
                        Page <?= $page ?> of <?= $totalPages ?> &middot; <?= $total ?> users
                    </p>
                    <div class="inline-flex gap-1">
                        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                            <?php if ($p == $page): ?>
                                <span
                                    class="px-3 py-1 text-xs font-medium rounded-lg bg-blue-600 text-white">
                                    <?= $p ?>
                                </span>
                            <?php else: ?>
                                <a href="?page=<?= $p ?>"
                                   class="px-3 py-1 text-xs font-medium rounded-lg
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
