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
$prop = null;
$isEdit = false;

// Load existing property if editing
if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $prop = $property->getById($id);
    if (!$prop) {
        $_SESSION['flash_message'] = 'Property not found.';
        $_SESSION['flash_type'] = 'error';
        header('Location: properties.php');
        exit;
    }
    $isEdit = true;
}

// Handle gallery image deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete_gallery_image') {
    CSRF::verifyOrDie();
    $imageId = (int) ($_POST['image_id'] ?? 0);
    if ($imageId > 0) {
        $property->deleteImage($imageId);
        $_SESSION['flash_message'] = 'Gallery image removed.';
        $_SESSION['flash_type'] = 'success';
    }
    header('Location: property-edit.php?id=' . ($prop['id'] ?? 0));
    exit;
}

// Handle main form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') !== 'delete_gallery_image') {
    CSRF::verifyOrDie();

    $data = [
        'title'       => trim($_POST['title'] ?? ''),
        'price'       => (float) ($_POST['price'] ?? 0),
        'beds'        => (int) ($_POST['beds'] ?? 0),
        'baths'       => (float) ($_POST['baths'] ?? 0),
        'sqft'        => (int) ($_POST['sqft'] ?? 0),
        'description' => $_POST['description'] ?? '',
        'features'    => trim($_POST['features'] ?? ''),
        'address'     => trim($_POST['address'] ?? ''),
        'city'        => trim($_POST['city'] ?? ''),
        'state'       => trim($_POST['state'] ?? ''),
        'zip_code'    => trim($_POST['zip_code'] ?? ''),
        'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
        'status'      => $_POST['status'] ?? 'active',
    ];

    if ($data['title'] === '') {
        $_SESSION['flash_message'] = 'Title is required.';
        $_SESSION['flash_type'] = 'error';
    } else {
        // Handle main image upload
        if (!empty($_FILES['image']['tmp_name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            try {
                $uploadDir = UPLOAD_DIR . '/properties';
                $filename = Upload::handleImage($_FILES['image'], $uploadDir);
                $data['image'] = 'uploads/properties/' . $filename;

                if ($isEdit && !empty($prop['image'])) {
                    Upload::deleteImage(Upload::getUploadPath(basename($prop['image']), 'properties'));
                }
            } catch (RuntimeException $e) {
                $_SESSION['flash_message'] = 'Image upload failed: ' . $e->getMessage();
                $_SESSION['flash_type'] = 'error';
                header('Location: property-edit.php' . ($isEdit ? '?id=' . $prop['id'] : ''));
                exit;
            }
        }

        if ($isEdit) {
            $property->update((int) $prop['id'], $data);
            $propertyId = (int) $prop['id'];
            $_SESSION['flash_message'] = 'Property updated successfully.';
        } else {
            $propertyId = (int) $property->create($data);
            $_SESSION['flash_message'] = 'Property created successfully.';
        }

        // Handle gallery image uploads
        if (!empty($_FILES['gallery_images']['tmp_name'][0])) {
            $uploadDir = UPLOAD_DIR . '/properties';
            $existingImages = $property->getImages($propertyId);
            $sortOrder = count($existingImages);

            foreach ($_FILES['gallery_images']['tmp_name'] as $index => $tmpName) {
                if ($_FILES['gallery_images']['error'][$index] === UPLOAD_ERR_OK) {
                    $galleryFile = [
                        'tmp_name' => $tmpName,
                        'name'     => $_FILES['gallery_images']['name'][$index],
                        'size'     => $_FILES['gallery_images']['size'][$index],
                        'error'    => $_FILES['gallery_images']['error'][$index],
                    ];
                    try {
                        $galleryFilename = Upload::handleImage($galleryFile, $uploadDir);
                        $property->addImage($propertyId, 'uploads/properties/' . $galleryFilename, $sortOrder);
                        $sortOrder++;
                    } catch (RuntimeException $e) {
                        // Skip failed gallery uploads silently
                    }
                }
            }
        }

        $_SESSION['flash_type'] = 'success';
        header('Location: properties.php');
        exit;
    }
}

$pageTitle = $isEdit ? 'Edit Property' : 'New Property';
require_once __DIR__ . '/includes/admin_header.php';
?>

