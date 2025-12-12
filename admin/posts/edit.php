<?php
session_start();
require "../../includes/connection.php";

// session key must match login (checkuser.php)
if (!isset($_SESSION['userid'])) {
    header("Location: ../../users/login.php");
    exit();
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header("Location: list.php");
    exit();
}

// Fetch categories
$cats = $conn->query("SELECT * FROM categories ORDER BY name ASC");

// Fetch post
$stmt = $conn->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();
if (!$post) {
    echo "Post not found.";
    exit();
}

// slug function
function slugify($text) {
    $text = strtolower(trim($text));
    $text = preg_replace('/\s+/', '-', $text);
    $text = preg_replace('/[^a-z0-9\-]/', '', $text);
    return $text;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim($_POST['title']);
    $content     = $_POST['content'];
    $category_id = (int) $_POST['category_id'];
    $slug        = slugify($title);

    // Handle image upload if any
    $imageName = $post['image'];
    if (!empty($_FILES['image']['name'])) {
        $tmp    = $_FILES['image']['tmp_name'];
        $newName = time() . "_" . basename($_FILES['image']['name']);
        $dest   = "../../assets/uploads/" . $newName;
        if (move_uploaded_file($tmp, $dest)) {
            // delete old image if exists
            if (!empty($post['image']) && file_exists("../../assets/uploads/".$post['image'])) {
                @unlink("../../assets/uploads/".$post['image']);
            }
            $imageName = $newName;
        } else {
            $errors[] = "Could not upload image.";
        }
    }

    if ($title === '') {
        $errors[] = "Title is required.";
    }

    if (empty($errors)) {
        $uStmt = $conn->prepare(
            "UPDATE posts SET title = ?, slug = ?, content = ?, category_id = ?, image = ? WHERE id = ?"
        );
        $uStmt->bind_param("sssisi", $title, $slug, $content, $category_id, $imageName, $id);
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
    <title>Edit Post - NhaCMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white">

<section class="py-10">
    <div class="max-w-4xl mx-auto px-4">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold">Edit Post</h1>
                <p class="text-sm text-slate-300">
                    Update your existing blog post.
                </p>
            </div>
            <a href="list.php"
               class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-slate-700
                      rounded-lg hover:bg-slate-600 focus:outline-none focus:ring-4 focus:ring-slate-500/40">
                Back to Posts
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
                <form method="post" enctype="multipart/form-data" class="space-y-6">

                    <!-- Title -->
                    <div>
                        <label for="title" class="block mb-2 text-sm font-medium text-gray-100">
                            Title
                        </label>
                        <input id="title" name="title" type="text" required
                               value="<?= htmlspecialchars($post['title']) ?>"
                               class="bg-slate-900/60 border border-slate-600 text-white text-sm rounded-lg
                                      focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                               placeholder="Enter post title">
                        <p class="mt-1 text-xs text-slate-300">
                            Slug preview:
                            <span id="slugPreview" class="font-mono text-blue-300">
                                <?= htmlspecialchars($post['slug'] ?? '') ?>
                            </span>
                        </p>
                    </div>

                    <!-- Category -->
                    <div>
                        <label for="category_id" class="block mb-2 text-sm font-medium text-gray-100">
                            Category
                        </label>
                        <select id="category_id" name="category_id" required
                                class="bg-slate-900/60 border border-slate-600 text-white text-sm rounded-lg
                                       focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                            <?php while ($c = $cats->fetch_assoc()): ?>
                                <option value="<?= $c['id'] ?>"
                                    <?= $c['id'] == $post['category_id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($c['name']) ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <!-- Content -->
                    <div>
                        <label for="content" class="block mb-2 text-sm font-medium text-gray-100">
                            Content
                        </label>
                        <textarea id="content" name="content" rows="10" required
                                  class="bg-slate-900/60 border border-slate-600 text-white text-sm rounded-lg
                                         focus:ring-blue-500 focus:border-blue-500 block w-full p-3 resize-y"
                                  placeholder="Write your post content here..."><?= htmlspecialchars($post['content']) ?></textarea>
                    </div>

                    <!-- Current Image -->
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-100">
                            Current Image
                        </label>
                        <?php if (!empty($post['image']) && file_exists("../../assets/uploads/".$post['image'])): ?>
                            <img src="../../assets/uploads/<?= rawurlencode($post['image']) ?>"
                                 alt=""
                                 class="h-32 w-auto object-cover rounded-lg border border-slate-600 mb-2">
                        <?php else: ?>
                            <p class="text-sm text-slate-300 mb-2">No image.</p>
                        <?php endif; ?>
                    </div>

                    <!-- Change Image -->
                    <div>
                        <label for="image" class="block mb-2 text-sm font-medium text-gray-100">
                            Change Image
                        </label>
                        <input id="image" name="image" type="file"
                               class="block w-full text-sm text-slate-200 border border-slate-600 rounded-lg
                                      cursor-pointer bg-slate-900/60 focus:outline-none file:mr-4 file:py-2 file:px-4
                                      file:rounded-lg file:border-0 file:text-sm file:font-semibold
                                      file:bg-blue-600 file:text-white hover:file:bg-blue-700">
                        <div class="mt-3 hidden" id="imagePreviewWrapper">
                            <p class="text-xs text-slate-200 mb-1">New image preview:</p>
                            <img id="imagePreview" src="" alt="Preview"
                                 class="max-h-40 rounded-lg border border-slate-600 object-contain">
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="pt-2">
                        <button type="submit"
                                class="w-full md:w-auto inline-flex justify-center px-6 py-2.5 text-sm font-medium
                                       text-white bg-blue-600 rounded-lg hover:bg-blue-700
                                       focus:outline-none focus:ring-4 focus:ring-blue-500/40">
                            Update Post
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</section>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
        integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.js"></script>

<script>
    $(function () {
        // live slug preview
        $('#title').on('input', function () {
            let text = $(this).val().trim().toLowerCase();
            text = text.replace(/\s+/g, '-');
            text = text.replace(/[^a-z0-9\-]/g, '');
            $('#slugPreview').text(text || '–');
        });

        // new image preview
        $('#image').on('change', function (e) {
            const file = e.target.files[0];
            if (!file) {
                $('#imagePreviewWrapper').addClass('hidden');
                $('#imagePreview').attr('src', '');
                return;
            }
            const reader = new FileReader();
            reader.onload = function (ev) {
                $('#imagePreview').attr('src', ev.target.result);
                $('#imagePreviewWrapper').removeClass('hidden');
            };
            reader.readAsDataURL(file);
        });
    });
</script>

</body>
</html>