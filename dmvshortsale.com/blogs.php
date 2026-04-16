<?php
$pageTitle = 'Blog | DMV Short Sale - Andy Kim & Associates';
require_once __DIR__ . '/includes/header.php';

$currentPageNum = isset($_GET['page']) && is_numeric($_GET['page']) && $_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$result = $blog->getAll($currentPageNum, 9);
$posts = $result['posts'];
$totalPages = $result['pages'];

if ($currentPageNum > $totalPages && $totalPages > 0) {
    $currentPageNum = $totalPages;
}
?>

<style>
.blog-hero-section {
    background: linear-gradient(135deg, #1F2937, #4C1D95);
    padding: 160px 0 100px;
    color: #fff;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.blog-hero-container { max-width: 900px; margin: 0 auto; padding: 0 20px; position: relative; z-index: 1; }
.blog-hero-subtitle { font-size: 18px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; color: #8B5CF6; margin-bottom: 15px; }
.blog-hero-title { font-size: 48px; font-weight: 700; margin-bottom: 25px; line-height: 1.2; }
.blog-hero-description { font-size: 18px; max-width: 700px; margin: 0 auto 30px; line-height: 1.6; color: rgba(255, 255, 255, 0.9); font-family: 'Nunito', sans-serif; }

.blog-search-form { max-width: 500px; margin: 0 auto; position: relative; }
.blog-search-input { width: 100%; padding: 15px 30px; border-radius: 50px; border: none; font-size: 16px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1); }
.blog-search-input:focus { outline: none; }
.blog-search-button { position: absolute; right: 6px; top: 6px; background: #8B5CF6; color: #fff; border: none; width: 45px; height: 45px; border-radius: 50%; cursor: pointer; transition: all 0.3s; }
.blog-search-button:hover { background: #7C3AED; }

.blogs-section { padding: 80px 0; background-color: #f8f9fa; }
.blogs-container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }

.blogs-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 30px; margin-bottom: 50px; }
.blog-card { background-color: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05); transition: all 0.3s; height: 100%; display: flex; flex-direction: column; }
.blog-card:hover { transform: translateY(-10px); box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1); }
.blog-card-image-container { position: relative; height: 220px; overflow: hidden; }
.blog-card-image { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
.blog-card:hover .blog-card-image { transform: scale(1.1); }
.blog-card-category { position: absolute; top: 15px; left: 15px; background-color: #8B5CF6; color: #fff; padding: 6px 15px; border-radius: 30px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; z-index: 1; }
.blog-card-content { padding: 25px; flex-grow: 1; display: flex; flex-direction: column; }
.blog-card-meta { display: flex; gap: 20px; margin-bottom: 15px; color: #9CA3AF; font-size: 14px; }
.blog-card-meta i { margin-right: 5px; color: #8B5CF6; }
.blog-card-title { font-size: 20px; line-height: 1.4; margin-bottom: 15px; font-weight: 700; color: #1F2937; }
.blog-card-title a { color: inherit; text-decoration: none; transition: all 0.3s; }
.blog-card-title a:hover { color: #8B5CF6; }
.blog-card-excerpt { color: #6B7280; margin-bottom: 20px; line-height: 1.6; flex-grow: 1; font-family: 'Nunito', sans-serif; }
.blog-card-footer { display: flex; justify-content: space-between; align-items: center; margin-top: auto; }
.blog-read-more-btn { color: #8B5CF6; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; transition: all 0.3s; }
.blog-read-more-btn:hover { color: #EC4899; }
.blog-read-more-btn i { font-size: 12px; transition: transform 0.3s; }
.blog-read-more-btn:hover i { transform: translateX(5px); }

.pagination-container { display: flex; justify-content: center; margin-top: 50px; }
.pagination { display: flex; gap: 10px; align-items: center; }
.pagination a, .pagination span { display: inline-flex; align-items: center; justify-content: center; min-width: 40px; height: 40px; padding: 0 15px; border-radius: 5px; background-color: #fff; color: #6B7280; font-weight: 600; text-decoration: none; transition: all 0.3s; }
.pagination a:hover { background-color: #8B5CF6; color: #fff; }
.pagination .current { background-color: #8B5CF6; color: #fff; }
.pagination .dots { background: none; }

.no-blogs-message { text-align: center; padding: 80px 20px; background-color: #fff; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
.no-blogs-icon { font-size: 60px; color: #8B5CF6; opacity: 0.3; margin-bottom: 25px; }
.no-blogs-title { font-size: 24px; color: #1F2937; margin-bottom: 15px; }
.no-blogs-text { color: #6B7280; max-width: 500px; margin: 0 auto; line-height: 1.6; font-family: 'Nunito', sans-serif; }

.newsletter-section { background: linear-gradient(135deg, #8B5CF6, #EC4899); padding: 80px 0; color: #fff; position: relative; overflow: hidden; }
.newsletter-container { max-width: 900px; margin: 0 auto; padding: 0 20px; position: relative; z-index: 1; text-align: center; }
.newsletter-title { font-size: 32px; font-weight: 700; margin-bottom: 20px; }
.newsletter-description { font-size: 18px; margin-bottom: 30px; opacity: 0.9; font-family: 'Nunito', sans-serif; }
.newsletter-form { max-width: 500px; margin: 0 auto; position: relative; }
.newsletter-input { width: 100%; padding: 15px 140px 15px 25px; border-radius: 50px; border: none; font-size: 16px; }
.newsletter-input:focus { outline: none; }
.newsletter-button { position: absolute; right: 5px; top: 5px; background-color: #F59E0B; color: #fff; border: none; padding: 10px 25px; border-radius: 30px; font-weight: 600; cursor: pointer; transition: all 0.3s; }
.newsletter-button:hover { background-color: #D97706; }

@media (max-width: 768px) {
    .blog-hero-title { font-size: 36px; }
    .blogs-grid { grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); }
    .newsletter-input { padding-right: 25px; }
    .newsletter-button { position: static; width: 100%; margin-top: 10px; }
}
@media (max-width: 576px) {
    .blogs-grid { grid-template-columns: 1fr; }
}
</style>

<!-- Hero Section -->
<section class="blog-hero-section">
    <div class="blog-hero-container">
        <span class="blog-hero-subtitle">Our Insights</span>
        <h1 class="blog-hero-title">Short Sale Blog</h1>
        <p class="blog-hero-description">Stay informed with the latest trends, tips, and insights about short sales, foreclosure alternatives, and financial relief options.</p>
        <form class="blog-search-form" method="get" action="">
            <input type="text" placeholder="Search our blog..." class="blog-search-input" name="search">
            <button type="submit" class="blog-search-button"><i class="fas fa-search"></i></button>
        </form>
    </div>
</section>

<!-- Blog Listing -->
<section class="blogs-section">
    <div class="blogs-container">
        <?php if (!empty($posts)): ?>
            <div class="blogs-grid">
                <?php foreach ($posts as $post): ?>
                    <div class="blog-card">
                        <div class="blog-card-image-container">
                            <div class="blog-card-category">Real Estate</div>
                            <?php if (!empty($post['image'])): ?>
                                <img src="/<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="blog-card-image">
                            <?php else: ?>
                                <img src="https://andykimrealty.com/images/blog_image.jpg" alt="Default Blog Image" class="blog-card-image">
                            <?php endif; ?>
                        </div>
                        <div class="blog-card-content">
                            <div class="blog-card-meta">
                                <span><i class="far fa-calendar-alt"></i> <?php echo date('M j, Y', strtotime($post['created_at'])); ?></span>
                                <span><i class="far fa-user"></i> Andy Kim</span>
                            </div>
                            <h3 class="blog-card-title">
                                <a href="blog_detail.php?id=<?php echo (int)$post['id']; ?>"><?php echo htmlspecialchars($post['title']); ?></a>
                            </h3>
                            <p class="blog-card-excerpt"><?php echo htmlspecialchars(substr(strip_tags($post['content']), 0, 150)) . '...'; ?></p>
                            <div class="blog-card-footer">
                                <a href="blog_detail.php?id=<?php echo (int)$post['id']; ?>" class="blog-read-more-btn">Read More <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
                <div class="pagination-container">
                    <div class="pagination">
                        <?php if ($currentPageNum > 1): ?>
                            <a href="?page=<?php echo $currentPageNum - 1; ?>" class="prev"><i class="fas fa-chevron-left"></i> Prev</a>
                        <?php endif; ?>
                        <?php
                        $range = 2;
                        $startPage = max(1, $currentPageNum - $range);
                        $endPage = min($totalPages, $currentPageNum + $range);
                        if ($startPage > 1) {
                            echo '<a href="?page=1">1</a>';
                            if ($startPage > 2) echo '<span class="dots">...</span>';
                        }
                        for ($i = $startPage; $i <= $endPage; $i++) {
                            if ($i == $currentPageNum) {
                                echo '<span class="current">' . $i . '</span>';
                            } else {
                                echo '<a href="?page=' . $i . '">' . $i . '</a>';
                            }
                        }
                        if ($endPage < $totalPages) {
                            if ($endPage < $totalPages - 1) echo '<span class="dots">...</span>';
                            echo '<a href="?page=' . $totalPages . '">' . $totalPages . '</a>';
                        }
                        if ($currentPageNum < $totalPages) {
                            echo '<a href="?page=' . ($currentPageNum + 1) . '" class="next">Next <i class="fas fa-chevron-right"></i></a>';
                        }
                        ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="no-blogs-message">
                <div class="no-blogs-icon"><i class="fas fa-blog"></i></div>
                <h2 class="no-blogs-title">No Blog Posts Found</h2>
                <p class="no-blogs-text">We're working on creating valuable short sale content for you. Please check back soon for market updates, tips, and strategies.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Newsletter Section -->
<section class="newsletter-section">
    <div class="newsletter-container">
        <h2 class="newsletter-title">Subscribe to Our Newsletter</h2>
        <p class="newsletter-description">Get the latest short sale news, market updates, and exclusive content delivered directly to your inbox</p>
        <form class="newsletter-form" method="post" action="main_form_handler.php">
            <input type="hidden" name="form_type" value="newsletter">
            <input type="email" placeholder="Your email address" class="newsletter-input" name="email" required>
            <button type="submit" class="newsletter-button">Subscribe</button>
        </form>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
