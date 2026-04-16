<?php
require_once __DIR__ . '/../config.php';
require_once SHARED_PATH . '/Database.php';
require_once SHARED_PATH . '/Auth.php';
require_once SHARED_PATH . '/CSRF.php';
require_once SHARED_PATH . '/Upload.php';
require_once SHARED_PATH . '/ApprovalLetter.php';

$db = new Database(DB_HOST, DB_NAME, DB_USER, DB_PASS);
Auth::init();
Auth::check();

$letterModel = new ApprovalLetter($db);
$id = (int) ($_GET['id'] ?? 0);
$letter = $id ? $letterModel->getById($id) : null;
$isEdit = $letter !== null && $letter !== false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::verifyOrDie();

    $data = [
        'bank_name'   => trim($_POST['bank_name'] ?? ''),
        'title'       => trim($_POST['title'] ?? ''),
        'description' => trim($_POST['description'] ?? ''),
        'letter_date' => trim($_POST['letter_date'] ?? ''),
        'sort_order'  => (int) ($_POST['sort_order'] ?? 0),
        'is_active'   => isset($_POST['is_active']) ? 1 : 0,
    ];

    // Handle file upload
    if (!empty($_FILES['letter_file']['name'])) {
        $docsDir = dirname(__DIR__) . '/docs';
        if (!is_dir($docsDir)) {
            mkdir($docsDir, 0755, true);
        }

        $ext = strtolower(pathinfo($_FILES['letter_file']['name'], PATHINFO_EXTENSION));
        $allowed = ['pdf', 'jpg', 'jpeg', 'png'];
        if (!in_array($ext, $allowed)) {
            $_SESSION['flash_message'] = 'Only PDF, JPG, and PNG files are allowed.';
            $_SESSION['flash_type'] = 'error';
            header('Location: letter-edit.php' . ($id ? "?id={$id}" : ''));
            exit;
        }

        $filename = preg_replace('/[^a-zA-Z0-9_.-]/', '_', pathinfo($_FILES['letter_file']['name'], PATHINFO_FILENAME));
        $filename = $filename . '_' . time() . '.' . $ext;
        $destPath = $docsDir . '/' . $filename;

        if (move_uploaded_file($_FILES['letter_file']['tmp_name'], $destPath)) {
            $data['file_path'] = 'docs/' . $filename;
        }
    } elseif ($isEdit) {
        // Keep existing file
        $data['file_path'] = $letter['file_path'];
    } else {
        $_SESSION['flash_message'] = 'Please upload a letter file.';
        $_SESSION['flash_type'] = 'error';
        header('Location: letter-edit.php');
        exit;
    }

    if ($isEdit) {
        $letterModel->update($id, $data);
        $_SESSION['flash_message'] = 'Letter updated.';
    } else {
        $letterModel->create($data);
        $_SESSION['flash_message'] = 'Letter created.';
    }
    $_SESSION['flash_type'] = 'success';

    header('Location: letters.php');
    exit;
}

$pageTitle = $isEdit ? 'Edit Letter' : 'Add Letter';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="card" style="max-width: 700px;">
    <div class="card-header">
        <h2><?php echo $isEdit ? 'Edit' : 'Add'; ?> Approval Letter</h2>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <?php echo CSRF::getField(); ?>

            <div class="form-group">
                <label for="bank_name">Bank Name</label>
                <input type="text" id="bank_name" name="bank_name" class="form-control"
                       value="<?php echo htmlspecialchars($letter['bank_name'] ?? ''); ?>" required
                       placeholder="e.g. Bank of America, PNC, FlagStar">
            </div>

            <div class="form-group">
                <label for="title">Display Title</label>
                <input type="text" id="title" name="title" class="form-control"
                       value="<?php echo htmlspecialchars($letter['title'] ?? ''); ?>" required
                       placeholder="e.g. Bank of America Approval">
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" rows="3"
                          placeholder="Brief description of the outcome"><?php echo htmlspecialchars($letter['description'] ?? ''); ?></textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                <div class="form-group">
                    <label for="letter_date">Date</label>
                    <input type="text" id="letter_date" name="letter_date" class="form-control"
                           value="<?php echo htmlspecialchars($letter['letter_date'] ?? ''); ?>"
                           placeholder="e.g. March 2024">
                </div>
                <div class="form-group">
                    <label for="sort_order">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" class="form-control"
                           value="<?php echo (int) ($letter['sort_order'] ?? 0); ?>" min="0">
                </div>
            </div>

            <div class="form-group">
                <label for="letter_file">Letter File (PDF, JPG, PNG)</label>
                <input type="file" id="letter_file" name="letter_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                <?php if ($isEdit && !empty($letter['file_path'])): ?>
                    <p style="font-size: 0.82rem; color: var(--text-light); margin-top: 4px;">
                        Current: <a href="/<?php echo htmlspecialchars($letter['file_path']); ?>" target="_blank"><?php echo htmlspecialchars(basename($letter['file_path'])); ?></a>
                        — Upload a new file to replace.
                    </p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label style="display: flex; align-items: center; gap: 8px; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1"
                           <?php echo (!$isEdit || ($letter['is_active'] ?? 1)) ? 'checked' : ''; ?>>
                    Active (visible on website)
                </label>
            </div>

            <div class="form-actions">
                <a href="letters.php" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary"><?php echo $isEdit ? 'Update' : 'Create'; ?> Letter</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
