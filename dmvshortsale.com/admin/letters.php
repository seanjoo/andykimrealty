<?php
require_once __DIR__ . '/../config.php';
require_once SHARED_PATH . '/Database.php';
require_once SHARED_PATH . '/Auth.php';
require_once SHARED_PATH . '/CSRF.php';
require_once SHARED_PATH . '/ApprovalLetter.php';

$db = new Database(DB_HOST, DB_NAME, DB_USER, DB_PASS);
Auth::init();
Auth::check();

$letterModel = new ApprovalLetter($db);

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::verifyOrDie();
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'delete' && $id > 0) {
        $letter = $letterModel->getById($id);
        $letterModel->delete($id);
        $_SESSION['flash_message'] = 'Letter deleted.';
        $_SESSION['flash_type'] = 'success';
    } elseif ($action === 'toggle' && $id > 0) {
        $letter = $letterModel->getById($id);
        if ($letter) {
            $letterModel->update($id, ['is_active' => $letter['is_active'] ? 0 : 1]);
        }
    }

    header('Location: letters.php');
    exit;
}

$letters = $letterModel->getAll();

$pageTitle = 'Approval Letters';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Approval Letters (<?php echo count($letters); ?>)</h2>
        <a href="letter-edit.php" class="btn btn-primary">+ Add Letter</a>
    </div>
    <div class="card-body">
        <?php if (empty($letters)): ?>
            <p style="text-align: center; color: var(--text-light); padding: 40px;">No approval letters yet. Click "Add Letter" to create one.</p>
        <?php else: ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>Bank</th>
                        <th>Title</th>
                        <th>Date</th>
                        <th>File</th>
                        <th>Active</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($letters as $letter): ?>
                        <tr>
                            <td><?php echo (int) $letter['sort_order']; ?></td>
                            <td><?php echo htmlspecialchars($letter['bank_name']); ?></td>
                            <td><?php echo htmlspecialchars($letter['title']); ?></td>
                            <td><?php echo htmlspecialchars($letter['letter_date']); ?></td>
                            <td>
                                <?php if ($letter['file_path']): ?>
                                    <a href="/<?php echo htmlspecialchars($letter['file_path']); ?>" target="_blank" style="font-size: 0.85rem;">View</a>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form method="POST" style="display:inline;">
                                    <?php echo CSRF::getField(); ?>
                                    <input type="hidden" name="action" value="toggle">
                                    <input type="hidden" name="id" value="<?php echo (int) $letter['id']; ?>">
                                    <button type="submit" class="btn btn-sm <?php echo $letter['is_active'] ? 'btn-success' : 'btn-outline'; ?>" style="min-width: 60px;">
                                        <?php echo $letter['is_active'] ? 'Yes' : 'No'; ?>
                                    </button>
                                </form>
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="letter-edit.php?id=<?php echo (int) $letter['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this letter?');">
                                        <?php echo CSRF::getField(); ?>
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo (int) $letter['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
