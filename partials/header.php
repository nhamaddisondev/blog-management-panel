<?php
session_start();
include("../includes/connection.php");

//Check if user is logged in
if (empty(trim($_SESSION['ID']))) {
    header("location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <title>Document</title>
</head>

<body>
    <!-- HEADER -->
    <header class="bg-white border-b shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <!-- Logo -->
            <a href="index.php" class="text-2xl font-bold text-blue-600">
                MyDashboard
            </a>

            <!-- Navigation -->
            <nav class="hidden md:flex space-x-6">
                <a href="index.php" class="text-gray-700 hover:text-blue-600">Home</a>
                <a href="profile.php" class="text-gray-700 hover:text-blue-600">Profile</a>
                <a href="settings.php" class="text-gray-700 hover:text-blue-600">Settings</a>
            </nav>

            <!-- User + Logout -->
            <div class="flex items-center space-x-3">
                <span class="text-gray-700">
                    Hello,
                    <?php echo htmlspecialchars($_SESSION['username'] ?? "User"); ?>
                </span>

                <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
                    Logout
                </a>
            </div>
        </div>
    </header>

</body>

</html>