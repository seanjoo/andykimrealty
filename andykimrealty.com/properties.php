<?php
$pageTitle = 'Our Listings | Andy Kim & Associates';
require_once __DIR__ . '/includes/header.php';

$result = $property->getAll(1, 100);
$allProperties = $result['properties'];

$countAll = count($allProperties);
$countActive = 0;
$countSold = 0;
$countUnderContract = 0;
foreach ($allProperties as $p) {
    $s = $p['status'] ?? 'active';
    if ($s === 'active') $countActive++;
    elseif ($s === 'sold') $countSold++;
    elseif ($s === 'under_contract') $countUnderContract++;
}
?>

<style>
/* Force navbar dark on inner pages */
#modernNavbar { background: rgba(26, 43, 60, 0.95) !important; backdrop-filter: blur(10px); }

/* ========== HERO ========== */
.properties-hero {
    background: linear-gradient(rgba(26,43,60,0.85), rgba(26,43,60,0.9)),
                url('/images/hero-banner.jpg') center/cover no-repeat;
    padding: 160px 0 80px;
    text-align: center;
    color: #fff;
}
.properties-hero h1 {
    font-size: 2.5rem;
    margin-bottom: 15px;
    font-weight: 600;
}
.properties-hero p {
    font-size: 16px;
    opacity: 0.9;
    max-width: 550px;
    margin: 0 auto;
}

/* ========== FILTER BAR ========== */
.properties-filters {
    display: flex;
    justify-content: center;
    gap: 12px;
    padding: 30px 0;
    flex-wrap: wrap;
}
.properties-filters button {
    padding: 8px 22px;
    border: 2px solid #ddd;
    border-radius: 50px;
    background: #fff;
    cursor: pointer;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s;
    color: #333;
}
.properties-filters button:hover { opacity: 0.85; }
.properties-filters button.active-all {
    background: #2e8b57;
    color: #fff;
    border-color: #2e8b57;
}
.properties-filters button.active-active {
    background: #2e8b57;
    color: #fff;
    border-color: #2e8b57;
}
.properties-filters button.active-sold {
    background: #e74c3c;
    color: #fff;
    border-color: #e74c3c;
}
.properties-filters button.active-under_contract {
    background: #f39c12;
    color: #fff;
    border-color: #f39c12;
}

/* ========== PROPERTY GRID ========== */
.properties-listing {
    padding: 20px 0 100px;
}
.properties-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 30px;
}
.prop-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    transition: transform 0.3s, box-shadow 0.3s;
    position: relative;
}
.prop-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
}
.prop-card-img {
    position: relative;
    width: 100%;
    height: 240px;
    overflow: hidden;
}
.prop-card-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}
.prop-card:hover .prop-card-img img {
    transform: scale(1.05);
}

/* Status ribbon overlay (same as homepage) */
.property-status-overlay {
    position: absolute;
    top: 0; right: 0;
    overflow: hidden;
    width: 150px; height: 150px;
    z-index: 5;
    pointer-events: none;
}
.property-status-overlay span {
    position: absolute;
    display: block;
    width: 225px;
    padding: 8px 0;
    background: #e74c3c;
    color: #fff;
    font-size: 13px;
    font-weight: 700;
    text-transform: uppercase;
    text-align: center;
    letter-spacing: 1px;
    right: -55px;
    top: 30px;
    transform: rotate(45deg);
    box-shadow: 0 3px 10px rgba(0,0,0,0.2);
}
.property-status-overlay.under-contract span {
    background: #f39c12;
    font-size: 11px;
}

/* Card body */
.prop-card-body {
    padding: 20px;
}
.prop-card-body h3 {
    font-size: 18px;
    font-weight: 600;
    color: var(--primary-color);
    margin: 0 0 8px;
    line-height: 1.3;
}
.prop-price {
    font-size: 22px;
    font-weight: 700;
    color: #2e8b57;
    margin: 0 0 10px;
}
.prop-address {
    font-size: 14px;
    color: #666;
    margin: 0 0 15px;
    display: flex;
    align-items: flex-start;
    gap: 6px;
    line-height: 1.4;
}
.prop-address i {
    color: #e74c3c;
    margin-top: 3px;
    flex-shrink: 0;
}
.prop-specs {
    display: flex;
    gap: 15px;
    padding: 12px 0;
    border-top: 1px solid #eee;
    border-bottom: 1px solid #eee;
    margin-bottom: 15px;
}
.prop-specs span {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 13px;
    color: #555;
    font-weight: 500;
}
.prop-specs i {
    color: #2e8b57;
    font-size: 14px;
}
.prop-view-btn {
    display: inline-block;
    width: 100%;
    text-align: center;
    padding: 10px 0;
    background: #2e8b57;
    color: #fff;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    transition: background 0.3s;
}
.prop-view-btn:hover {
    background: #219653;
    color: #fff;
    text-decoration: none;
}

/* ========== NO RESULTS ========== */
.no-properties {
    text-align: center;
    padding: 80px 20px;
    display: none;
}
.no-properties .icon {
    font-size: 60px;
    opacity: 0.3;
    margin-bottom: 25px;
}
.no-properties h2 {
    font-size: 24px;
    color: var(--primary-color);
    margin-bottom: 15px;
}
.no-properties p {
    color: #666;
    max-width: 500px;
    margin: 0 auto;
    line-height: 1.6;
}

