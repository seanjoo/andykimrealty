<?php
require_once __DIR__ . '/../config.php';
require_once SHARED_PATH . '/Database.php';
require_once SHARED_PATH . '/Auth.php';
require_once SHARED_PATH . '/CSRF.php';
require_once SHARED_PATH . '/Contact.php';

$db = new Database(DB_HOST, DB_NAME, DB_USER, DB_PASS);
Auth::init();
Auth::check();

$contact = new Contact($db, NOTIFICATION_EMAIL, MAIL_MODE, UPLOAD_DIR . '/email_log.txt');

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::verifyOrDie();

    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);
    $type = $_POST['type'] ?? 'contact';

    if ($action === 'delete' && $id > 0) {
        if ($type === 'contact') {
            $contact->deleteContact($id);
        } elseif ($type === 'buyer') {
            $db->execute("DELETE FROM buyer_inquiries WHERE id = :id", ['id' => $id]);
        } elseif ($type === 'seller') {
            $db->execute("DELETE FROM seller_inquiries WHERE id = :id", ['id' => $id]);
        }
        $_SESSION['flash_message'] = 'Submission deleted successfully.';
        $_SESSION['flash_type'] = 'success';
    } elseif ($action === 'bulk_delete') {
        $ids = $_POST['selected_ids'] ?? [];
        if (!empty($ids)) {
            foreach ($ids as $delId) {
                $delId = (int) $delId;
                if ($delId > 0) {
                    if ($type === 'contact') {
                        $contact->deleteContact($delId);
                    } elseif ($type === 'buyer') {
                        $db->execute("DELETE FROM buyer_inquiries WHERE id = :id", ['id' => $delId]);
                    } elseif ($type === 'seller') {
                        $db->execute("DELETE FROM seller_inquiries WHERE id = :id", ['id' => $delId]);
                    }
                }
            }
            $_SESSION['flash_message'] = count($ids) . ' submission(s) deleted.';
            $_SESSION['flash_type'] = 'success';
        }
    }

    header('Location: contacts.php?tab=' . urlencode($type));
    exit;
}

$activeTab = $_GET['tab'] ?? 'contact';

// Get data for each tab
$page = max(1, (int) ($_GET['page'] ?? 1));
$contacts = $contact->getContacts($page, 20);
$buyers = $contact->getBuyerInquiries($page, 20);
$sellers = $contact->getSellerInquiries($page, 20);

$pageTitle = 'Contact Submissions';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="card">
    <div class="card-body" style="padding-bottom: 0;">
        <div class="tabs">
            <button class="tab-btn <?php echo $activeTab === 'contact' ? 'active' : ''; ?>" onclick="switchTab('contact')">
                Contact Form (<?php echo $contacts['total']; ?>)
            </button>
            <button class="tab-btn <?php echo $activeTab === 'buyer' ? 'active' : ''; ?>" onclick="switchTab('buyer')">
                Buyer Inquiries (<?php echo $buyers['total']; ?>)
            </button>
            <button class="tab-btn <?php echo $activeTab === 'seller' ? 'active' : ''; ?>" onclick="switchTab('seller')">
                Seller Inquiries (<?php echo $sellers['total']; ?>)
            </button>
            <?php if (MAIL_MODE === 'log'): ?>
                <button class="tab-btn <?php echo $activeTab === 'email_log' ? 'active' : ''; ?>" onclick="switchTab('email_log')">
                    Email Log
                </button>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Contact Form Tab -->
<div class="tab-content <?php echo $activeTab === 'contact' ? 'active' : ''; ?>" id="tab-contact">
    <div class="card">
        <div class="card-header">
            <h2>Contact Form Submissions</h2>
        </div>
        <div class="card-body">
            <?php if (empty($contacts['items'])): ?>
                <div class="empty-state"><p>No contact form submissions yet.</p></div>
            <?php else: ?>
                <form method="POST" id="bulkFormContact">
                    <?php echo CSRF::getField(); ?>
                    <input type="hidden" name="action" value="bulk_delete">
                    <input type="hidden" name="type" value="contact">
                    <div style="margin-bottom: 12px;">
                        <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete all selected submissions?');">Delete Selected</button>
                    </div>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th><input type="checkbox" onchange="toggleAll(this, 'contact')"></th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($contacts['items'] as $item): ?>
                                    <tr>
                                        <td><input type="checkbox" name="selected_ids[]" value="<?php echo (int) $item['id']; ?>" class="cb-contact"></td>
                                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                                        <td><?php echo htmlspecialchars($item['email']); ?></td>
                                        <td><?php echo htmlspecialchars($item['phone']); ?></td>
                                        <td><?php echo htmlspecialchars($item['submission_date'] ?? ''); ?></td>
                                        <td>
                                            <div class="actions">
                                                <button type="button" class="btn btn-sm btn-outline" onclick="toggleMessage(this)" data-message="<?php echo htmlspecialchars($item['message']); ?>">View</button>
                                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this submission?');">
                                                    <?php echo CSRF::getField(); ?>
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="type" value="contact">
                                                    <input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="message-row" style="display: none;">
                                        <td colspan="6" style="background: #f8f9fa; padding: 16px;">
                                            <strong>Message:</strong><br>
                                            <?php echo nl2br(htmlspecialchars($item['message'])); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Buyer Inquiries Tab -->
