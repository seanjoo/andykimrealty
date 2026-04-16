<?php
require_once __DIR__ . '/../config.php';
require_once SHARED_PATH . '/Database.php';
require_once SHARED_PATH . '/Auth.php';
require_once SHARED_PATH . '/Blog.php';
require_once SHARED_PATH . '/Property.php';
require_once SHARED_PATH . '/Contact.php';
require_once SHARED_PATH . '/Newsletter.php';

$db = new Database(DB_HOST, DB_NAME, DB_USER, DB_PASS);
Auth::init();
Auth::check();

$blog = new Blog($db);
$property = new Property($db);
$contact = new Contact($db, NOTIFICATION_EMAIL, MAIL_MODE, UPLOAD_DIR . '/email_log.txt');
$newsletter = new Newsletter($db);

$allPostsCount = $db->fetch("SELECT COUNT(*) as total FROM blogs");
$totalPosts = (int) ($allPostsCount['total'] ?? 0);

$propertyData = $property->getAll(1, 1);
$totalProperties = $propertyData['total'];

$contactData = $contact->getContacts(1, 1);
$totalContacts = $contactData['total'];

$newsletterData = $newsletter->getAll(1, 1);
$totalSubscribers = $newsletterData['total'];

$recentContacts = $contact->getContacts(1, 5);

$pageTitle = 'Dashboard';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon blue">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
        </div>
        <div class="stat-info">
            <h3><?php echo $totalPosts; ?></h3>
            <p>Blog Posts</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon green">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
        </div>
        <div class="stat-info">
            <h3><?php echo $totalProperties; ?></h3>
            <p>Properties</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon orange">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
        </div>
        <div class="stat-info">
            <h3><?php echo $totalContacts; ?></h3>
            <p>Contact Submissions</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon purple">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div class="stat-info">
            <h3><?php echo $totalSubscribers; ?></h3>
            <p>Newsletter Subscribers</p>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="card">
    <div class="card-header">
        <h2>Quick Actions</h2>
    </div>
    <div class="card-body">
        <div class="quick-links">
            <a href="post-edit.php" class="btn btn-primary">+ New Blog Post</a>
            <a href="property-edit.php" class="btn btn-secondary">+ New Property</a>
            <a href="contacts.php" class="btn btn-outline">View Contacts</a>
            <a href="newsletter.php" class="btn btn-outline">View Subscribers</a>
        </div>
    </div>
</div>

<!-- Recent Contact Submissions -->
<div class="card">
    <div class="card-header">
        <h2>Recent Contact Submissions</h2>
        <a href="contacts.php" class="btn btn-sm btn-outline">View All</a>
    </div>
    <div class="card-body">
        <?php if (empty($recentContacts['items'])): ?>
            <div class="empty-state">
                <p>No contact submissions yet.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentContacts['items'] as $c): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($c['name']); ?></td>
                                <td><?php echo htmlspecialchars($c['email']); ?></td>
                                <td><?php echo htmlspecialchars($c['phone']); ?></td>
                                <td><?php echo htmlspecialchars($c['submission_date'] ?? ''); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php if (MAIL_MODE === 'log'): ?>
<!-- Email Log -->
<div class="card">
    <div class="card-header">
        <h2>Email Log</h2>
    </div>
    <div class="card-body">
        <div class="email-log"><?php echo htmlspecialchars($contact->getEmailLog()); ?></div>
    </div>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
