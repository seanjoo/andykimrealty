<?php
require_once __DIR__ . '/../config.php';
require_once SHARED_PATH . '/Database.php';
require_once SHARED_PATH . '/Auth.php';
require_once SHARED_PATH . '/CSRF.php';

$db = new Database(DB_HOST, DB_NAME, DB_USER, DB_PASS);
Auth::init();
Auth::check();

$flashMessage = '';
$flashType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::verifyOrDie();
    $action = $_POST['form_action'] ?? '';

    if ($action === 'change_password') {
        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            $flashMessage = 'All fields are required.';
            $flashType = 'error';
        } elseif ($newPassword !== $confirmPassword) {
            $flashMessage = 'New passwords do not match.';
            $flashType = 'error';
        } elseif (strlen($newPassword) < 8) {
            $flashMessage = 'New password must be at least 8 characters.';
            $flashType = 'error';
        } else {
            $adminId = (int) ($_SESSION['admin_id'] ?? 0);
            if (Auth::changePassword($db, $adminId, $currentPassword, $newPassword)) {
                $flashMessage = 'Password changed successfully.';
                $flashType = 'success';
            } else {
                $flashMessage = 'Current password is incorrect.';
                $flashType = 'error';
            }
        }
    } elseif ($action === 'update_settings') {
        $email = trim($_POST['notification_email'] ?? '');
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $flashMessage = 'Please enter a valid email address.';
            $flashType = 'error';
        } else {
            $db->execute(
                "UPDATE site_settings SET setting_value = :val WHERE setting_key = 'notification_email'",
                ['val' => $email]
            );
            $flashMessage = 'Settings updated successfully.';
            $flashType = 'success';
        }
    }
}

// Load current notification email from DB
$currentEmail = $db->fetch(
    "SELECT setting_value FROM site_settings WHERE setting_key = 'notification_email'"
);
$notificationEmail = $currentEmail ? $currentEmail['setting_value'] : NOTIFICATION_EMAIL;

$pageTitle = 'Settings';
require_once __DIR__ . '/includes/admin_header.php';
?>

<?php if ($flashMessage): ?>
    <div class="alert alert-<?php echo $flashType === 'success' ? 'success' : 'danger'; ?>" style="margin-bottom: 20px; padding: 12px 16px; border-radius: 8px; background: <?php echo $flashType === 'success' ? '#d4edda' : '#f8d7da'; ?>; color: <?php echo $flashType === 'success' ? '#155724' : '#721c24'; ?>;">
        <?php echo htmlspecialchars($flashMessage); ?>
    </div>
<?php endif; ?>

<!-- Notification Settings -->
<div class="card" style="max-width: 600px; margin-bottom: 24px;">
    <div class="card-header">
        <h2>Notification Settings</h2>
    </div>
    <div class="card-body">
        <form method="POST">
            <?php echo CSRF::getField(); ?>
            <input type="hidden" name="form_action" value="update_settings">

            <div class="form-group">
                <label for="notification_email">Contact Form Notification Email</label>
                <input type="email" id="notification_email" name="notification_email" class="form-control"
                       value="<?php echo htmlspecialchars($notificationEmail); ?>" required>
                <p style="font-size: 0.8rem; color: var(--text-light); margin-top: 4px;">
                    All contact form submissions, buyer inquiries, and seller inquiries will be sent to this email address.
                </p>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Save Settings</button>
            </div>
        </form>
    </div>
</div>

<!-- Change Password -->
<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h2>Change Password</h2>
    </div>
    <div class="card-body">
        <form method="POST">
            <?php echo CSRF::getField(); ?>
            <input type="hidden" name="form_action" value="change_password">

            <div class="form-group">
                <label for="current_password">Current Password</label>
                <input type="password" id="current_password" name="current_password" class="form-control" required>
            </div>

            <div class="form-group">
                <label for="new_password">New Password</label>
                <input type="password" id="new_password" name="new_password" class="form-control"
                       minlength="8" required>
                <p style="font-size: 0.8rem; color: var(--text-light); margin-top: 4px;">Minimum 8 characters.</p>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm New Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control"
                       minlength="8" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Password</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
