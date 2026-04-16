<?php
require_once __DIR__ . '/includes/header.php';

$propId = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;
$prop = $propId > 0 ? $property->getById($propId) : false;

if (!$prop) {
    http_response_code(404);
    ?>
    <style>
        .error-page { padding: 200px 0 100px; text-align: center; }
        .error-page h1 { font-size: 80px; color: var(--primary-color); margin-bottom: 10px; }
        .error-page h2 { font-size: 28px; color: var(--primary-color); margin-bottom: 15px; }
        .error-page p { color: #666; font-size: 16px; margin-bottom: 30px; }
    </style>
    <section class="error-page">
        <h1>404</h1>
        <h2>Property Not Found</h2>
        <p>The property you're looking for doesn't exist or has been removed.</p>
        <a href="index.php" class="btn-green">Back to Home</a>
    </section>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = htmlspecialchars($prop['title']) . ' | Property Details';

// Build images array
$propertyImages = [];
if (!empty($prop['image'])) {
    $propertyImages[] = $prop['image'];
}
if (!empty($prop['images'])) {
    foreach ($prop['images'] as $img) {
        $propertyImages[] = $img['image_path'];
    }
}
if (empty($propertyImages)) {
    $propertyImages = ['property1.jpg'];
}

// Build location string
$locationParts = [];
if (!empty($prop['address'])) $locationParts[] = $prop['address'];
if (!empty($prop['city'])) $locationParts[] = $prop['city'];
if (!empty($prop['state'])) $locationParts[] = $prop['state'];
if (!empty($prop['zip_code'])) $locationParts[] = $prop['zip_code'];
$locationStr = implode(', ', $locationParts);

// Split features
$features = [];
if (!empty($prop['features'])) {
    $features = array_map('trim', explode(',', $prop['features']));
    $features = array_filter($features);
}
?>

<style>
/* ============================================================
   Property Details Page Styles
   ============================================================ */

/* --- Property Status Overlay --- */
.property-status-overlay {
    position: absolute;
    top: 0; right: 0;
    overflow: hidden;
    width: 200px; height: 200px;
    z-index: 5;
    pointer-events: none;
}
.property-status-overlay span {
    position: absolute;
    display: block;
    width: 300px;
    padding: 14px 0;
    background: #e74c3c;
    color: #fff;
    font-size: 18px;
    font-weight: 800;
    text-transform: uppercase;
    text-align: center;
    letter-spacing: 2px;
    right: -65px;
    top: 40px;
    transform: rotate(45deg);
    box-shadow: 0 4px 15px rgba(0,0,0,0.3);
    text-shadow: 0 1px 3px rgba(0,0,0,0.3);
}
.property-status-overlay.under-contract span {
    background: #f39c12;
    font-size: 14px;
    letter-spacing: 1px;
}

/* --- Hero Gallery --- */
.pd-hero {
    position: relative;
    width: 100%;
    height: 500px;
    background: #000;
    overflow: hidden;
    margin-top: 80px; /* offset for fixed navbar */
}
.pd-hero-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    cursor: pointer;
    transition: opacity 0.3s;
}
.pd-hero-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 100%;
    display: flex;
    justify-content: space-between;
    padding: 0 20px;
    z-index: 10;
    pointer-events: none;
}
.pd-hero-nav button {
    pointer-events: auto;
    background: rgba(255,255,255,0.85);
    color: #333;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    border: none;
    font-size: 18px;
    transition: all 0.3s;
    box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}
.pd-hero-nav button:hover {
    background: #fff;
    transform: scale(1.1);
}
.pd-view-all {
    position: absolute;
    bottom: 20px;
    left: 20px;
    background: rgba(0,0,0,0.65);
    color: #fff;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: none;
    z-index: 10;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: background 0.3s;
    font-family: 'Poppins', sans-serif;
}
.pd-view-all:hover {
    background: rgba(0,0,0,0.85);
}
.pd-image-counter {
    position: absolute;
    bottom: 20px;
    right: 20px;
    background: rgba(0,0,0,0.65);
    color: #fff;
    padding: 6px 16px;
    border-radius: 30px;
    font-size: 13px;
    z-index: 10;
    font-family: 'Poppins', sans-serif;
}

