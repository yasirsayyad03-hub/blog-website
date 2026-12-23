<?php
require_once __DIR__ . '/includes/functions.php';
$categoryId = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT) ?: 0;
$search = trim($_GET['q'] ?? '');
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$sql = "SELECT p.id,p.title,p.slug,p.content,p.featured_image,p.created_at,u.name AS author,c.name AS category FROM posts p JOIN users u ON u.id=p.user_id LEFT JOIN categories c ON c.id=p.category_id WHERE p.status='published'";
$params = [];
if ($categoryId) { $sql .= ' AND p.category_id = ?'; $params[] = $categoryId; }
if ($search !== '') { $sql .= ' AND (p.title LIKE ? OR p.content LIKE ?)'; $params[] = '%' . $search . '%'; $params[] = '%' . $search . '%'; }
$sql .= ' ORDER BY p.created_at DESC LIMIT 30';
$stmt = $pdo->prepare($sql); $stmt->execute($params); $posts = $stmt->fetchAll();
$pageTitle = 'Explore articles'; require __DIR__ . '/includes/header.php';
?>
<section class="hero"><span class="eyebrow">A space for good ideas</span><h1>Stories, insights &amp; ideas worth sharing.</h1><p>Discover thoughtful writing from our community. Read, learn, and share what matters to you.</p><?php if (is_logged_in()): ?><a class="btn" href="<?= BASE_URL ?>/post-create.php">Write a story <span>→</span></a><?php else: ?><a class="btn" href="<?= BASE_URL ?>/register.php">Start writing <span>→</span></a><?php endif; ?></section>
<div class="section-head"><h2>Latest stories</h2><form class="search-row" method="get"><input class="search-input" type="search" name="q" placeholder="Search articles…" value="<?= e($search) ?>"><button class="btn btn-small">Search</button></form></div>
<div class="filters"><a class="filter <?= !$categoryId ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php">All topics</a><?php foreach ($categories as $cat): ?><a class="filter <?= $categoryId === (int)$cat['id'] ? 'active' : '' ?>" href="?category=<?= (int)$cat['id'] ?>"><?= e($cat['name']) ?></a><?php endforeach; ?></div>
<?php if ($posts): ?><div class="post-grid"><?php foreach ($posts as $post): ?><article class="post-card"><?php if (!empty($post['featured_image'])): ?><a class="post-card-image-link" href="<?= BASE_URL ?>/post.php?id=<?= (int)$post['id'] ?>"><img class="post-card-image" src="<?= BASE_URL ?>/uploads/posts/<?= e($post['featured_image']) ?>" alt="<?= e($post['title']) ?>" loading="lazy"></a><?php endif; ?><div><?php if ($post['category']): ?><span class="tag"><?= e($post['category']) ?></span><?php endif; ?><h3><a href="<?= BASE_URL ?>/post.php?id=<?= (int)$post['id'] ?>"><?= e($post['title']) ?></a></h3><p><?= e(excerpt($post['content'])) ?></p></div><div class="post-meta"><span><?= e($post['author']) ?></span><span>·</span><span><?= date('M j, Y', strtotime($post['created_at'])) ?></span></div></article><?php endforeach; ?></div><?php else: ?><div class="empty">No published stories found. Try another search or category.</div><?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
