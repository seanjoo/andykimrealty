<?php
require_once __DIR__ . '/../config.php';
require_once SHARED_PATH . '/Database.php';
require_once SHARED_PATH . '/Auth.php';
require_once SHARED_PATH . '/CSRF.php';
require_once SHARED_PATH . '/Blog.php';
require_once SHARED_PATH . '/Upload.php';

$db = new Database(DB_HOST, DB_NAME, DB_USER, DB_PASS);
Auth::init();
Auth::check();

$blog = new Blog($db);
$post = null;
$isEdit = false;

// Load existing post if editing
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $post = $blog->getById($id);
    if (!$post) {
        $_SESSION['flash_message'] = 'Post not found.';
        $_SESSION['flash_type'] = 'error';
        header('Location: posts.php');
        exit;
    }
    $isEdit = true;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::verifyOrDie();

    $data = [
        'title'            => trim($_POST['title'] ?? ''),
        'content'          => $_POST['content'] ?? '',
        'excerpt'          => trim($_POST['excerpt'] ?? ''),
        'status'           => $_POST['status'] ?? 'draft',
        'meta_title'       => trim($_POST['meta_title'] ?? ''),
        'meta_description' => trim($_POST['meta_description'] ?? ''),
    ];

    // Validate
    if ($data['title'] === '') {
        $_SESSION['flash_message'] = 'Title is required.';
        $_SESSION['flash_type'] = 'error';
    } else {
        // Handle image upload
        if (!empty($_FILES['image']['tmp_name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            try {
                $uploadDir = UPLOAD_DIR . '/blog';
                $filename = Upload::handleImage($_FILES['image'], $uploadDir);
                $data['image'] = 'uploads/blog/' . $filename;

                // Delete old image if editing
                if ($isEdit && !empty($post['image'])) {
                    Upload::deleteImage(Upload::getUploadPath(basename($post['image']), 'blog'));
                }
            } catch (RuntimeException $e) {
                $_SESSION['flash_message'] = 'Image upload failed: ' . $e->getMessage();
                $_SESSION['flash_type'] = 'error';
                header('Location: post-edit.php' . ($isEdit ? '?id=' . $post['id'] : ''));
                exit;
            }
        }

        if ($isEdit) {
            $blog->update((int) $post['id'], $data);
            $_SESSION['flash_message'] = 'Post updated successfully.';
        } else {
            $blog->create($data);
            $_SESSION['flash_message'] = 'Post created successfully.';
        }
        $_SESSION['flash_type'] = 'success';
        header('Location: posts.php');
        exit;
    }
}

$pageTitle = $isEdit ? 'Edit Post' : 'New Post';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="card">
    <div class="card-header">
        <h2><?php echo $isEdit ? 'Edit Post' : 'Create New Post'; ?></h2>
        <a href="posts.php" class="btn btn-sm btn-outline">Back to Posts</a>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <?php echo CSRF::getField(); ?>

            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" class="form-control"
                       value="<?php echo htmlspecialchars($post['title'] ?? ''); ?>" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value="draft" <?php echo ($post['status'] ?? 'draft') === 'draft' ? 'selected' : ''; ?>>Draft</option>
                        <option value="published" <?php echo ($post['status'] ?? '') === 'published' ? 'selected' : ''; ?>>Published</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category" class="form-control">
                        <?php
                        $categories = ['Real Estate', 'Market Updates', 'Buying Tips', 'Selling Tips'];
                        $currentCat = $post['category'] ?? 'Real Estate';
                        foreach ($categories as $cat):
                        ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>"
                                    <?php echo $currentCat === $cat ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="excerpt">Excerpt</label>
                <textarea id="excerpt" name="excerpt" class="form-control" rows="3"
                          placeholder="Short summary for previews..."><?php echo htmlspecialchars($post['excerpt'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label for="content">Content</label>
                <textarea id="content" name="content" class="form-control" rows="16"
                          placeholder="Write your blog post content here..."><?php echo htmlspecialchars($post['content'] ?? ''); ?></textarea>
            </div>

            <!-- TinyMCE Rich Text Editor (free, no API key) -->
            <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.3/tinymce.min.js"></script>
            <script>
            tinymce.init({
                selector: '#content',
                height: 500,
                menubar: true,
                plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table help wordcount',
                toolbar: 'undo redo | blocks | bold italic underline strikethrough | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image | forecolor backcolor | removeformat | code fullscreen',
                content_style: 'body { font-family: Poppins, sans-serif; font-size: 16px; line-height: 1.8; }',
                branding: false,
                promotion: false,
                relative_urls: false,
                remove_script_host: true,
                convert_urls: false,
                images_upload_url: false,
                automatic_uploads: false,
                setup: function(editor) {
                    editor.on('change', function() {
                        editor.save(); // sync with textarea
                    });
                }
            });
            </script>

            <div class="form-group">
                <label for="image">Featured Image</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                <?php if ($isEdit && !empty($post['image'])): ?>
                    <div class="image-preview">
                        <p style="font-size: 0.82rem; color: var(--text-light); margin: 8px 0 4px;">Current image:</p>
                        <img src="../<?php echo htmlspecialchars($post['image']); ?>" alt="Current image">
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="meta_title">Meta Title</label>
                    <input type="text" id="meta_title" name="meta_title" class="form-control"
                           value="<?php echo htmlspecialchars($post['meta_title'] ?? ''); ?>"
                           placeholder="SEO title (optional)">
                </div>

                <div class="form-group">
                    <label for="meta_description">Meta Description</label>
                    <input type="text" id="meta_description" name="meta_description" class="form-control"
                           value="<?php echo htmlspecialchars($post['meta_description'] ?? ''); ?>"
                           placeholder="SEO description (optional)">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <?php echo $isEdit ? 'Update Post' : 'Create Post'; ?>
                </button>
                <a href="posts.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
