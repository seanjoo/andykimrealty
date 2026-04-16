<!-- Property Map Section -->
<style>
.map-filter { padding:8px 20px; border:2px solid #ddd; border-radius:50px; background:#fff; cursor:pointer; font-family:'Poppins',sans-serif; font-size:13px; font-weight:600; transition:all 0.3s; }
.map-filter:hover, .map-filter.active { background:#27AE60; color:#fff; border-color:#27AE60; }
.map-filter[data-status="sold"].active { background:#e74c3c; border-color:#e74c3c; }
.map-filter[data-status="sold"]:hover { background:#e74c3c; border-color:#e74c3c; }
.map-filter[data-status="under_contract"].active { background:#f39c12; border-color:#f39c12; }
.map-filter[data-status="under_contract"]:hover { background:#f39c12; border-color:#f39c12; }
.map-popup-img { width:100%; max-width:200px; height:auto; border-radius:6px; margin-bottom:8px; display:block; }
.map-popup-badge { display:inline-block; padding:2px 10px; border-radius:12px; font-size:11px; font-weight:700; color:#fff; text-transform:uppercase; letter-spacing:0.5px; margin:4px 0; }
.map-popup-badge.status-active { background:#27AE60; }
.map-popup-badge.status-sold { background:#e74c3c; }
.map-popup-badge.status-under_contract { background:#f39c12; }
</style>
<section class="map-section">
    <div style="text-align:center;padding:40px 20px 20px;background:#f8f9fa;">
        <h2 style="font-family:'Poppins',sans-serif;font-size:28px;color:#1a2b3c;font-weight:700;margin-bottom:8px;">Our Listings Across the DMV Area</h2>
        <p style="font-family:'Poppins',sans-serif;font-size:15px;color:#666;margin-bottom:0;">Click a pin to view property details or get driving directions</p>
    </div>
    <div style="text-align:center;padding:0 20px 15px;background:#f8f9fa;">
        <div style="display:inline-flex;gap:8px;flex-wrap:wrap;">
            <button class="map-filter" data-status="all" onclick="filterMap('all',this)">All</button>
            <button class="map-filter active" data-status="active" onclick="filterMap('active',this)">Active</button>
            <button class="map-filter" data-status="sold" onclick="filterMap('sold',this)">Sold</button>
            <button class="map-filter" data-status="under_contract" onclick="filterMap('under_contract',this)">Under Contract</button>
        </div>
    </div>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <div id="property-map" style="width:100%;height:450px;"></div>
    <script>
    var allMarkers = [];
    var map;
    function filterMap(status, btn) {
        document.querySelectorAll('.map-filter').forEach(function(b) { b.classList.remove('active'); });
        btn.classList.add('active');
        allMarkers.forEach(function(item) {
            if (status === 'all' || item.status === status) {
                map.addLayer(item.marker);
            } else {
                map.removeLayer(item.marker);
            }
        });
    }
    (function() {
        map = L.map('property-map').setView([38.85, -77.35], 10);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
            maxZoom: 18
        }).addTo(map);

        var greenIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-green.png',
            shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
            iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
        });
        var redIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
            shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
            iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
        });
        var orangeIcon = L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-orange.png',
            shadowUrl: 'https://unpkg.com/leaflet@1.9.4/dist/images/marker-shadow.png',
            iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
        });

        <?php
        // Fetch all properties with coordinates, image, and status
        $mapProperties = $db->fetchAll("SELECT id, title, price, beds, baths, sqft, address, city, state, zip_code, latitude, longitude, image, status FROM properties WHERE latitude IS NOT NULL AND longitude IS NOT NULL");
        foreach ($mapProperties as $mp):
            $popupTitle = htmlspecialchars($mp['title'], ENT_QUOTES);
            $popupAddr = htmlspecialchars(trim($mp['address'] ?? '') . ', ' . ($mp['city'] ?? '') . ', ' . ($mp['state'] ?? '') . ' ' . ($mp['zip_code'] ?? ''), ENT_QUOTES);
            $popupPrice = number_format((float)$mp['price']);
            $popupDetails = (int)$mp['beds'] . ' Beds / ' . number_format((float)$mp['baths'], 1) . ' Baths';
            if (!empty($mp['sqft'])) $popupDetails .= ' / ' . number_format((int)$mp['sqft']) . ' sqft';
            $mpStatus = $mp['status'] ?? 'active';
            $statusLabel = $mpStatus === 'under_contract' ? 'Under Contract' : ucfirst($mpStatus);
            $statusClass = 'status-' . $mpStatus;
            $markerIcon = 'greenIcon';
            if ($mpStatus === 'sold') $markerIcon = 'redIcon';
            elseif ($mpStatus === 'under_contract') $markerIcon = 'orangeIcon';

            // Build popup HTML
            $popupHtml = '';
            if (!empty($mp['image'])) {
                $popupHtml .= '<img src="' . htmlspecialchars($mp['image'], ENT_QUOTES) . '" class="map-popup-img" alt="' . $popupTitle . '">';
            }
            $popupHtml .= '<strong><a href="property-details.php?id=' . $mp['id'] . '" style="color:#1a2b3c;text-decoration:none;">' . $popupTitle . '</a></strong><br>';
            $popupHtml .= '<span style="font-size:15px;font-weight:700;color:#27AE60;">$' . $popupPrice . '</span><br>';
            $popupHtml .= '<span class="map-popup-badge ' . $statusClass . '">' . $statusLabel . '</span><br>';
            $popupHtml .= '<span style="font-size:12px;color:#555;">' . $popupDetails . '</span><br>';
            $popupHtml .= '<small style="color:#888;">' . $popupAddr . '</small><br>';
            $popupHtml .= '<a href="https://www.google.com/maps/dir/?api=1&destination=' . urlencode(trim($mp['address'] ?? '') . ', ' . ($mp['city'] ?? '') . ', ' . ($mp['state'] ?? '') . ' ' . ($mp['zip_code'] ?? '')) . '" target="_blank" style="color:#27AE60;font-weight:600;font-size:12px;text-decoration:none;"><i class="fas fa-directions"></i> Get Directions</a>';
        ?>
        (function() {
            var marker = L.marker([<?php echo $mp['latitude']; ?>, <?php echo $mp['longitude']; ?>], {icon: <?php echo $markerIcon; ?>})
                .addTo(map)
                .bindPopup('<?php echo addslashes($popupHtml); ?>', {maxWidth: 250});
            allMarkers.push({marker: marker, status: '<?php echo $mpStatus; ?>'});
        })();
        <?php endforeach; ?>

        <?php if (!empty($mapProperties)): ?>
        var bounds = L.latLngBounds(<?php
            $coords = array_map(fn($p) => '[' . $p['latitude'] . ',' . $p['longitude'] . ']', $mapProperties);
            echo '[' . implode(',', $coords) . ']';
        ?>);
        map.fitBounds(bounds.pad(0.15));
        <?php endif; ?>

        // Default to showing only active listings
        filterMap('active', document.querySelector('.map-filter[data-status="active"]'));
    })();
    </script>
</section>

<!-- Footer Section -->
<footer class="site-footer">
    <!-- Wave Separator -->
    <div class="footer-wave">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120">
            <path fill="#1a2b3c" fill-opacity="1" d="M0,64L60,69.3C120,75,240,85,360,80C480,75,600,53,720,48C840,43,960,53,1080,58.7C1200,64,1320,64,1380,64L1440,64L1440,120L1380,120C1320,120,1200,120,1080,120C960,120,840,120,720,120C600,120,480,120,360,120C240,120,120,120,60,120L0,120Z"></path>
        </svg>
    </div>

    <div class="footer-main">
        <div class="container">
            <div class="footer-top">
                <div class="footer-logo-container">
                    <div class="footer-logo">
                        <div class="logo-text">ANDY KIM & <span>ASSOCIATES</span></div>
                    </div>
                    <p class="footer-description">
                        Andy Kim & Associates is a team of real estate agents licensed in Virginia, Maryland, and Washington, D.C., and affiliated with <br>
                        <span class="nbi-logo">NBI Realty, LLC.
                            <a href="https://nbirealtyllc.net/" target="_blank">
                                <img src="/images/nbi_logo.jpg" alt="NBI Realty, LLC Logo" width="50">
                            </a>
                        </span>
                        <span class="nbi-logo">
                            <img src="/images/nbi_logo_2.jpg" alt="NBI Realty, LLC Logo" width="55">
                        </span>
                    </p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/soldbyandy" class="social-link" aria-label="Facebook" title="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.realtor.com/realestateagents/56cdd10a89a68901006f9fb9" class="social-link" aria-label="Realtor.com" title="Realtor.com"><i class="fas fa-home"></i></a>
                        <a href="https://www.zillow.com/profile/AndyKim%20Top%20Realtor" class="social-link" aria-label="Zillow" title="Zillow"><span style="font-weight:900;font-size:16px;font-family:Arial">Z</span></a>
                        <a href="https://www.linkedin.com/in/andy-kim-27632118/" class="social-link" aria-label="LinkedIn" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        <a href="http://dmvshortsale.com" class="social-link" aria-label="Short Sale" title="Short Sale"><i class="fas fa-house-damage"></i></a>
                    </div>
                </div>

                <div class="footer-quick-links">
                    <h3 class="footer-heading">Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="index.php" class="footer-link">Home</a></li>
                        <li><a href="index.php#properties_section" class="footer-link">Properties</a></li>
                        <li><a href="index.php#about_section" class="footer-link">About Us</a></li>
                        <li><a href="index.php#testimonials_section" class="footer-link">Testimonials</a></li>
                        <li><a href="blogs.php" class="footer-link">Blog</a></li>
                        <li><a href="index.php#contact_section" class="footer-link">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-services">
                    <h3 class="footer-heading">Our Services</h3>
                    <ul class="footer-links">
                        <li><a href="index.php#buy_a_home" class="footer-link">Buy a Home</a></li>
                        <li><a href="index.php#sellers_section" class="footer-link">Sell Your Home</a></li>
                        <li><a href="index.php#contact_section" class="footer-link">Home Valuation</a></li>
                    </ul>
                </div>

                <div class="footer-contact">
                    <h3 class="footer-heading">Contact Us</h3>
                    <p class="footer-description">
                        Ready to find your dream home or sell your property? Reach out to our team of experts today.
                    </p>
                    <a href="index.php#contact_section" class="contact-btn">Contact Us</a>
                </div>
            </div>

            <div class="footer-contact-strip">
                <div class="contact-item">
                    <div class="contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div class="contact-info">
                        <h4>Centreville Office</h4>
                        <p>6101 Redwood Square Center Suite 301<br>Centreville, VA 20121</p>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon"><i class="fas fa-phone-alt"></i></div>
                    <div class="contact-info">
                        <h4>Call Us</h4>
                        <p><a href="tel:7036252393" style="color:inherit;text-decoration:none;">(703) 625-2393</a></p>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon"><i class="fas fa-envelope"></i></div>
                    <div class="contact-info">
                        <h4>Email Us</h4>
                        <p><a href="mailto:soldbyandy@gmail.com" style="color:inherit;text-decoration:none;">soldbyandy@gmail.com</a></p>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon"><i class="fas fa-building"></i></div>
                    <div class="contact-info">
                        <h4>Fairfax Office</h4>
                        <p>8500 Executive Park Ave. Suite 306<br>Fairfax, VA 22031</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom-content">
                <div class="copyright">
                    &copy; <?php echo date('Y'); ?> Northern Virginia Real Estate. All Rights Reserved.
                </div>
                <div class="footer-bottom-links">
                    <a href="privacy_policy.html" class="bottom-link">Privacy Policy</a>
                    <a href="terms.html" class="bottom-link">Terms of Service</a>
                </div>
                <div class="scroll-to-top" id="scrollTop">
                    <i class="fas fa-chevron-up"></i>
                </div>
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    AOS.init({ duration: 800, easing: 'ease-out', once: true });

    // Navbar sticky
    const navbar = document.getElementById('modernNavbar');
    const navbarToggle = document.getElementById('navbarToggle');
    const navbarMenu = document.getElementById('navbarMenu');
    const scrollThreshold = 100;
    let isAnimating = false;

    const navItems = document.querySelectorAll('.navbar-links li');
    navItems.forEach((item, index) => { item.style.setProperty('--i', index); });

    function handleScroll() {
        if (window.scrollY > scrollThreshold) {
            navbar.classList.add('sticky');
        } else {
            navbar.classList.remove('sticky');
        }
    }
    window.addEventListener('scroll', handleScroll);
    handleScroll();

    // Mobile toggle
    navbarToggle.addEventListener('click', function() {
        if (isAnimating) return;
        isAnimating = true;
        if (navbarMenu.classList.contains('active')) {
            navbarToggle.classList.remove('active');
            navbarMenu.classList.add('closing');
            setTimeout(() => {
                navbarMenu.classList.remove('active');
                navbarMenu.classList.remove('closing');
                document.body.classList.remove('no-scroll');
                isAnimating = false;
            }, 500);
        } else {
            navbarToggle.classList.add('active');
            navbarMenu.classList.add('active');
            document.body.classList.add('no-scroll');
            isAnimating = false;
        }
    });

    document.querySelectorAll('.navbar-links a').forEach(link => {
        link.addEventListener('click', function() {
            navbarToggle.classList.remove('active');
            navbarMenu.classList.add('closing');
            setTimeout(() => {
                navbarMenu.classList.remove('active');
                navbarMenu.classList.remove('closing');
                document.body.classList.remove('no-scroll');
            }, 500);
        });
    });

    // Scroll to top
    const scrollToTop = document.getElementById('scrollTop');
    if (scrollToTop) {
        scrollToTop.style.opacity = '0';
        scrollToTop.style.visibility = 'hidden';
        window.addEventListener('scroll', function() {
            if (window.pageYOffset > 300) {
                scrollToTop.style.opacity = '1';
                scrollToTop.style.visibility = 'visible';
            } else {
                scrollToTop.style.opacity = '0';
                scrollToTop.style.visibility = 'hidden';
            }
        });
        scrollToTop.addEventListener('click', function() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    // Animate on scroll
    const animateElements = document.querySelectorAll('.animate-on-scroll');
    function checkIfInView() {
        animateElements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            if (elementTop < window.innerHeight - 150) {
                element.classList.add('active');
            }
        });
    }
    checkIfInView();
    window.addEventListener('scroll', checkIfInView);
});
</script>
</body>
</html>