/* --- Thumbnails --- */
.pd-thumbnails {
    background: #f5f7fa;
    padding: 15px 0;
}
.pd-thumb-grid {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    padding: 0 20px;
    max-width: 1200px;
    margin: 0 auto;
}
.pd-thumb-grid::-webkit-scrollbar {
    height: 4px;
}
.pd-thumb-grid::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 4px;
}
.pd-thumb-item {
    width: 100px;
    height: 75px;
    border-radius: 8px;
    overflow: hidden;
    cursor: pointer;
    border: 3px solid transparent;
    transition: all 0.3s;
    flex-shrink: 0;
}
.pd-thumb-item.active {
    border-color: #27AE60;
}
.pd-thumb-item:hover {
    transform: translateY(-3px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}
.pd-thumb-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

/* --- Fullscreen Gallery / Lightbox --- */
.pd-lightbox {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.95);
    z-index: 9999;
    align-items: center;
    justify-content: center;
}
.pd-lightbox.active {
    display: flex;
}
.pd-lightbox img {
    max-width: 90%;
    max-height: 85%;
    object-fit: contain;
    border-radius: 4px;
}
.pd-lightbox-close {
    position: absolute;
    top: 20px;
    right: 25px;
    background: rgba(255,255,255,0.85);
    color: #333;
    width: 45px;
    height: 45px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 20px;
    border: none;
    z-index: 10001;
    transition: all 0.3s;
}
.pd-lightbox-close:hover {
    background: #fff;
    transform: scale(1.1);
}
.pd-lightbox-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 100%;
    display: flex;
    justify-content: space-between;
    padding: 0 30px;
    z-index: 10001;
    pointer-events: none;
}
.pd-lightbox-nav button {
    pointer-events: auto;
    background: rgba(255,255,255,0.85);
    color: #333;
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    border: none;
    font-size: 20px;
    transition: all 0.3s;
}
.pd-lightbox-nav button:hover {
    background: #fff;
    transform: scale(1.1);
}
.pd-lightbox-counter {
    position: absolute;
    bottom: 25px;
    left: 50%;
    transform: translateX(-50%);
    color: #fff;
    font-size: 15px;
    font-family: 'Poppins', sans-serif;
    background: rgba(0,0,0,0.5);
    padding: 6px 18px;
    border-radius: 20px;
}

/* --- Property Info Section --- */
.pd-info-section {
    padding: 40px 0 60px;
    background: #f5f7fa;
}
.pd-info-header {
    margin-bottom: 25px;
}
.pd-info-header h1 {
    font-size: 28px;
    font-weight: 700;
    color: #2c3e50;
    margin-bottom: 8px;
    line-height: 1.3;
}
.pd-location {
    font-size: 15px;
    color: #666;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 15px;
}
.pd-location i {
    color: #27AE60;
}
.pd-price-row {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 20px;
}
.pd-price {
    font-size: 32px;
    font-weight: 700;
    color: #27AE60;
    font-family: 'Poppins', sans-serif;
}
.pd-featured-badge {
    display: inline-block;
    background: #27AE60;
    color: #fff;
    font-size: 12px;
    font-weight: 600;
    padding: 4px 14px;
    border-radius: 20px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.pd-divider {
    border: none;
    border-top: 1px solid #e0e0e0;
    margin: 0 0 20px 0;
}

/* --- Specs Bar --- */
.pd-specs-bar {
    display: flex;
    gap: 30px;
    padding: 20px 0;
    margin-bottom: 30px;
    flex-wrap: wrap;
}
.pd-spec {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 16px;
    font-weight: 500;
    color: #2c3e50;
}
.pd-spec i {
    font-size: 20px;
    color: #27AE60;
    width: 24px;
    text-align: center;
}

/* --- Two Column Grid --- */
.pd-grid {
    display: grid;
    grid-template-columns: 1fr 380px;
    gap: 40px;
    align-items: start;
}

/* --- Left Column Cards --- */
.pd-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    padding: 30px;
    margin-bottom: 25px;
}
.pd-card h2 {
    font-size: 22px;
    color: #2c3e50;
    margin-bottom: 15px;
    font-weight: 600;
}
.pd-card p {
    font-size: 15px;
    line-height: 1.8;
    color: #555;
}

