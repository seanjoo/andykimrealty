<?php
require_once __DIR__ . '/../config.php';
require_once SHARED_PATH . '/Database.php';
require_once SHARED_PATH . '/Auth.php';
require_once SHARED_PATH . '/CSRF.php';
require_once SHARED_PATH . '/Property.php';
require_once SHARED_PATH . '/Upload.php';

$db = new Database(DB_HOST, DB_NAME, DB_USER, DB_PASS);
Auth::init();
Auth::check();

$property = new Property($db);

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::verifyOrDie();

    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'delete' && $id > 0) {
        $property->delete($id);
        $_SESSION['flash_message'] = 'Property deleted successfully.';
        $_SESSION['flash_type'] = 'success';
    } elseif ($action === 'toggle_featured' && $id > 0) {
        $prop = $property->getById($id);
        if ($prop) {
            $newFeatured = ($prop['is_featured'] ?? 0) ? 0 : 1;
            $property->update($id, ['is_featured' => $newFeatured]);
            $_SESSION['flash_message'] = $newFeatured ? 'Property marked as featured.' : 'Property removed from featured.';
            $_SESSION['flash_type'] = 'success';
        }
    }

    header('Location: properties.php');
    exit;
}

// Pagination
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 15;
$result = $property->getAll($page, $perPage);
$properties = $result['properties'];
$totalPages = $result['pages'];
$totalProperties = $result['total'];

$pageTitle = 'Properties';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="card">
    <div class="card-header">
        <h2>All Properties (<?php echo $totalProperties; ?>)</h2>
        <a href="property-edit.php" class="btn btn-primary">+ Add New Property</a>
    </div>
    <div class="card-body">
        <?php if (empty($properties)): ?>
            <div class="empty-state">
                <p>No properties found.</p>
                <a href="property-edit.php" class="btn btn-primary">Add Your First Property</a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Price</th>
                            <th>Beds/Baths</th>
                            <th>Status</th>
                            <th>Featured</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($properties as $prop): ?>
                            <tr>
                                <td><?php echo (int) $prop['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($prop['title']); ?></strong></td>
                                <td>$<?php echo number_format((float) $prop['price']); ?></td>
                                <td><?php echo (int) $prop['beds']; ?> / <?php echo number_format((float) $prop['baths'], 1); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo htmlspecialchars($prop['status']); ?>">
                                        <?php echo htmlspecialchars(str_replace('_', ' ', $prop['status'])); ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" style="display:inline;">
                                        <?php echo CSRF::getField(); ?>
                                        <input type="hidden" name="action" value="toggle_featured">
                                        <input type="hidden" name="id" value="<?php echo (int) $prop['id']; ?>">
                                        <button type="submit" class="btn btn-sm <?php echo ($prop['is_featured'] ?? 0) ? 'btn-primary' : 'btn-outline'; ?>" title="Toggle featured">
                                            <?php echo ($prop['is_featured'] ?? 0) ? 'Featured' : 'No'; ?>
                                        </button>
                                    </form>
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="property-edit.php?id=<?php echo (int) $prop['id']; ?>" class="btn btn-sm btn-outline">Edit</a>
                                        <form method="POST" style="display:inline;"
                                              onsubmit="return confirm('Are you sure you want to delete this property?');">
                                            <?php echo CSRF::getField(); ?>
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?php echo (int) $prop['id']; ?>">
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
                            <a href="properties.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                        <?php endif; ?>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
