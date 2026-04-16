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

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    CSRF::verifyOrDie();
    $id = (int) ($_POST['id'] ?? 0);
    if ($id > 0) {
        $blog->delete($id);
        $_SESSION['flash_message'] = 'Blog post deleted successfully.';
        $_SESSION['flash_type'] = 'success';
    }
    header('Location: posts.php');
    exit;
}

// Pagination
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 15;

// Get all posts (both published and draft)
$offset = ($page - 1) * $perPage;
$totalResult = $db->fetch("SELECT COUNT(*) as total FROM blogs");
$totalPosts = (int) $totalResult['total'];
$totalPages = (int) ceil($totalPosts / $perPage);

$posts = $db->fetchAll(
    "SELECT * FROM blogs ORDER BY created_at DESC LIMIT :limit OFFSET :offset",
    ['limit' => $perPage, 'offset' => $offset]
);

$pageTitle = 'Blog Posts';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>All Blog Posts (<?php echo $totalPosts; ?>)</h2>
        <a href="post-edit.php" class="btn btn-primary">+ Add New Post</a>
    </div>
    <div class="card-body">
        <?php if (empty($posts)): ?>
            <div class="empty-state">
                <p>No blog posts found.</p>
                <a href="post-edit.php" class="btn btn-primary">Create Your First Post</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($posts as $post): ?>
                            <tr>
                                <td><?php echo (int) $post['id']; ?></td>
                                <td>
                                    <?php if (!empty($post['image'])): ?>
                                        <img src="../<?php echo htmlspecialchars($post['image']); ?>"
                                             alt="" class="thumb-img">
                                    <?php else: ?>
                                        <span style="color: var(--text-light); font-size: 0.8rem;">No image</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?php echo htmlspecialchars($post['title']); ?></strong></td>
                                <td>
                                    <span class="badge badge-<?php echo htmlspecialchars($post['status']); ?>">
                                        <?php echo htmlspecialchars($post['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($post['created_at']); ?></td>
                                <td>
                                    <div class="actions">
                                        <a href="post-edit.php?id=<?php echo (int) $post['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
                                        <form method="POST" style="display:inline;"
                                              onsubmit="return confirm('Are you sure you want to delete this post?');">
                                            <?php echo CSRF::getField(); ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo (int) $post['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <?php if ($i === $page): ?>
                            <span class="current"><?php echo $i; ?></span>
                        <?php else: ?>
                            <a href="posts.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