/* --- Features List --- */
.pd-features-list {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
    list-style: none;
    padding: 0;
    margin: 0;
}
.pd-features-list li {
    padding: 8px 0;
    font-size: 14px;
    color: #555;
    display: flex;
    align-items: center;
    gap: 10px;
}
.pd-features-list li i {
    color: #27AE60;
    font-size: 14px;
    width: 18px;
    text-align: center;
}

/* --- Map --- */
.pd-map-container {
    width: 100%;
    height: 350px;
    border-radius: 10px;
    margin-top: 15px;
    overflow: hidden;
}

/* --- Sidebar Contact Card --- */
.pd-sidebar {
    position: sticky;
    top: 100px;
}
.pd-contact-card {
    background: #fff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
}
.pd-agent-box {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}
.pd-agent-avatar {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid #27AE60;
    flex-shrink: 0;
}
.pd-agent-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.pd-agent-info h4 {
    font-size: 18px;
    color: #2c3e50;
    margin: 0 0 3px 0;
    font-weight: 600;
}
.pd-agent-info .pd-agent-role {
    font-size: 13px;
    color: #888;
    margin: 0 0 5px 0;
}
.pd-agent-info .pd-agent-phone {
    font-size: 14px;
    color: #555;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 6px;
}
.pd-agent-info .pd-agent-phone i {
    color: #27AE60;
    font-size: 13px;
}
.pd-contact-card h3 {
    font-size: 19px;
    color: #2c3e50;
    margin-bottom: 20px;
    font-weight: 600;
}
.pd-contact-card .pd-form-group {
    margin-bottom: 18px;
}
.pd-contact-card .pd-form-group input,
.pd-contact-card .pd-form-group textarea {
    width: 100%;
    padding: 12px 0;
    border: none;
    border-bottom: 1px solid rgba(0,0,0,0.1);
    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    outline: none;
    background: transparent;
    transition: border-color 0.3s;
    color: #333;
}
.pd-contact-card .pd-form-group input::placeholder,
.pd-contact-card .pd-form-group textarea::placeholder {
    color: #aaa;
}
.pd-contact-card .pd-form-group input:focus,
.pd-contact-card .pd-form-group textarea:focus {
    border-bottom-color: #4a6cf7;
}
.pd-contact-card .pd-form-group textarea {
    resize: vertical;
    min-height: 80px;
}

/* --- Send Message Button --- */
.property-submit-btn {
    width: 100%;
    padding: 14px;
    background: #4a6cf7;
    color: #fff;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-family: 'Poppins', sans-serif;
}
.property-submit-btn:hover {
    background: #3a5ce5;
}

/* --- Responsive --- */
@media (max-width: 992px) {
    .pd-grid {
        grid-template-columns: 1fr;
    }
    .pd-sidebar {
        position: static;
    }
}
@media (max-width: 768px) {
    .pd-hero {
        height: 350px;
    }
    .pd-info-header h1 {
        font-size: 22px;
    }
    .pd-price {
        font-size: 26px;
    }
    .pd-features-list {
        grid-template-columns: 1fr;
    }
    .pd-specs-bar {
        gap: 20px;
    }
    .pd-grid {
        gap: 25px;
    }
}
</style>

<!-- ============================================================
     Hero Image Gallery
     ============================================================ -->
