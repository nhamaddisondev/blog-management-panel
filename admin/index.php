<?php
session_start();

// correct path for includes:
require_once __DIR__ . '/../includes/connection.php';

// Check if user is logged in
if (empty($_SESSION['ID'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- Flowbite -->
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <!-- Your Admin Custom CSS -->
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body class="bg-gray-100">

    <!-- SIDEBAR -->
    <div class="flex">
        <aside class="w-64 h-screen bg-gray-800 text-white p-5">
            <h2 class="text-2xl font-bold mb-6">NhaCMS Admin</h2>

            <ul class="space-y-3">
                <li><a href="index.php" class="block hover:text-blue-400">Dashboard</a></li>
                <li><a href="posts.php" class="block hover:text-blue-400">Manage Posts</a></li>
                <li><a href="users.php" class="block hover:text-blue-400">Users</a></li>
                <li><a href="settings.php" class="block hover:text-blue-400">Settings</a></li>
                <li><a href="../users/logout.php" class="block text-red-400 hover:text-red-500">Logout</a></li>
            </ul>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 p-10">
            <h1 class="text-3xl font-bold mb-5">Welcome, Admin</h1>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                <div class="bg-white p-5 rounded-xl shadow">
                    <h2 class="text-xl font-semibold">Posts</h2>
                    <p class="text-gray-600">Create and manage blog posts.</p>
                </div>

                <div class="bg-white p-5 rounded-xl shadow">
                    <h2 class="text-xl font-semibold">Users</h2>
                    <p class="text-gray-600">Manage registered users.</p>
                </div>

                <div class="bg-white p-5 rounded-xl shadow">
                    <h2 class="text-xl font-semibold">Settings</h2>
                    <p class="text-gray-600">Configure your CMS.</p>
                </div>

            </div>
        </main>
    </div>

    <!-- Flowbite JS -->
    <script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>

</body>

</html>