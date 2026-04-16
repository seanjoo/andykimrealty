<?php
require_once __DIR__ . '/config.php';
require_once SHARED_PATH . '/Database.php';
require_once SHARED_PATH . '/Blog.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$db = new Database(DB_HOST, DB_NAME, DB_USER, DB_PASS);
$blog = new Blog($db);

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: blogs.php');
    exit;
}

$postId = (int)$_GET['id'];
$post = $blog->getById($postId);

if (!$post) {
    header('Location: blogs.php');
    exit;
}

$relatedPosts = $blog->getRelated($postId, 3);
$prevNext = $blog->getPrevNext($postId);
$pageTitle = htmlspecialchars($post['title']) . ' | DMV Short Sale';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $pageTitle; ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;900&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root {
    --primary-color: #8B5CF6;
    --primary-dark: #7C3AED;
    --accent-color: #EC4899;
    --text-dark: #1F2937;
    --text-medium: #4B5563;
    --text-light: #9CA3AF;
    --bg-light: #f8f9fa;
    --shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    --transition: all 0.3s ease;
    --border-radius: 12px;
}
* { margin: 0; padding: 0; box-sizing: border-box; }
body { font-family: 'Nunito', sans-serif; color: var(--text-medium); background-color: #f8f9fc; line-height: 1.6; }
h1, h2, h3, h4, h5, h6 { font-family: 'Montserrat', sans-serif; font-weight: 700; color: var(--text-dark); }
a { text-decoration: none; color: inherit; transition: var(--transition); }
img { max-width: 100%; height: auto; display: block; }

.blog-hero { position: relative; height: 70vh; min-height: 400px; background-color: #1F2937; color: #fff; overflow: hidden; margin-bottom: 60px; clip-path: polygon(0 0, 100% 0, 100% 85%, 0 100%); }
.blog-hero-image { position: absolute; top: 0; left: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.7; }
.blog-hero-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(135deg, rgba(31, 41, 55, 0.8) 0%, rgba(139, 92, 246, 0.6) 100%); }
.blog-hero-content { position: relative; z-index: 1; max-width: 900px; margin: 0 auto; padding: 0 20px; display: flex; flex-direction: column; justify-content: center; height: 100%; }
.blog-hero-category { display: inline-block; background: var(--accent-color); color: #fff; padding: 8px 20px; border-radius: 30px; font-size: 0.85rem; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 20px; width: fit-content; }
.blog-hero h1 { font-size: 3rem; line-height: 1.2; margin-bottom: 20px; color: #fff; }
.blog-hero-meta { display: flex; gap: 25px; color: rgba(255, 255, 255, 0.8); font-size: 0.95rem; }
.blog-hero-meta i { margin-right: 8px; color: var(--accent-color); }

.blog-detail-container { max-width: 1200px; margin: 0 auto; padding: 0 20px; }
.blog-detail-layout { display: grid; grid-template-columns: 1fr 350px; gap: 40px; }
.blog-content-main { background: #fff; border-radius: var(--border-radius); padding: 50px; box-shadow: var(--shadow); margin-bottom: 40px; }
.blog-content-main p { font-size: 1.1rem; line-height: 1.8; margin-bottom: 20px; color: var(--text-medium); }
.blog-content-main h2, .blog-content-main h3 { margin: 30px 0 15px; }
.blog-content-main img { border-radius: 8px; margin: 20px 0; }

.blog-nav { display: flex; justify-content: space-between; margin: 40px 0; gap: 20px; }
.blog-nav-link { flex: 1; background: #fff; padding: 20px; border-radius: var(--border-radius); box-shadow: var(--shadow); transition: var(--transition); text-decoration: none; }
.blog-nav-link:hover { transform: translateY(-5px); box-shadow: 0 15px 35px rgba(0,0,0,0.12); }
.blog-nav-label { font-size: 0.85rem; color: var(--text-light); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; }
.blog-nav-title { font-family: 'Montserrat', sans-serif; font-size: 1rem; color: var(--text-dark); font-weight: 600; }
.blog-nav-link.next { text-align: right; }

.blog-share { display: flex; gap: 10px; margin: 30px 0; }
.blog-share a { width: 40px; height: 40px; border-radius: 50%; background: var(--bg-light); display: flex; align-items: center; justify-content: center; color: var(--text-medium); transition: var(--transition); }
.blog-share a:hover { background: var(--primary-color); color: #fff; }

.sidebar-card { background: #fff; border-radius: var(--border-radius); padding: 30px; box-shadow: var(--shadow); margin-bottom: 30px; }
.sidebar-card h3 { font-size: 1.3rem; margin-bottom: 20px; padding-bottom: 15px; border-bottom: 2px solid var(--primary-color); }
.related-post { display: flex; gap: 15px; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #eee; text-decoration: none; }
.related-post:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
.related-post-image { width: 80px; height: 80px; border-radius: 8px; overflow: hidden; flex-shrink: 0; }
.related-post-image img { width: 100%; height: 100%; object-fit: cover; }
.related-post-title { font-family: 'Montserrat', sans-serif; font-size: 0.95rem; color: var(--text-dark); font-weight: 600; margin-bottom: 5px; }
.related-post-title:hover { color: var(--primary-color); }
.related-post-date { font-size: 0.8rem; color: var(--text-light); }

.back-to-blog { display: inline-flex; align-items: center; gap: 8px; color: var(--primary-color); font-weight: 600; margin-bottom: 30px; }
.back-to-blog:hover { color: var(--primary-dark); }

@media (max-width: 992px) {
    .blog-detail-layout { grid-template-columns: 1fr; }
    .blog-hero h1 { font-size: 2rem; }
    .blog-content-main { padding: 30px; }
}
@media (max-width: 768px) {
    .blog-hero { height: 50vh; clip-path: polygon(0 0, 100% 0, 100% 92%, 0 100%); }
    .blog-nav { flex-direction: column; }
}
</style>
</head>
<body>

<!-- Hero Banner -->
<div class="blog-hero">
    <?php if (!empty($post['image'])): ?>
        <img src="/<?php echo htmlspecialchars($post['image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="blog-hero-image">
    <?php endif; ?>
    <div class="blog-hero-overlay"></div>
    <div class="blog-hero-content">
        <span class="blog-hero-category">Real Estate</span>
        <h1><?php echo htmlspecialchars($post['title']); ?></h1>
        <div class="blog-hero-meta">
            <span><i class="far fa-calendar-alt"></i> <?php echo date('F j, Y', strtotime($post['created_at'])); ?></span>
            <span><i class="far fa-user"></i> Andy Kim</span>
        </div>
    </div>
</div>

<div class="blog-detail-container">
    <a href="blogs.php" class="back-to-blog"><i class="fas fa-arrow-left"></i> Back to Blog</a>

    <div class="blog-detail-layout">
        <div>
            <article class="blog-content-main">
                <?php echo $post['content']; ?>
            </article>

            <div class="sidebar-card">
                <h3>Share This Post</h3>
                <div class="blog-share">
                    <a href="#" title="Share on Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" title="Share on Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" title="Share on LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    <a href="#" title="Share via Email"><i class="fas fa-envelope"></i></a>
                </div>
            </div>

            <div class="blog-nav">
                <?php if ($prevNext['prev']): ?>
                    <a href="blog_detail.php?id=<?php echo (int)$prevNext['prev']['id']; ?>" class="blog-nav-link prev">
                        <div class="blog-nav-label"><i class="fas fa-arrow-left"></i> Previous</div>
                        <div class="blog-nav-title"><?php echo htmlspecialchars($prevNext['prev']['title']); ?></div>
                    </a>
                <?php else: ?>
                    <div></div>
                <?php endif; ?>

                <?php if ($prevNext['next']): ?>
                    <a href="blog_detail.php?id=<?php echo (int)$prevNext['next']['id']; ?>" class="blog-nav-link next">
                        <div class="blog-nav-label">Next <i class="fas fa-arrow-right"></i></div>
                        <div class="blog-nav-title"><?php echo htmlspecialchars($prevNext['next']['title']); ?></div>
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <aside>
            <div class="sidebar-card">
                <h3>Related Posts</h3>
                <?php if (!empty($relatedPosts)): ?>
                    <?php foreach ($relatedPosts as $related): ?>
                        <a href="blog_detail.php?id=<?php echo (int)$related['id']; ?>" class="related-post">
                            <div class="related-post-image">
                                <?php if (!empty($related['image'])): ?>
                                    <img src="uploads/blog/<?php echo htmlspecialchars($related['image']); ?>" alt="<?php echo htmlspecialchars($related['title']); ?>">
                                <?php else: ?>
                                    <img src="https://andykimrealty.com/images/blog_image.jpg" alt="Blog Image">
                                <?php endif; ?>
                            </div>
                            <div>
                                <div class="related-post-title"><?php echo htmlspecialchars($related['title']); ?></div>
                                <div class="related-post-date"><i class="far fa-calendar-alt"></i> <?php echo date('M j, Y', strtotime($related['created_at'])); ?></div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No related posts yet.</p>
                <?php endif; ?>
            </div>
        </aside>
    </div>
</div>

<br><br>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
