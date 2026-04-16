<?php
require_once __DIR__ . '/../config.php';
require_once SHARED_PATH . '/Database.php';

$isCli = (php_sapi_name() === 'cli');
if (!$isCli) {
    $key = $_GET['key'] ?? '';
    if (!hash_equals(MIGRATION_KEY, $key)) {
        die('403 Forbidden');
    }
}

$db = new Database(DB_HOST, DB_NAME, DB_USER, DB_PASS);
$pdo = $db->getPdo();

// Get all blog posts
$posts = $pdo->query("SELECT id, content, title, excerpt FROM blogs")->fetchAll(PDO::FETCH_ASSOC);

$replacements = [
    "\xC3\xA2\xE2\x82\xAC\xE2\x84\xA2" => "'",   // â€™
    "\xC3\xA2\xE2\x82\xAC\xC5\x93"     => '"',    // â€œ
    "\xC3\xA2\xE2\x82\xAC\xC2\x9D"     => '"',    // â€ (right double quote)
    "\xC3\xA2\xE2\x82\xAC\xE2\x80\x9D" => '"',
    "\xC3\xA2\xE2\x82\xAC\xE2\x80\x9C" => '—',   // â€"
    "\xC3\xA2\xE2\x82\xAC\xE2\x80\x93" => '–',
    "\xC3\xA2\xE2\x82\xAC\xC2\xA2"     => '•',    // â€¢
    "\xC3\xA2\xE2\x82\xAC\xCB\x9C"     => "'",    // â€˜
    "\xC3\x82"                           => '',     // Â
];

// Also try simple string replacements
$simpleReplacements = [
    'â€™' => "'",
    'â€œ' => '"',
    'â€' => '"',
    'â€"' => '—',
    'â€"' => '–',
    'â€¢' => '•',
    'â€˜' => "'",
    'Â'   => '',
    "\r\n" => "\n",
];

$stmt = $pdo->prepare("UPDATE blogs SET content = :content, title = :title, excerpt = :excerpt WHERE id = :id");

$fixed = 0;
foreach ($posts as $post) {
    $content = $post['content'];
    $title = $post['title'];
    $excerpt = $post['excerpt'];

    // Apply both replacement sets
    foreach ($replacements as $search => $replace) {
        $content = str_replace($search, $replace, $content);
        $title = str_replace($search, $replace, $title);
        $excerpt = str_replace($search, $replace, $excerpt);
    }
    foreach ($simpleReplacements as $search => $replace) {
        $content = str_replace($search, $replace, $content);
        $title = str_replace($search, $replace, $title);
        $excerpt = str_replace($search, $replace, $excerpt);
    }

    // Wrap plain text paragraphs in <p> tags if content doesn't have HTML structure
    if (strpos($content, '<p>') === false && strpos($content, '<div>') === false) {
        $paragraphs = preg_split('/\n\s*\n/', $content);
        $paragraphs = array_filter(array_map('trim', $paragraphs));
        $content = '<p>' . implode("</p>\n<p>", $paragraphs) . '</p>';
    }

    if ($content !== $post['content'] || $title !== $post['title'] || $excerpt !== $post['excerpt']) {
        $stmt->execute([
            'content' => $content,
            'title' => $title,
            'excerpt' => $excerpt,
            'id' => $post['id'],
        ]);
        $fixed++;
    }
}

echo "<h1>Encoding Fix</h1>";
echo "<p>Fixed {$fixed} out of " . count($posts) . " posts.</p>";