<div class="pd-hero">
    <img src="<?php echo htmlspecialchars($propertyImages[0]); ?>" id="pdMainImage" class="pd-hero-img" alt="<?php echo htmlspecialchars($prop['title']); ?>">

    <?php if (isset($prop['status']) && $prop['status'] === 'sold'): ?>
        <div class="property-status-overlay"><span>SOLD</span></div>
    <?php elseif (isset($prop['status']) && $prop['status'] === 'under_contract'): ?>
        <div class="property-status-overlay under-contract"><span>Under Contract</span></div>
    <?php endif; ?>

    <?php if (count($propertyImages) > 1): ?>
    <div class="pd-hero-nav">
        <button onclick="pdPrevImage()" aria-label="Previous image"><i class="fas fa-chevron-left"></i></button>
        <button onclick="pdNextImage()" aria-label="Next image"><i class="fas fa-chevron-right"></i></button>
    </div>
    <?php endif; ?>

    <button class="pd-view-all" onclick="pdOpenLightbox()">
        <i class="fas fa-images"></i> View All Photos
    </button>

    <div class="pd-image-counter">
        <span id="pdCurrentIdx">1</span> / <?php echo count($propertyImages); ?>
    </div>
</div>

<!-- Thumbnails -->
<?php if (count($propertyImages) >= 1): ?>
<div class="pd-thumbnails">
    <div class="pd-thumb-grid">
        <?php foreach ($propertyImages as $index => $image): ?>
            <div class="pd-thumb-item <?php echo $index === 0 ? 'active' : ''; ?>"
                 onclick="pdSelectThumb(<?php echo $index; ?>, this)">
                <img src="<?php echo htmlspecialchars($image); ?>" alt="Property Image <?php echo $index + 1; ?>">
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<!-- Fullscreen Lightbox -->
<div class="pd-lightbox" id="pdLightbox">
    <button class="pd-lightbox-close" onclick="pdCloseLightbox()" aria-label="Close gallery"><i class="fas fa-times"></i></button>
    <img src="" id="pdLightboxImg" alt="Property Image">
    <div class="pd-lightbox-nav">
        <button onclick="pdLightboxPrev()" aria-label="Previous image"><i class="fas fa-chevron-left"></i></button>
        <button onclick="pdLightboxNext()" aria-label="Next image"><i class="fas fa-chevron-right"></i></button>
    </div>
    <div class="pd-lightbox-counter">
        <span id="pdLightboxIdx">1</span> / <?php echo count($propertyImages); ?>
    </div>
</div>

<!-- ============================================================
     Property Info Section
     ============================================================ -->
