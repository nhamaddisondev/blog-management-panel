<?php
session_start();
require "../../includes/connection.php";

if (!isset($_SESSION['userid'])) {
    header("Location: ../../users/login.php");
    exit();
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location: list.php");
    exit();
}

// Fetch category
$stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$cat = $stmt->get_result()->fetch_assoc();
if (!$cat) {
    echo "Category not found.";
    exit();
}

function slugify($text) {
    $text = strtolower(trim($text));
    $text = preg_replace('/\s+/', '-', $text);
    $text = preg_replace('/[^a-z0-9\-]/', '', $text);
    return $text;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $slug = slugify($name);

    if ($name === '') {
        $errors[] = "Category name is required.";
    }

    if (empty($errors)) {
        $uStmt = $conn->prepare("UPDATE categories SET name = ?, slug = ? WHERE id = ?");
        $uStmt->bind_param("ssi", $name, $slug, $id);
        if ($uStmt->execute()) {
            header("Location: list.php?updated=1");
            exit();
        } else {
            $errors[] = "DB error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit Category - NhaCMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white">

<section class="py-10">
    <div class="max-w-2xl mx-auto px-4">
        <div class="mb-6 flex items-center justify-between">
            <h1 class="text-2xl md:text-3xl font-bold">Edit Category</h1>
            <a href="list.php"
               class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-slate-700
                      rounded-lg hover:bg-slate-600 focus:outline-none focus:ring-4 focus:ring-slate-500/40">
                Back to Categories
            </a>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="mb-4 p-3 text-sm text-red-800 rounded-lg bg-red-50/80 dark:bg-gray-800 dark:text-red-400">
                <ul class="list-disc list-inside">
                    <?php foreach ($errors as $e): ?>
                        <li><?= htmlspecialchars($e) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="bg-white/10 backdrop-blur-lg rounded-xl shadow-lg border border-white/10">
            <div class="p-6 md:p-8">
                <form method="post" class="space-y-6">
                    <div>
                        <label for="name" class="block mb-2 text-sm font-medium text-gray-100">
                            Category Name
                        </label>
                        <input id="name" name="name" type="text" required
                               value="<?= htmlspecialchars($cat['name']) ?>"
                               class="bg-slate-900/60 border border-slate-600 text-white text-sm rounded-lg
                                      focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                               placeholder="e.g. Technology">
                        <p class="mt-1 text-xs text-slate-300">
                            Slug preview: <span id="slugPreview" class="font-mono text-blue-300"><?= htmlspecialchars($cat['slug']) ?></span>
                        </p>
                    </div>

                    <button type="submit"
                            class="w-full md:w-auto px-6 py-2.5 text-sm font-medium text-white bg-blue-600
                                   rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/40">
                        Update Category
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>
<script>
    $(function () {
        $('#name').on('input', function () {
            let text = $(this).val().trim().toLowerCase();
            text = text.replace(/\s+/g, '-').replace(/[^a-z0-9\-]/g, '');
            $('#slugPreview').text(text || '–');
        });
    });
</script>
</body>
</html>