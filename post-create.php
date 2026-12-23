<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$categories = $pdo->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $category = (int)($_POST['category_id'] ?? 0);
    $status = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';

    if ($title === '' || $content === '') {
        $error = 'Title and content are required.';
    } else {
        try {
            $image = upload_post_image($_FILES['featured_image'] ?? null);
            $catStmt = $pdo->prepare('SELECT id FROM categories WHERE id = ?');
            $catStmt->execute([$category]);
            $categoryId = $catStmt->fetchColumn() ?: null;
            $slug = slugify($title) . '-' . bin2hex(random_bytes(3));
            $stmt = $pdo->prepare('INSERT INTO posts (user_id, category_id, title, slug, content, featured_image, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([current_user()['id'], $categoryId, $title, $slug, $content, $image, $status]);
            set_flash('success', $status === 'published' ? 'Your post is published.' : 'Draft saved.');
            redirect('dashboard.php');
        } catch (RuntimeException $exception) {
            $error = $exception->getMessage();
        }
    }
}

$pageTitle = 'Write a post';
require __DIR__ . '/includes/header.php';
?>
<div class="post-layout">
    <div class="section-head"><h1 class="page-heading">Write a new story</h1><a href="<?= BASE_URL ?>/dashboard.php">← Dashboard</a></div>
    <div class="panel">
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <div class="field"><label for="title">Post title</label><input id="title" name="title" maxlength="180" required value="<?= e($_POST['title'] ?? '') ?>"></div>
            <div class="field"><label for="category">Category</label><select id="category" name="category_id"><option value="0">Choose a category</option><?php foreach ($categories as $cat): ?><option value="<?= (int)$cat['id'] ?>" <?= (int)($_POST['category_id'] ?? 0) === (int)$cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option><?php endforeach; ?></select></div>
            <div class="field"><label for="featured_image">Featured image <span class="muted">(optional)</span></label><input class="file-input" id="featured_image" name="featured_image" type="file" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG or WEBP. Maximum file size: 3 MB.</small><img id="image-preview" class="image-preview" alt="Selected image preview" hidden></div>
            <div class="field"><label for="content">Your story</label><textarea id="content" name="content" required placeholder="Start writing…"><?= e($_POST['content'] ?? '') ?></textarea><small>Plain text is supported. Keep paragraphs separated with blank lines.</small></div>
            <div class="form-actions"><button class="btn" name="status" value="published">Publish post</button><button class="btn btn-outline" name="status" value="draft">Save draft</button></div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