<section class="pd-info-section">
    <div class="container">
        <!-- Title, Address, Price -->
        <div class="pd-info-header">
            <h1><?php echo htmlspecialchars($prop['title']); ?></h1>

            <?php if (!empty($locationStr)): ?>
                <div class="pd-location">
                    <i class="fas fa-map-marker-alt"></i>
                    <?php echo htmlspecialchars($locationStr); ?>
                </div>
            <?php endif; ?>

            <div class="pd-price-row">
                <span class="pd-price">$<?php echo number_format((float)$prop['price']); ?></span>
                <?php if (!empty($prop['is_featured']) && $prop['is_featured'] == 1): ?>
                    <span class="pd-featured-badge">Featured</span>
                <?php endif; ?>
            </div>

            <hr class="pd-divider">
        </div>

        <!-- Specs Bar -->
        <div class="pd-specs-bar">
            <div class="pd-spec">
                <i class="fas fa-bed"></i>
                <span><?php echo (int)$prop['beds']; ?> Beds</span>
            </div>
            <div class="pd-spec">
                <i class="fas fa-bath"></i>
                <span><?php echo number_format((float)$prop['baths'], 1); ?> Baths</span>
            </div>
            <?php if (!empty($prop['sqft'])): ?>
            <div class="pd-spec">
                <i class="fas fa-vector-square"></i>
                <span><?php echo number_format((int)$prop['sqft']); ?> Sqft</span>
            </div>
            <?php endif; ?>
            <?php if (!empty($prop['property_type'])): ?>
            <div class="pd-spec">
                <i class="fas fa-home"></i>
                <span><?php echo htmlspecialchars($prop['property_type']); ?></span>
            </div>
            <?php endif; ?>
        </div>

        <!-- Two-Column Layout -->
        <div class="pd-grid">
            <!-- Left Column -->
            <div>
                <!-- Description -->
                <div class="pd-card">
                    <h2>Description</h2>
                    <?php if (!empty($prop['description'])): ?>
                        <p><?php echo nl2br(htmlspecialchars($prop['description'])); ?></p>
                    <?php else: ?>
                        <p>This beautiful property offers comfortable living in a prime location. Contact us for more details.</p>
                    <?php endif; ?>
                </div>

                <!-- Features -->
                <?php if (!empty($features)): ?>
                <div class="pd-card">
                    <h2>Features</h2>
                    <ul class="pd-features-list">
                        <?php foreach ($features as $feature): ?>
                            <li><i class="fas fa-check"></i> <?php echo htmlspecialchars($feature); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>

                <!-- Address -->
                <?php if (!empty($locationStr)): ?>
                <div class="pd-card">
                    <h2>Address</h2>
                    <p>
                        <?php if (!empty($prop['address'])): ?><?php echo htmlspecialchars($prop['address']); ?><br><?php endif; ?>
                        <?php if (!empty($prop['city']) || !empty($prop['state']) || !empty($prop['zip_code'])): ?>
                            <?php echo htmlspecialchars(trim(($prop['city'] ?? '') . ', ' . ($prop['state'] ?? '') . ' ' . ($prop['zip_code'] ?? ''), ', ')); ?>
                        <?php endif; ?>
                    </p>
                </div>
                <?php endif; ?>

                <!-- Map -->
                <?php if (!empty($prop['latitude']) && !empty($prop['longitude'])): ?>
                <div class="pd-card">
                    <h2>Location</h2>
                    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
                    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
                    <div id="pd-map" class="pd-map-container"></div>
                    <script>
                    (function() {
                        var lat = <?php echo (float)$prop['latitude']; ?>;
                        var lng = <?php echo (float)$prop['longitude']; ?>;
                        var map = L.map('pd-map').setView([lat, lng], 15);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; OpenStreetMap contributors',
                            maxZoom: 18
                        }).addTo(map);
                        var greenIcon = L.icon({
                            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-green.png',
                            shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
                            iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
                        });
                        var addr = <?php echo json_encode($locationStr); ?>;
                        var directionsUrl = 'https://www.google.com/maps/dir/?api=1&destination=' + encodeURIComponent(addr);
                        var popupHtml = '<strong><?php echo htmlspecialchars($prop['title'], ENT_QUOTES); ?></strong><br>' +
                            '<span style="color:#555;font-size:13px;"><?php echo htmlspecialchars($locationStr, ENT_QUOTES); ?></span><br>' +
                            '<a href="' + directionsUrl + '" target="_blank" style="color:#27AE60;font-weight:600;font-size:13px;text-decoration:none;">' +
                            '<i class="fas fa-directions"></i> Get Directions</a>';
                        L.marker([lat, lng], {icon: greenIcon}).addTo(map).bindPopup(popupHtml).openPopup();
                    })();
                    </script>
                </div>
                <?php endif; ?>
            </div>

            <!-- Right Column - Agent Contact Sidebar -->
            <div class="pd-sidebar">
                <div class="pd-contact-card">
                    <div class="pd-agent-box">
                        <div class="pd-agent-avatar">
                            <img src="/images/about_me.jpg" alt="Andy Kim">
                        </div>
                        <div class="pd-agent-info">
                            <h4>Andy Kim</h4>
                            <p class="pd-agent-role">Property Specialist</p>
                            <p class="pd-agent-phone"><a href="tel:7036252393" style="color:inherit;text-decoration:none;"><i class="fas fa-phone-alt"></i> (703) 625-2393</a></p>
                        </div>
                    </div>

                    <h3>Interested in this property?</h3>

                    <form method="POST" action="main_form_handler.php">
                        <?php echo CSRF::getField(); ?>
                        <input type="hidden" name="form_type" value="property_inquiry">
                        <input type="hidden" name="property_id" value="<?php echo (int)$prop['id']; ?>">
                        <input type="hidden" name="property_title" value="<?php echo htmlspecialchars($prop['title']); ?>">
                        <input type="hidden" name="inquiry_type" value="Property Inquiry">

                        <div class="pd-form-group">
                            <input type="text" name="name" placeholder="Your Name" required>
                        </div>
                        <div class="pd-form-group">
                            <input type="email" name="email" placeholder="Your Email" required>
                        </div>
                        <div class="pd-form-group">
                            <input type="tel" name="phone" placeholder="Your Phone">
                        </div>
                        <div class="pd-form-group">
                            <textarea name="message" placeholder="Your Message" rows="4" required>I'm interested in this property and would like more information.</textarea>
                        </div>

                        <div class="h-captcha" data-sitekey="8c1c5a9c-dff8-43de-847c-b2ca4160997c"></div>

                        <button type="submit" class="property-submit-btn">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     JavaScript: Gallery + Lightbox + Navbar
     ============================================================ -->