/* ========== RESPONSIVE ========== */
@media (max-width: 992px) {
    .properties-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 768px) {
    .properties-hero h1 { font-size: 2rem; }
    .properties-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<!-- Properties Page Hero -->
<section class="properties-hero">
    <h1>Our Listings</h1>
    <p>Browse our listings across Northern Virginia, D.C., and Maryland</p>
</section>

<!-- Filter Bar -->
<div class="properties-filters">
    <button class="active-all" data-filter="all" onclick="filterProperties('all', this)">All (<?php echo $countAll; ?>)</button>
    <button data-filter="active" onclick="filterProperties('active', this)">Active (<?php echo $countActive; ?>)</button>
    <button data-filter="sold" onclick="filterProperties('sold', this)">Sold (<?php echo $countSold; ?>)</button>
    <button data-filter="under_contract" onclick="filterProperties('under_contract', this)">Under Contract (<?php echo $countUnderContract; ?>)</button>
</div>

<!-- Properties Listing -->
<section class="properties-listing">
    <div class="container">
        <?php if (!empty($allProperties)): ?>
            <div class="properties-grid">
                <?php foreach ($allProperties as $prop):
                    $status = $prop['status'] ?? 'active';
                ?>
                    <div class="prop-card" data-status="<?php echo htmlspecialchars($status); ?>">
                        <div class="prop-card-img">
                            <?php if (!empty($prop['image'])): ?>
                                <img src="<?php echo htmlspecialchars($prop['image']); ?>" alt="<?php echo htmlspecialchars($prop['title']); ?>">
                            <?php else: ?>
                                <img src="/images/property1.jpg" alt="Property Image">
                            <?php endif; ?>
                            <?php if ($status === 'sold'): ?>
                                <div class="property-status-overlay"><span>SOLD</span></div>
                            <?php elseif ($status === 'under_contract'): ?>
                                <div class="property-status-overlay under-contract"><span>Under Contract</span></div>
                            <?php endif; ?>
                        </div>
                        <div class="prop-card-body">
                            <h3><?php echo htmlspecialchars($prop['title']); ?></h3>
                            <p class="prop-price">$<?php echo number_format((float)$prop['price']); ?></p>
                            <p class="prop-address">
                                <i class="fas fa-map-marker-alt"></i>
                                <span>
                                    <?php echo htmlspecialchars($prop['address']); ?><?php if (!empty($prop['city'])): ?>, <?php echo htmlspecialchars($prop['city']); ?><?php endif; ?><?php if (!empty($prop['state'])): ?>, <?php echo htmlspecialchars($prop['state']); ?><?php endif; ?><?php if (!empty($prop['zip_code'])): ?> <?php echo htmlspecialchars($prop['zip_code']); ?><?php endif; ?>
                                </span>
                            </p>
                            <div class="prop-specs">
                                <span><i class="fas fa-bed"></i> <?php echo (int)$prop['beds']; ?> Beds</span>
                                <span><i class="fas fa-bath"></i> <?php echo number_format((float)$prop['baths'], 1); ?> Baths</span>
                                <?php if (!empty($prop['sqft'])): ?>
                                    <span><i class="fas fa-ruler-combined"></i> <?php echo number_format((int)$prop['sqft']); ?> sqft</span>
                                <?php endif; ?>
                            </div>
                            <a href="property-details.php?id=<?php echo (int)$prop['id']; ?>" class="prop-view-btn">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="no-properties" id="noResults">
                <div class="icon">&#127968;</div>
                <h2>No Properties Found</h2>
                <p>There are no properties matching this filter right now. Try selecting a different category or check back soon for new listings.</p>
            </div>
        <?php else: ?>
            <div style="text-align:center;padding:80px 20px;">
                <div style="font-size:60px;opacity:0.3;margin-bottom:25px;">&#127968;</div>
                <h2 style="font-size:24px;color:var(--primary-color);margin-bottom:15px;">No Properties Available</h2>
                <p style="color:#666;max-width:500px;margin:0 auto;line-height:1.6;">We're currently updating our listings. Please check back soon or contact us for more information about available properties.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
// Force navbar to scrolled/dark state on page load
document.addEventListener('DOMContentLoaded', function() {
    var navbar = document.getElementById('modernNavbar');
    if (navbar) navbar.classList.add('sticky');
});

function filterProperties(status, btn) {
    // Update active button styling
    var buttons = document.querySelectorAll('.properties-filters button');
    buttons.forEach(function(b) {
        b.className = '';
    });
    btn.className = 'active-' + status;

    // Show/hide cards
    var cards = document.querySelectorAll('.prop-card');
    var visibleCount = 0;
    cards.forEach(function(card) {
        if (status === 'all' || card.dataset.status === status) {
            card.style.display = '';
            visibleCount++;
        } else {
            card.style.display = 'none';
        }
    });

    // Show/hide no results message
    var noResults = document.getElementById('noResults');
    if (noResults) {
        noResults.style.display = visibleCount === 0 ? 'block' : 'none';
    }
}
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
