<?php
require_once __DIR__ . '/includes/header.php';

$postId = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;
$post = $postId > 0 ? $blog->getById($postId) : false;

if (!$post) {
    http_response_code(404);
    ?>
    <style>
        .error-page { padding: 200px 0 100px; text-align: center; }
        .error-page h1 { font-size: 80px; color: #3a7bd5; margin-bottom: 10px; }
        .error-page h2 { font-size: 28px; color: #2c3e50; margin-bottom: 15px; }
        .error-page p { color: #666; font-size: 16px; margin-bottom: 30px; }
        .error-page .btn-back { display: inline-block; padding: 12px 30px; background: #3a7bd5; color: #fff; border-radius: 8px; font-weight: 600; text-decoration: none; transition: background 0.3s; }
        .error-page .btn-back:hover { background: #2a5fb0; }
    </style>
    <section class="error-page">
        <h1>404</h1>
        <h2>Post Not Found</h2>
        <p>The blog post you're looking for doesn't exist or has been removed.</p>
        <a href="blogs.php" class="btn-back">Back to Blog</a>
    </section>
    <?php
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = htmlspecialchars($post['title']) . ' | Andy Kim & Associates';
$relatedPosts = $blog->getRelated($postId, 3);
$prevNext = $blog->getPrevNext($postId);
$heroImage = !empty($post['image']) ? $post['image'] : '/images/hero-banner.jpg';
?>

<!-- Google Font: Playfair Display -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">

<style>
/* Force navbar dark on inner pages */
#modernNavbar { background: rgba(26, 43, 60, 0.95) !important; backdrop-filter: blur(10px); }

/* ========== HERO ========== */
.bd-hero {
    position: relative;
    height: 70vh;
    min-height: 450px;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    color: #fff;
    clip-path: polygon(0 0, 100% 0, 100% 88%, 0 100%);
    overflow: hidden;
}
.bd-hero-bg {
    position: absolute;
    inset: 0;
    background-size: cover;
    background-position: center;
    opacity: 0.7;
}
.bd-hero-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(26, 43, 60, 0.8), rgba(42, 93, 179, 0.6));
}
.bd-hero-content {
    position: relative;
    z-index: 2;
    max-width: 800px;
    padding: 0 20px;
}
.bd-hero-category {
    display: inline-block;
    background: #ff6b6b;
    color: #fff;
    padding: 6px 18px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 20px;
    font-family: 'Poppins', sans-serif;
}
.bd-hero-title {
    font-family: 'Playfair Display', serif;
    font-size: 2.8rem;
    font-weight: 700;
    line-height: 1.25;
    margin: 0 0 20px;
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}
.bd-hero-meta {
    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    opacity: 0.85;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}
.bd-hero-meta i {
    margin-right: 6px;
}

/* ========== PAGE LAYOUT ========== */
.bd-page {
    background: #f8f9fc;
    padding: 60px 0 80px;
}
.bd-layout {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    display: flex;
    gap: 40px;
    align-items: flex-start;
}
.bd-main {
    flex: 1;
    min-width: 0;
}
.bd-sidebar {
    width: 350px;
    flex-shrink: 0;
    position: sticky;
    top: 100px;
}

/* ========== MAIN CONTENT ========== */
.bd-content-card {
    background: #fff;
    padding: 40px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
}
.bd-post-body {
    font-family: 'Poppins', sans-serif;
    font-size: 17px;
    line-height: 1.8;
    color: #555;
}
.bd-post-body h2 {
    font-family: 'Playfair Display', serif;
    font-size: 1.75rem;
    color: #2c3e50;
    margin: 35px 0 15px;
    font-weight: 700;
}
.bd-post-body h3 {
    font-family: 'Playfair Display', serif;
    font-size: 1.35rem;
    color: #2c3e50;
    margin: 30px 0 12px;
    font-weight: 600;
}
.bd-post-body p {
    margin-bottom: 18px;
}
.bd-post-body blockquote {
    border-left: 4px solid #3a7bd5;
    background: #f5f7fa;
    margin: 25px 0;
    padding: 20px 25px;
    font-style: italic;
    color: #555;
    border-radius: 0 8px 8px 0;
}
.bd-post-body blockquote p:last-child {
    margin-bottom: 0;
}
.bd-post-body img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    margin: 20px 0;
    transition: transform 0.3s ease;
}
.bd-post-body img:hover {
    transform: scale(1.02);
}
.bd-post-body ul,
.bd-post-body ol {
    margin: 15px 0 15px 10px;
    padding-left: 0;
}
.bd-post-body ul li {
    list-style: none;
    position: relative;
    padding-left: 22px;
    margin-bottom: 10px;
}
.bd-post-body ul li::before {
    content: '';
    position: absolute;
    left: 0;
    top: 10px;
    width: 8px;
    height: 8px;
    background: #3a7bd5;
    border-radius: 50%;
}
.bd-post-body ol li {
    margin-bottom: 10px;
    padding-left: 5px;
}
.bd-post-body a {
    color: #3a7bd5;
    text-decoration: underline;
}
.bd-post-body a:hover {
    color: #2a5fb0;
}

/* ========== PREV / NEXT NAV ========== */
.bd-post-nav {
    display: flex;
    gap: 20px;
    margin-top: 40px;
    padding-top: 30px;
    border-top: 1px solid #eee;
}
.bd-post-nav a {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 18px 22px;
    background: #fff;
    border: 1px solid #e8ecf1;
    border-radius: 10px;
    text-decoration: none;
    transition: all 0.3s ease;
}
.bd-post-nav a:hover {
    background: #3a7bd5;
    border-color: #3a7bd5;
    color: #fff;
}
.bd-post-nav a:hover .bd-nav-label,
.bd-post-nav a:hover .bd-nav-title {
    color: #fff;
}
.bd-post-nav a:hover .bd-nav-arrow {
    color: #fff;
}
.bd-nav-arrow {
    font-size: 22px;
    color: #3a7bd5;
    flex-shrink: 0;
    transition: color 0.3s;
}
.bd-nav-label {
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #999;
    font-weight: 600;
    transition: color 0.3s;
}
.bd-nav-title {
    font-size: 15px;
    color: #2c3e50;
    font-weight: 600;
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
    transition: color 0.3s;
}
.bd-post-nav a.bd-nav-next {
    text-align: right;
    flex-direction: row-reverse;
}
.bd-post-nav a.bd-nav-next .bd-nav-text {
    text-align: right;
}
.bd-post-nav .bd-nav-placeholder {
    flex: 1;
}

/* ========== SIDEBAR ========== */
.bd-widget {
    background: #fff;
    border-radius: 12px;
    padding: 25px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    margin-bottom: 25px;
}
.bd-widget-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.25rem;
    color: #2c3e50;
    font-weight: 700;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 2px solid #f0f0f0;
}

/* Search Widget */
.bd-search-form {
    display: flex;
    gap: 0;
}
.bd-search-form input {
    flex: 1;
    padding: 10px 16px;
    border: 1px solid #e0e0e0;
    border-radius: 8px 0 0 8px;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    outline: none;
    transition: border-color 0.3s;
}
.bd-search-form input:focus {
    border-color: #3a7bd5;
}
.bd-search-form button {
    padding: 10px 18px;
    background: #3a7bd5;
    color: #fff;
    border: none;
    border-radius: 0 8px 8px 0;
    cursor: pointer;
    transition: background 0.3s;
}
.bd-search-form button:hover {
    background: #2a5fb0;
}

/* Related Posts Widget */
.bd-related-item {
    display: flex;
    gap: 14px;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #f0f0f0;
    text-decoration: none;
}
.bd-related-item:last-child {
    border-bottom: none;
    padding-bottom: 0;
}
.bd-related-item:first-child {
    padding-top: 0;
}
.bd-related-thumb {
    width: 80px;
    height: 80px;
    border-radius: 8px;
    object-fit: cover;
    flex-shrink: 0;
    background: #f0f3f8;
}
.bd-related-thumb-placeholder {
    width: 80px;
    height: 80px;
    border-radius: 8px;
    flex-shrink: 0;
    background: linear-gradient(135deg, #3a7bd5, #2a5fb0);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 28px;
}
.bd-related-info {
    min-width: 0;
}
.bd-related-title {
    font-size: 14px;
    font-weight: 600;
    color: #2c3e50;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    line-height: 1.4;
    margin-bottom: 4px;
    transition: color 0.3s;
}
.bd-related-item:hover .bd-related-title {
    color: #3a7bd5;
}
.bd-related-date {
    font-size: 12px;
    color: #999;
}

/* Contact Widget */
.bd-contact-widget {
    background: linear-gradient(135deg, #3a7bd5, #2a5fb0);
    color: #fff;
}
.bd-contact-widget .bd-widget-title {
    color: #fff;
    border-bottom-color: rgba(255,255,255,0.2);
}
.bd-contact-widget p {
    font-size: 14px;
    line-height: 1.6;
    opacity: 0.9;
    margin-bottom: 15px;
}
.bd-contact-detail {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
    font-size: 14px;
}
.bd-contact-detail i {
    width: 18px;
    text-align: center;
    opacity: 0.8;
}
.bd-contact-cta {
    display: block;
    text-align: center;
    padding: 12px;
    background: #fff;
    color: #3a7bd5;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    margin-top: 18px;
    transition: all 0.3s;
}
.bd-contact-cta:hover {
    background: rgba(255,255,255,0.9);
    transform: translateY(-1px);
}

/* ========== BACK LINK ========== */
.bd-back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    color: #3a7bd5;
    font-weight: 600;
    font-size: 15px;
    text-decoration: none;
    margin-bottom: 20px;
    transition: gap 0.3s;
}
.bd-back-link:hover {
    gap: 12px;
    color: #2a5fb0;
}

/* ========== SHARE SECTION ========== */
.bd-share-section {
    margin-top: 40px;
    padding-top: 30px;
    border-top: 1px solid #eee;
}
.bd-share-title {
    font-family: 'Playfair Display', serif;
    font-size: 1.15rem;
    color: #2c3e50;
    margin-bottom: 15px;
}
.bd-share-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}
.bd-share-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 18px;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    color: #fff;
    transition: opacity 0.3s, transform 0.3s;
}
.bd-share-btn:hover {
    opacity: 0.85;
    transform: translateY(-2px);
}
.bd-share-fb { background: #1877f2; }
.bd-share-tw { background: #1da1f2; }
.bd-share-li { background: #0a66c2; }
.bd-share-em { background: #555; }

/* ========== AUTHOR BOX ========== */
.bd-author-box {
    display: flex;
    gap: 20px;
    align-items: flex-start;
    margin-top: 30px;
    padding: 25px;
    background: #f8f9fc;
    border-radius: 12px;
    border-left: 4px solid #3a7bd5;
}
.bd-author-avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #3a7bd5;
    flex-shrink: 0;
}
.bd-author-label {
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: #999;
    font-weight: 600;
    margin-bottom: 4px;
}
.bd-author-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.2rem;
    color: #2c3e50;
    margin: 0 0 8px;
}
.bd-author-bio {
    font-size: 14px;
    color: #666;
    line-height: 1.6;
    margin: 0 0 12px;
}
.bd-author-social {
    display: flex;
    gap: 10px;
}
.bd-author-social a {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #3a7bd5;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    text-decoration: none;
    transition: background 0.3s;
}
.bd-author-social a:hover {
    background: #2a5fb0;
}

/* ========== RESPONSIVE ========== */
@media (max-width: 992px) {
    .bd-layout {
        flex-direction: column;
    }
    .bd-sidebar {
        width: 100%;
        position: static;
    }
}
@media (max-width: 768px) {
    .bd-hero {
        height: 55vh;
        min-height: 380px;
        clip-path: polygon(0 0, 100% 0, 100% 92%, 0 100%);
    }
    .bd-hero-title {
        font-size: 1.8rem;
    }
    .bd-content-card {
        padding: 25px;
    }
    .bd-post-body {
        font-size: 16px;
    }
    .bd-post-nav {
        flex-direction: column;
    }
    .bd-page {
        padding: 40px 0 60px;
    }
}
@media (max-width: 480px) {
    .bd-hero-title {
        font-size: 1.5rem;
    }
    .bd-content-card {
        padding: 20px;
    }
}
</style>

<!-- Hero Section -->
<section class="bd-hero">
    <div class="bd-hero-bg" style="background-image: url('<?php echo htmlspecialchars($heroImage); ?>');"></div>
    <div class="bd-hero-overlay"></div>
    <div class="bd-hero-content">
        <span class="bd-hero-category"><?php echo htmlspecialchars($post['category'] ?? 'Real Estate'); ?></span>
        <h1 class="bd-hero-title"><?php echo htmlspecialchars($post['title']); ?></h1>
        <div class="bd-hero-meta">
            <span><i class="far fa-calendar-alt"></i> <?php echo date('F j, Y', strtotime($post['created_at'])); ?></span>
            <span><i class="far fa-user"></i> Andy Kim</span>
        </div>
    </div>
</section>

<!-- Main Content -->
<section class="bd-page">
    <div class="bd-layout">
        <!-- Left: Article -->
        <div class="bd-main">
            <!-- Back to Blog Link -->
            <a href="blogs.php" class="bd-back-link"><i class="fas fa-arrow-left"></i> Back to All Blog Posts</a>

            <div class="bd-content-card">
                <div class="bd-post-body">
                    <?php echo $post['content']; ?>
                </div>

                <!-- Share This Post -->
                <div class="bd-share-section">
                    <h4 class="bd-share-title">Share This Post</h4>
                    <div class="bd-share-buttons">
                        <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(SITE_URL . '/blog_detail.php?id=' . $postId); ?>" target="_blank" class="bd-share-btn bd-share-fb"><i class="fab fa-facebook-f"></i> Facebook</a>
                        <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(SITE_URL . '/blog_detail.php?id=' . $postId); ?>&text=<?php echo urlencode($post['title']); ?>" target="_blank" class="bd-share-btn bd-share-tw"><i class="fab fa-twitter"></i> Twitter</a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(SITE_URL . '/blog_detail.php?id=' . $postId); ?>" target="_blank" class="bd-share-btn bd-share-li"><i class="fab fa-linkedin-in"></i> LinkedIn</a>
                        <a href="mailto:?subject=<?php echo rawurlencode($post['title']); ?>&body=<?php echo rawurlencode('Check out this article: ' . SITE_URL . '/blog_detail.php?id=' . $postId); ?>" class="bd-share-btn bd-share-em"><i class="fas fa-envelope"></i> Email</a>
                    </div>
                </div>

                <!-- About the Author -->
                <div class="bd-author-box">
                    <img src="/images/about_me.jpg" alt="Andy Kim" class="bd-author-avatar">
                    <div class="bd-author-info">
                        <div class="bd-author-label">Written by</div>
                        <h4 class="bd-author-name">Andy Kim</h4>
                        <p class="bd-author-bio">Licensed real estate advisor serving Northern Virginia, Washington, D.C., and Maryland with over 20 years of experience. Specializing in residential sales, commercial real estate, and property management.</p>
                        <div class="bd-author-social">
                            <a href="https://www.facebook.com/soldbyandy" target="_blank"><i class="fab fa-facebook-f"></i></a>
                            <a href="https://www.linkedin.com/in/andy-kim-27632118/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                            <a href="https://www.zillow.com/profile/AndyKim%20Top%20Realtor" target="_blank"><span style="font-weight:900;font-size:14px;">Z</span></a>
                        </div>
                    </div>
                </div>

                <!-- Previous / Next Navigation -->
                <div class="bd-post-nav">
                    <?php if ($prevNext['prev']): ?>
                        <a href="blog_detail.php?id=<?php echo (int)$prevNext['prev']['id']; ?>" class="bd-nav-prev">
                            <span class="bd-nav-arrow"><i class="fas fa-arrow-left"></i></span>
                            <div class="bd-nav-text">
                                <div class="bd-nav-label">Previous Post</div>
                                <div class="bd-nav-title"><?php echo htmlspecialchars($prevNext['prev']['title']); ?></div>
                            </div>
                        </a>
                    <?php else: ?>
                        <div class="bd-nav-placeholder"></div>
                    <?php endif; ?>

                    <?php if ($prevNext['next']): ?>
                        <a href="blog_detail.php?id=<?php echo (int)$prevNext['next']['id']; ?>" class="bd-nav-next">
                            <span class="bd-nav-arrow"><i class="fas fa-arrow-right"></i></span>
                            <div class="bd-nav-text">
                                <div class="bd-nav-label">Next Post</div>
                                <div class="bd-nav-title"><?php echo htmlspecialchars($prevNext['next']['title']); ?></div>
                            </div>
                        </a>
                    <?php else: ?>
                        <div class="bd-nav-placeholder"></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right: Sidebar -->
        <aside class="bd-sidebar">
            <!-- Search Widget -->
            <div class="bd-widget">
                <h3 class="bd-widget-title">Search</h3>
                <form class="bd-search-form" action="blogs.php" method="get">
                    <input type="text" name="q" placeholder="Search posts...">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>

            <!-- Related Posts Widget -->
            <?php if (!empty($relatedPosts)): ?>
            <div class="bd-widget">
                <h3 class="bd-widget-title">Related Posts</h3>
                <?php foreach ($relatedPosts as $related): ?>
                    <a href="blog_detail.php?id=<?php echo (int)$related['id']; ?>" class="bd-related-item">
                        <?php if (!empty($related['image'])): ?>
                            <img src="<?php echo htmlspecialchars($related['image']); ?>" alt="<?php echo htmlspecialchars($related['title']); ?>" class="bd-related-thumb">
                        <?php else: ?>
                            <div class="bd-related-thumb-placeholder">
                                <i class="fas fa-home"></i>
                            </div>
                        <?php endif; ?>
                        <div class="bd-related-info">
                            <div class="bd-related-title"><?php echo htmlspecialchars($related['title']); ?></div>
                            <div class="bd-related-date"><i class="far fa-calendar-alt"></i> <?php echo date('M j, Y', strtotime($related['created_at'])); ?></div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <!-- Contact Widget -->
            <div class="bd-widget bd-contact-widget">
                <h3 class="bd-widget-title">Need Help?</h3>
                <p>Have questions about real estate? Our team is ready to assist you.</p>
                <a href="tel:7036252393" class="bd-contact-detail" style="text-decoration:none;color:inherit;">
                    <i class="fas fa-phone-alt"></i>
                    <span>(703) 625-2393</span>
                </a>
                <a href="mailto:soldbyandy@gmail.com" class="bd-contact-detail" style="text-decoration:none;color:inherit;">
                    <i class="fas fa-envelope"></i>
                    <span>soldbyandy@gmail.com</span>
                </a>
                <a href="index.php#contact_section" class="bd-contact-cta">Get In Touch</a>
            </div>
        </aside>
    </div>
</section>

<script>
// Force navbar to scrolled/dark state on page load
document.addEventListener('DOMContentLoaded', function() {
    var navbar = document.getElementById('modernNavbar');
    if (navbar) navbar.classList.add('sticky');
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
