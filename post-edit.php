<?php
require_once __DIR__ . '/includes/functions.php';
require_login();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$stmt = $pdo->prepare('SELECT * FROM posts WHERE id = ?');
$stmt->execute([$id]);
$post = $stmt->fetch();
if (!$post || (!is_admin() && (int)$post['user_id'] !== (int)current_user()['id'])) {
    http_response_code(404);
    exit('Post not found.');
}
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
        $newImage = null;
        try {
            $newImage = upload_post_image($_FILES['featured_image'] ?? null);
            $catStmt = $pdo->prepare('SELECT id FROM categories WHERE id = ?');
            $catStmt->execute([$category]);
            $categoryId = $catStmt->fetchColumn() ?: null;
            if ($newImage !== null) {
                $update = $pdo->prepare('UPDATE posts SET title = ?, category_id = ?, content = ?, featured_image = ?, status = ? WHERE id = ?');
                $update->execute([$title, $categoryId, $content, $newImage, $status, $id]);
                delete_post_image($post['featured_image'] ?? null);
                $post['featured_image'] = $newImage;
            } else {
                $update = $pdo->prepare('UPDATE posts SET title = ?, category_id = ?, content = ?, status = ? WHERE id = ?');
                $update->execute([$title, $categoryId, $content, $status, $id]);
            }
            set_flash('success', 'Post updated.');
            redirect('dashboard.php');
        } catch (RuntimeException $exception) {
            $error = $exception->getMessage();
            if ($newImage !== null) delete_post_image($newImage);
        }
    }
}

$pageTitle = 'Edit post';
require __DIR__ . '/includes/header.php';
?>
<div class="post-layout">
    <div class="section-head"><h1 class="page-heading">Edit story</h1><a href="<?= BASE_URL ?>/dashboard.php">← Dashboard</a></div>
    <div class="panel">
        <?php if ($error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <div class="field"><label for="title">Post title</label><input id="title" name="title" maxlength="180" required value="<?= e($_POST['title'] ?? $post['title']) ?>"></div>
            <div class="field"><label for="category">Category</label><select id="category" name="category_id"><option value="0">Choose a category</option><?php foreach ($categories as $cat): ?><option value="<?= (int)$cat['id'] ?>" <?= (int)($_POST['category_id'] ?? $post['category_id']) === (int)$cat['id'] ? 'selected' : '' ?>><?= e($cat['name']) ?></option><?php endforeach; ?></select></div>
            <div class="field"><label for="featured_image">Replace featured image <span class="muted">(optional)</span></label><?php if (!empty($post['featured_image'])): ?><img class="current-post-image" src="<?= BASE_URL ?>/uploads/posts/<?= e($post['featured_image']) ?>" alt="Current featured image"><?php else: ?><p class="muted">This post does not have a featured image yet.</p><?php endif; ?><input class="file-input" id="featured_image" name="featured_image" type="file" accept="image/jpeg,image/png,image/webp"><small>Choose a new image to replace the current one. Leave empty to keep it. JPG, PNG or WEBP; maximum 3 MB.</small><img id="image-preview" class="image-preview" alt="New image preview" hidden></div>
            <div class="field"><label for="content">Your story</label><textarea id="content" name="content" required><?= e($_POST['content'] ?? $post['content']) ?></textarea></div>
            <div class="form-actions"><button class="btn" name="status" value="published">Publish</button><button class="btn btn-outline" name="status" value="draft">Save draft</button></div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