<script>
(function() {
    var images = <?php echo json_encode($propertyImages); ?>;
    var idx = 0;
    var mainImg = document.getElementById('pdMainImage');
    var counterEl = document.getElementById('pdCurrentIdx');
    var lightbox = document.getElementById('pdLightbox');
    var lightboxImg = document.getElementById('pdLightboxImg');
    var lightboxCounter = document.getElementById('pdLightboxIdx');

    function updateCounter() {
        counterEl.textContent = idx + 1;
    }
    function updateThumbs() {
        var thumbs = document.querySelectorAll('.pd-thumb-item');
        thumbs.forEach(function(t, i) {
            t.classList.toggle('active', i === idx);
        });
    }
    function setImage(newIdx) {
        idx = ((newIdx % images.length) + images.length) % images.length;
        mainImg.src = images[idx];
        updateCounter();
        updateThumbs();
    }

    // Expose to global scope for onclick handlers
    window.pdNextImage = function() { setImage(idx + 1); };
    window.pdPrevImage = function() { setImage(idx - 1); };
    window.pdSelectThumb = function(i, el) { setImage(i); };

    // Lightbox
    function updateLightbox() {
        lightboxImg.src = images[idx];
        lightboxCounter.textContent = idx + 1;
    }
    window.pdOpenLightbox = function() {
        updateLightbox();
        lightbox.classList.add('active');
        document.body.style.overflow = 'hidden';
    };
    window.pdCloseLightbox = function() {
        lightbox.classList.remove('active');
        document.body.style.overflow = '';
    };
    window.pdLightboxNext = function() {
        setImage(idx + 1);
        updateLightbox();
    };
    window.pdLightboxPrev = function() {
        setImage(idx - 1);
        updateLightbox();
    };

    // Click main image to open lightbox
    mainImg.addEventListener('click', window.pdOpenLightbox);

    // Keyboard nav
    document.addEventListener('keydown', function(e) {
        if (!lightbox.classList.contains('active')) return;
        if (e.key === 'ArrowRight') window.pdLightboxNext();
        else if (e.key === 'ArrowLeft') window.pdLightboxPrev();
        else if (e.key === 'Escape') window.pdCloseLightbox();
    });

    // Click lightbox backdrop to close
    lightbox.addEventListener('click', function(e) {
        if (e.target === lightbox) window.pdCloseLightbox();
    });
})();

// Force navbar to dark/scrolled state
document.addEventListener('DOMContentLoaded', function() {
    var navbar = document.getElementById('modernNavbar');
    if (navbar) navbar.classList.add('sticky');
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
