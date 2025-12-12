<?php
session_start();
require "../../includes/connection.php";

// Require login (use same key as checkuser.php)
if (!isset($_SESSION['userid'])) {
    header("Location: ../../users/login.php");
    exit();
}

// Get categories
$categories = $conn->query("SELECT * FROM categories ORDER BY name ASC");

// Slug generator function
function slugify($text)
{
    $text = strtolower(trim($text));
    $text = str_replace(' ', '-', $text);
    $text = preg_replace('/[^a-z0-9\-]/', '', $text);
    return $text;
}

// Handle form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category_id'];
    $slug = slugify($title);
    $user_id = $_SESSION['userid']; // who created the post

    // Handle file upload
    $image = "";
    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../../assets/uploads/" . $image);
    }

    // Insert into database
    $sql = "INSERT INTO posts (title, slug, content, category_id, user_id, image)
            VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssiss", $title, $slug, $content, $category, $user_id, $image);

    if ($stmt->execute()) {
        header("Location: list.php?success=1");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@4.0.1/dist/flowbite.min.css" rel="stylesheet" />
    <title>Add Post - NhaCMS</title>
</head>

<body class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 text-white">

    <section class="py-10">
        <div class="max-w-4xl mx-auto px-4">
            <div class="mb-6 flex items-center justify-between">
                <h2 class="text-2xl md:text-3xl font-bold">Add New Post</h2>
                <a href="list.php" class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-slate-700
                      rounded-lg hover:bg-slate-600 focus:outline-none focus:ring-4 focus:ring-slate-500/40">
                    Back to Posts
                </a>
            </div>

            <div class="bg-white/10 backdrop-blur-lg rounded-xl shadow-lg border border-white/10">
                <div class="p-6 md:p-8">
                    <form action="" method="POST" enctype="multipart/form-data" class="space-y-6">

                        <!-- Title -->
                        <div>
                            <label for="title" class="block mb-2 text-sm font-medium text-gray-100">
                                Title
                            </label>
                            <input id="title" name="title" type="text" required class="bg-slate-900/60 border border-slate-600 text-white text-sm rounded-lg
                                      focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                placeholder="Enter post title">
                            <p class="mt-1 text-xs text-slate-300">
                                Slug preview:
                                <span id="slugPreview" class="font-mono text-blue-300">–</span>
                            </p>
                        </div>

                        <!-- Category -->
                        <div>
                            <label for="category_id" class="block mb-2 text-sm font-medium text-gray-100">
                                Category
                            </label>
                            <select id="category_id" name="category_id" required class="bg-slate-900/60 border border-slate-600 text-white text-sm rounded-lg
                                       focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5">
                                <option disabled selected value="">Select Category</option>
                                <?php while ($row = $categories->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <!-- Content -->
                        <div>
                            <label for="content" class="block mb-2 text-sm font-medium text-gray-100">
                                Content
                            </label>
                            <textarea id="content" name="content" rows="8" required class="bg-slate-900/60 border border-slate-600 text-white text-sm rounded-lg
                                         focus:ring-blue-500 focus:border-blue-500 block w-full p-3
                                         resize-y" placeholder="Write your post content here..."></textarea>
                        </div>

                        <!-- Image -->
                        <div>
                            <label class="block mb-2 text-sm font-medium text-gray-100" for="image">
                                Featured Image
                            </label>
                            <input id="image" name="image" type="file" class="block w-full text-sm text-slate-200 border border-slate-600 rounded-lg
                                      cursor-pointer bg-slate-900/60 focus:outline-none file:mr-4 file:py-2 file:px-4
                                      file:rounded-lg file:border-0 file:text-sm file:font-semibold
                                      file:bg-blue-600 file:text-white hover:file:bg-blue-700">
                            <p class="mt-1 text-xs text-slate-300">
                                Optional. JPG, PNG, etc.
                            </p>
                            <div class="mt-3 hidden" id="imagePreviewWrapper">
                                <p class="text-xs text-slate-200 mb-1">Preview:</p>
                                <img id="imagePreview" src="" alt="Preview"
                                    class="max-h-40 rounded-lg border border-slate-600 object-contain">
                            </div>
                        </div>

                        <!-- Submit -->
                        <div class="pt-2">
                            <button type="submit" class="w-full md:w-auto inline-flex justify-center px-6 py-2.5 text-sm font-medium
                                       text-white bg-blue-600 rounded-lg hover:bg-blue-700
                                       focus:outline-none focus:ring-4 focus:ring-blue-500/40">
                                Create Post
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
            // live slug preview (same logic as PHP slugify)
            $('#title').on('input', function () {
                let text = $(this).val().trim().toLowerCase();
                text = text.replace(/\s+/g, '-');        // spaces -> -
                text = text.replace(/[^a-z0-9\-]/g, ''); // remove invalid
                $('#slugPreview').text(text || '–');
            });

            // image preview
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