<div class="card">
    <div class="card-header">
        <h2><?php echo $isEdit ? 'Edit Property' : 'Create New Property'; ?></h2>
        <a href="properties.php" class="btn btn-sm btn-outline">Back to Properties</a>
    </div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <?php echo CSRF::getField(); ?>

            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" id="title" name="title" class="form-control"
                       value="<?php echo htmlspecialchars($prop['title'] ?? ''); ?>" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="price">Price ($)</label>
                    <input type="number" id="price" name="price" class="form-control" step="0.01"
                           value="<?php echo htmlspecialchars((string) ($prop['price'] ?? '')); ?>">
                </div>
                <div class="form-group">
                    <label for="beds">Bedrooms</label>
                    <input type="number" id="beds" name="beds" class="form-control"
                           value="<?php echo (int) ($prop['beds'] ?? 0); ?>">
                </div>
                <div class="form-group">
                    <label for="baths">Bathrooms</label>
                    <input type="number" id="baths" name="baths" class="form-control"
                           value="<?php echo number_format((float) ($prop['baths'] ?? 0), 1); ?>">
                </div>
                <div class="form-group">
                    <label for="sqft">Sq Ft</label>
                    <input type="number" id="sqft" name="sqft" class="form-control"
                           value="<?php echo (int) ($prop['sqft'] ?? 0); ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" class="form-control" rows="6"><?php echo htmlspecialchars($prop['description'] ?? ''); ?></textarea>
            </div>

            <div class="form-group">
                <label for="features">Features <span style="font-weight:normal;color:#888;font-size:0.85em;">(separate with commas)</span></label>
                <input type="text" id="features" name="features" class="form-control"
                       value="<?php echo htmlspecialchars($prop['features'] ?? ''); ?>"
                       placeholder="e.g. Garage, Fireplace, Pool, Hardwood Floors, Updated Kitchen">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" class="form-control"
                           value="<?php echo htmlspecialchars($prop['address'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="city">City</label>
                    <input type="text" id="city" name="city" class="form-control"
                           value="<?php echo htmlspecialchars($prop['city'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="state">State</label>
                    <input type="text" id="state" name="state" class="form-control"
                           value="<?php echo htmlspecialchars($prop['state'] ?? ''); ?>">
                </div>
                <div class="form-group">
                    <label for="zip_code">ZIP Code</label>
                    <input type="text" id="zip_code" name="zip_code" class="form-control"
                           value="<?php echo htmlspecialchars($prop['zip_code'] ?? ''); ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value="active" <?php echo ($prop['status'] ?? 'active') === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="sold" <?php echo ($prop['status'] ?? '') === 'sold' ? 'selected' : ''; ?>>Sold</option>
                        <option value="under_contract" <?php echo ($prop['status'] ?? '') === 'under_contract' ? 'selected' : ''; ?>>Under Contract</option>
                    </select>
                </div>
                <div class="form-group" style="display: flex; align-items: flex-end;">
                    <div class="form-check">
                        <input type="checkbox" id="is_featured" name="is_featured" value="1"
                               <?php echo !empty($prop['is_featured']) ? 'checked' : ''; ?>>
                        <label for="is_featured">Featured Property</label>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="image">Main Image</label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*">
                <?php if ($isEdit && !empty($prop['image'])): ?>
                    <div class="image-preview">
                        <p style="font-size: 0.82rem; color: var(--text-light); margin: 8px 0 4px;">Current image:</p>
                        <img src="../<?php echo htmlspecialchars($prop['image']); ?>" alt="Current image">
                    </div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="gallery_images">Gallery Images</label>
                <input type="file" id="gallery_images" name="gallery_images[]" class="form-control" accept="image/*" multiple>
                <p style="font-size: 0.82rem; color: var(--text-light); margin-top: 4px;">You can select multiple images at once.</p>
            </div>

            <?php if ($isEdit && !empty($prop['images'])): ?>
                <div class="form-group">
                    <label>Current Gallery Images</label>
                    <div class="gallery-grid">
                        <?php foreach ($prop['images'] as $img): ?>
                            <div class="gallery-item">
                                <img src="../<?php echo htmlspecialchars($img['image_path']); ?>" alt="Gallery image">
                                <div class="gallery-actions">
                                    <button type="button" title="Remove image" onclick="deleteGalleryImage(<?php echo (int) $img['id']; ?>, this)">&times;</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <?php echo $isEdit ? 'Update Property' : 'Create Property'; ?>
                </button>
                <a href="properties.php" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php if ($isEdit): ?>
<form id="deleteGalleryForm" method="POST" style="display:none;">
    <?php echo CSRF::getField(); ?>
    <input type="hidden" name="action" value="delete_gallery_image">
    <input type="hidden" name="image_id" id="deleteImageId" value="">
</form>
<script>
function deleteGalleryImage(imageId, btn) {
    if (!confirm('Remove this gallery image?')) return;
    document.getElementById('deleteImageId').value = imageId;
    document.getElementById('deleteGalleryForm').submit();
}
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/includes/admin_footer.php'; ?>