<div class="tab-content <?php echo $activeTab === 'buyer' ? 'active' : ''; ?>" id="tab-buyer">
    <div class="card">
        <div class="card-header">
            <h2>Buyer Inquiries</h2>
        </div>
        <div class="card-body">
            <?php if (empty($buyers['items'])): ?>
                <div class="empty-state"><p>No buyer inquiries yet.</p></div>
            <?php else: ?>
                <form method="POST" id="bulkFormBuyer">
                    <?php echo CSRF::getField(); ?>
                    <input type="hidden" name="action" value="bulk_delete">
                    <input type="hidden" name="type" value="buyer">
                    <div style="margin-bottom: 12px;">
                        <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete all selected inquiries?');">Delete Selected</button>
                    </div>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th><input type="checkbox" onchange="toggleAll(this, 'buyer')"></th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Price Range</th>
                                    <th>Beds/Baths</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($buyers['items'] as $item): ?>
                                    <tr>
                                        <td><input type="checkbox" name="selected_ids[]" value="<?php echo (int) $item['id']; ?>" class="cb-buyer"></td>
                                        <td><?php echo htmlspecialchars($item['buyer_name'] ?? ''); ?></td>
                                        <td><?php echo htmlspecialchars($item['buyer_email'] ?? ''); ?></td>
                                        <td><?php echo htmlspecialchars($item['preferred_location'] ?? ''); ?></td>
                                        <td><?php echo htmlspecialchars($item['budget'] ?? ''); ?></td>
                                        <td><?php echo htmlspecialchars($item['house_type'] ?? ''); ?></td>
                                        <td><?php echo htmlspecialchars($item['submission_date'] ?? ''); ?></td>
                                        <td>
                                            <div class="actions">
                                                <button type="button" class="btn btn-sm btn-outline" onclick="toggleMessage(this)" data-message="<?php echo htmlspecialchars($item['message']); ?>">View</button>
                                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this inquiry?');">
                                                    <?php echo CSRF::getField(); ?>
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="type" value="buyer">
                                                    <input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="message-row" style="display: none;">
                                        <td colspan="8" style="background: #f8f9fa; padding: 16px;">
                                            <strong>Areas:</strong> <?php echo htmlspecialchars($item['areas']); ?><br>
                                            <strong>Pre-Approved:</strong> <?php echo $item['pre_approved'] ? 'Yes' : 'No'; ?><br>
                                            <strong>Message:</strong><br>
                                            <?php echo nl2br(htmlspecialchars($item['message'])); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Seller Inquiries Tab -->
<div class="tab-content <?php echo $activeTab === 'seller' ? 'active' : ''; ?>" id="tab-seller">
    <div class="card">
        <div class="card-header">
            <h2>Seller Inquiries</h2>
        </div>
        <div class="card-body">
            <?php if (empty($sellers['items'])): ?>
                <div class="empty-state"><p>No seller inquiries yet.</p></div>
            <?php else: ?>
                <form method="POST" id="bulkFormSeller">
                    <?php echo CSRF::getField(); ?>
                    <input type="hidden" name="action" value="bulk_delete">
                    <input type="hidden" name="type" value="seller">
                    <div style="margin-bottom: 12px;">
                        <button type="submit" class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete all selected inquiries?');">Delete Selected</button>
                    </div>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th><input type="checkbox" onchange="toggleAll(this, 'seller')"></th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Property Type</th>
                                    <th>Timeframe</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($sellers['items'] as $item): ?>
                                    <tr>
                                        <td><input type="checkbox" name="selected_ids[]" value="<?php echo (int) $item['id']; ?>" class="cb-seller"></td>
                                        <td><?php echo htmlspecialchars($item['name']); ?></td>
                                        <td><?php echo htmlspecialchars($item['email']); ?></td>
                                        <td><?php echo htmlspecialchars($item['phone']); ?></td>
                                        <td><?php echo htmlspecialchars($item['property_type']); ?></td>
                                        <td><?php echo htmlspecialchars($item['timeframe']); ?></td>
                                        <td><?php echo htmlspecialchars($item['submission_date'] ?? ''); ?></td>
                                        <td>
                                            <div class="actions">
                                                <button type="button" class="btn btn-sm btn-outline" onclick="toggleMessage(this)" data-message="<?php echo htmlspecialchars($item['message']); ?>">View</button>
                                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this inquiry?');">
                                                    <?php echo CSRF::getField(); ?>
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="type" value="seller">
                                                    <input type="hidden" name="id" value="<?php echo (int) $item['id']; ?>">
                                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="message-row" style="display: none;">
                                        <td colspan="8" style="background: #f8f9fa; padding: 16px;">
                                            <strong>Property Address:</strong> <?php echo htmlspecialchars($item['property_address'] ?? ''); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php if (MAIL_MODE === 'log'): ?>
<!-- Email Log Tab -->
<div class="tab-content <?php echo $activeTab === 'email_log' ? 'active' : ''; ?>" id="tab-email_log">
    <div class="card">
        <div class="card-header">
            <h2>Email Log</h2>
        </div>
        <div class="card-body">
            <div class="email-log"><?php echo htmlspecialchars($contact->getEmailLog()); ?></div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
function switchTab(tabName) {
    document.querySelectorAll('.tab-btn').forEach(function(btn) { btn.classList.remove('active'); });
    document.querySelectorAll('.tab-content').forEach(function(tc) { tc.classList.remove('active'); });

    event.target.classList.add('active');
    document.getElementById('tab-' + tabName).classList.add('active');

    // Update URL without reload
    var url = new URL(window.location);
    url.searchParams.set('tab', tabName);
    window.history.replaceState({}, '', url);
}

function toggleMessage(btn) {
    var row = btn.closest('tr').nextElementSibling;
    if (row && row.classList.contains('message-row')) {
        row.style.display = row.style.display === 'none' ? '' : 'none';
        btn.textContent = row.style.display === 'none' ? 'View' : 'Hide';
    }
}

function toggleAll(master, type) {
    document.querySelectorAll('.cb-' + type).forEach(function(cb) {
        cb.checked = master.checked;
    });
}
</script>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
