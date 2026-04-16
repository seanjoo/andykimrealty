<?php
require_once __DIR__ . '/../config.php';
require_once SHARED_PATH . '/Database.php';
require_once SHARED_PATH . '/Auth.php';
require_once SHARED_PATH . '/CSRF.php';
require_once SHARED_PATH . '/Newsletter.php';

$db = new Database(DB_HOST, DB_NAME, DB_USER, DB_PASS);
Auth::init();
Auth::check();

$newsletter = new Newsletter($db);

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::verifyOrDie();

    $action = $_POST['action'] ?? '';

    if ($action === 'delete') {
        $id = (int) ($_POST['id'] ?? 0);
        if ($id > 0) {
            $newsletter->delete($id);
            $_SESSION['flash_message'] = 'Subscriber deleted.';
            $_SESSION['flash_type'] = 'success';
        }
        header('Location: newsletter.php');
        exit;
    }
}

// Handle CSV export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $csv = $newsletter->exportCsv();
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="newsletter_subscribers_' . date('Y-m-d') . '.csv"');
    echo $csv;
    exit;
}

// Pagination
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 25;
$result = $newsletter->getAll($page, $perPage);
$subscribers = $result['subscribers'];
$totalPages = $result['pages'];
$totalSubscribers = $result['total'];

$pageTitle = 'Newsletter Subscribers';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>Newsletter Subscribers (<?php echo $totalSubscribers; ?>)</h2>
        <a href="newsletter.php?export=csv" class="btn btn-sm btn-secondary">Export CSV</a>
    </div>
    <div class="card-body">
        <?php if (empty($subscribers)): ?>
            <div class="empty-state">
                <p>No newsletter subscribers yet.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Subscribed Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($subscribers as $sub): ?>
                            <tr>
                                <td><?php echo (int) $sub['id']; ?></td>
                                <td><?php echo htmlspecialchars($sub['email']); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo htmlspecialchars($sub['status']); ?>">
                                        <?php echo htmlspecialchars($sub['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo htmlspecialchars($sub['created_at']); ?></td>
                                <td>
                                    <form method="POST" style="display:inline;"
                                          onsubmit="return confirm('Delete this subscriber?');">
                                        <?php echo CSRF::getField(); ?>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo (int) $sub['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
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
                            <a href="newsletter.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
