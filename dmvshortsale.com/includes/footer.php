<!-- Footer -->
<footer class="ak-ft-footer">
    <div class="ak-ft-wave">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
        </svg>
    </div>

    <div class="ak-ft-container">
        <div class="ak-ft-content">
            <div class="ak-ft-main">
                <div class="ak-ft-logo">
                    <div class="ak-ft-logo-text">Andy Kim & Associates</div>
                </div>
                <p class="ak-ft-about">
                    With over 20 years of experience in real estate, we specialize in helping homeowners navigate financial hardships through short sales, loan modifications, and other relief options.
                </p>
                <div class="ak-ft-social">
                    <a href="https://www.facebook.com/soldbyandy" class="ak-ft-social-link" aria-label="Facebook" target="_blank">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://www.realtor.com/realestateagents/56cdd10a89a68901006f9fb9" class="ak-ft-social-link" aria-label="Realtor.com" target="_blank">
                        <i class="fas fa-home"></i>
                    </a>
                    <a href="https://www.zillow.com/profile/AndyKim%20Top%20Realtor" class="ak-ft-social-link" aria-label="Zillow" target="_blank">
                        <span style="font-weight:900;font-size:16px;font-family:Arial">Z</span>
                    </a>
                    <a href="https://www.linkedin.com/in/andy-kim-27632118/" class="ak-ft-social-link" aria-label="LinkedIn" target="_blank">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                    <a href="https://andykimrealty.com/" class="ak-ft-social-link" aria-label="Website" target="_blank">
                        <i class="fas fa-link"></i>
                    </a>
                </div>
            </div>

            <div class="ak-ft-links">
                <h3 class="ak-ft-links-title">Quick Links</h3>
                <ul class="ak-ft-link-list">
                    <li class="ak-ft-link-item"><a href="index.php" class="ak-ft-link">Home</a></li>
                    <li class="ak-ft-link-item"><a href="index.php#about_section" class="ak-ft-link">About</a></li>
                    <li class="ak-ft-link-item"><a href="index.php#letters_section" class="ak-ft-link">Approvals</a></li>
                    <li class="ak-ft-link-item"><a href="blogs.php" class="ak-ft-link">Blog</a></li>
                    <li class="ak-ft-link-item"><a href="index.php#contact" class="ak-ft-link">Contact</a></li>
                </ul>
            </div>

            <div class="ak-ft-contact">
                <h3 class="ak-ft-links-title">Contact Us</h3>
                <div class="ak-ft-contact-item">
                    <div class="ak-ft-contact-icon"><i class="fas fa-map-marker-alt"></i></div>
                    <div>
                        <strong>Centreville Office</strong><br>
                        6101 Redwood Square Center Suite 301<br>
                        Centreville, VA 20121
                    </div>
                </div>
                <div class="ak-ft-contact-item">
                    <div class="ak-ft-contact-icon"><i class="fas fa-phone-alt"></i></div>
                    <div>
                        <strong>Call Us</strong><br>
                        <a href="tel:+17036252393">(703) 625-2393</a>
                    </div>
                </div>
                <div class="ak-ft-contact-item">
                    <div class="ak-ft-contact-icon"><i class="fas fa-envelope"></i></div>
                    <div>
                        <strong>Email Us</strong><br>
                        <a href="mailto:soldbyandy@gmail.com">soldbyandy@gmail.com</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="ak-ft-bottom">
        <div class="ak-ft-container">
            <p>&copy; <?php echo date('Y'); ?> DMV Short Sale - Andy Kim & Associates. All Rights Reserved.</p>
            <a href="privacy_policy.html" class="ak-ft-bottom-link">Privacy Policy</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    AOS.init({ duration: 800, easing: 'ease-out', once: true });

    var navbar = document.getElementById('modernNavbar');
    var navbarToggle = document.getElementById('navbarToggle');
    var navbarMenu = document.getElementById('navbarMenu');

    function handleScroll() {
        if (window.scrollY > 100) {
            navbar.classList.add('sticky');
        } else {
            navbar.classList.remove('sticky');
        }
    }
    window.addEventListener('scroll', handleScroll);
    handleScroll();

    navbarToggle.addEventListener('click', function() {
        navbarToggle.classList.toggle('active');
        navbarMenu.classList.toggle('active');
    });

    document.querySelectorAll('.navbar-links a').forEach(function(link) {
        link.addEventListener('click', function() {
            navbarToggle.classList.remove('active');
            navbarMenu.classList.remove('active');
        });
    });
});
</script>
</body>
</html>
