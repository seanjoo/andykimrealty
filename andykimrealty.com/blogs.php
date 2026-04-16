<?php
$pageTitle = 'Blog | Andy Kim & Associates';
require_once __DIR__ . '/includes/header.php';

$currentPageNum = isset($_GET['page']) && is_numeric($_GET['page']) && $_GET['page'] > 0 ? (int)$_GET['page'] : 1;
$result = $blog->getAll($currentPageNum, 9);
$posts = $result['posts'];
$totalPages = $result['pages'];

if ($currentPageNum > $totalPages && $totalPages > 0) {
    $currentPageNum = $totalPages;
}

$defaultThumbs = ['&#127968;', '&#127970;', '&#128200;', '&#127793;', '&#128161;', '&#128202;', '&#127919;', '&#128736;', '&#128187;'];
?>

<style>
/* Blog listing card styles */
.blog-listing .blog-card {
    background: #fff;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    transition: transform 0.3s, box-shadow 0.3s;
    display: flex;
    flex-direction: column;
    height: 100%;
}
.blog-listing .blog-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.12);
}
.blog-listing .blog-card .thumb {
    position: relative;
    height: 220px;
    overflow: hidden;
    background: #f0f3f8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 4rem;
}
.blog-listing .blog-card .thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.blog-listing .blog-card .category-tag {
    display: inline-block;
    background: #27AE60;
    color: #fff;
    padding: 5px 15px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    position: absolute;
    top: 15px;
    left: 15px;
    z-index: 3;
}
.blog-listing .blog-card .card-body {
    padding: 25px;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.blog-listing .blog-card .card-body h3 {
    font-size: 18px;
    font-weight: 700;
    color: #1a2b3c;
    margin-bottom: 10px;
    line-height: 1.4;
}
.blog-listing .blog-card .card-body .meta {
    font-size: 13px;
    color: #999;
    margin-bottom: 12px;
}
.blog-listing .blog-card .card-body .excerpt {
    font-size: 14px;
    color: #666;
    line-height: 1.6;
    margin-bottom: 15px;
    flex: 1;
}
.blog-listing .blog-card .card-body .read-more {
    color: var(--secondary-color, #27AE60);
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    transition: color 0.3s;
}
.blog-listing .blog-card .card-body .read-more:hover {
    color: var(--hover-color, #219150);
}
.blog-card-placeholder {
    height: 220px;
    background: linear-gradient(135deg, #1a2b3c, #2d4a5c);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 3rem;
}

.blog-page-hero {
    background: linear-gradient(rgba(26,43,60,0.85), rgba(26,43,60,0.9)),
                url('/images/hero-banner.jpg') center/cover no-repeat;
    padding: 160px 0 80px;
    text-align: center;
    color: #fff;
}
.blog-page-hero h1 { font-size: 2.5rem; margin-bottom: 15px; }
.blog-page-hero p { font-size: 16px; opacity: 0.9; max-width: 500px; margin: 0 auto 30px; }

.blog-search {
    max-width: 500px;
    margin: 0 auto;
    display: flex;
    gap: 10px;
}
.blog-search input {
    flex: 1;
    padding: 14px 20px;
    border: none;
    border-radius: 50px;
    font-size: 15px;
    font-family: 'Poppins', sans-serif;
    outline: none;
}
.blog-search button {
    padding: 14px 30px;
    background: var(--secondary-color);
    color: #fff;
    border: none;
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s;
}
.blog-search button:hover { background: var(--hover-color); }

.blog-categories {
    display: flex;
    justify-content: center;
    gap: 12px;
    padding: 30px 0;
    flex-wrap: wrap;
}
.blog-categories button {
    padding: 8px 22px;
    border: 2px solid #ddd;
    border-radius: 50px;
    background: #fff;
    cursor: pointer;
    font-family: 'Poppins', sans-serif;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.3s;
}
.blog-categories button:hover,
.blog-categories button.active {
    background: var(--secondary-color);
    color: #fff;
    border-color: var(--secondary-color);
}

.blog-listing {
    padding: 40px 0 100px;
}
.blog-listing .blog-grid {
    margin-top: 0;
}

.pagination {
    display: flex;
    justify-content: center;
    gap: 8px;
    margin-top: 50px;
}
.pagination a, .pagination span {
    width: 42px;
    height: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #ddd;
    border-radius: 50%;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.3s;
}
.pagination a:hover,
.pagination a.active,
.pagination span.current {
    background: var(--secondary-color);
    color: #fff;
    border-color: var(--secondary-color);
}
.pagination span.dots {
    border: none;
    width: auto;
    height: auto;
}

.newsletter {
    background: var(--primary-color);
    padding: 60px 0;
    text-align: center;
    color: #fff;
}
.newsletter h3 { font-size: 28px; margin-bottom: 10px; }
.newsletter p { font-size: 15px; opacity: 0.9; margin-bottom: 25px; }
.newsletter-form {
    display: flex;
    gap: 10px;
    max-width: 450px;
    margin: 0 auto;
}
.newsletter-form input {
    flex: 1;
    padding: 14px 20px;
    border: none;
    border-radius: 50px;
    font-size: 15px;
    font-family: 'Poppins', sans-serif;
}
.newsletter-form button {
    padding: 14px 30px;
    background: var(--secondary-color);
    color: #fff;
    border: none;
    border-radius: 50px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.3s;
}
.newsletter-form button:hover { background: var(--hover-color); }

@media (max-width: 768px) {
    .blog-page-hero h1 { font-size: 2rem; }
    .blog-search { flex-direction: column; }
    .newsletter-form { flex-direction: column; }
}
</style>

<!-- Blog Page Hero -->
<section class="blog-page-hero">
    <h1>Our Blog</h1>
    <p>Stay informed with the latest trends, tips, and insights in real estate</p>
    <div class="blog-search">
        <input type="text" placeholder="Search articles...">
        <button>Search</button>
    </div>
</section>

<!-- Category Filters -->
<div class="blog-categories">
    <button class="active">All</button>
    <button>Real Estate</button>
    <button>Market Updates</button>
    <button>Buying Tips</button>
    <button>Selling Tips</button>
</div>

<!-- Blog Listing -->
<section class="blog-listing">
    <div class="container">
        <?php if (!empty($posts)): ?>
            <div class="blog-grid">
                <?php foreach ($posts as $index => $post): ?>
                    <div class="blog-card">
                        <div class="thumb">
                            <span class="category-tag">Real Estate</span>
                            <?php
                            $hasImage = !empty($post['image']);
                            if ($hasImage): ?>
                                <img src="<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>">
                            <?php else: ?>
                                <div class="blog-card-placeholder" style="height:220px;background:linear-gradient(135deg,#1a2b3c,#2d4a5c);display:flex;align-items:center;justify-content:center;color:#fff;font-size:3rem;">
                                    <i class="fas fa-newspaper"></i>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <h3><?php echo htmlspecialchars($post['title']); ?></h3>
                            <div class="meta">Andy Kim &bull; <?php echo date('F j, Y', strtotime($post['created_at'])); ?></div>
                            <p class="excerpt"><?php echo htmlspecialchars(substr(strip_tags($post['content']), 0, 150)) . '...'; ?></p>
                            <a href="blog_detail.php?id=<?php echo (int)$post['id']; ?>" class="read-more">Read More &#8594;</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($totalPages > 1): ?>
                <div class="pagination">
                    <?php if ($currentPageNum > 1): ?>
                        <a href="?page=<?php echo $currentPageNum - 1; ?>">&#8592;</a>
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
                        echo '<a href="?page=' . ($currentPageNum + 1) . '">&#8594;</a>';
                    }
                    ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div style="text-align:center;padding:80px 20px;">
                <div style="font-size:60px;opacity:0.3;margin-bottom:25px;">&#128221;</div>
                <h2 style="font-size:24px;color:var(--primary-color);margin-bottom:15px;">No Blog Posts Found</h2>
                <p style="color:#666;max-width:500px;margin:0 auto;line-height:1.6;">We're working on creating valuable real estate content for you. Please check back soon for market updates, buying tips, and investment strategies.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Newsletter -->
<section class="newsletter">
    <h3>Stay Updated</h3>
    <p>Subscribe to our newsletter for the latest real estate insights and market updates.</p>
    <form class="newsletter-form" method="post" action="main_form_handler.php">
        <input type="hidden" name="form_type" value="newsletter">
        <input type="email" name="email" placeholder="Enter your email" required>
        <button type="submit">Subscribe</button>
    </form>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Category filter buttons (visual only)
    document.querySelectorAll('.blog-categories button').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.blog-categories button').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
        });
    });
});
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
