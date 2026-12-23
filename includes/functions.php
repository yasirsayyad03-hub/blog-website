<?php
require_once __DIR__ . '/../config.php';

function e(?string $value): string { return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function redirect(string $path): never { header('Location: ' . BASE_URL . '/' . ltrim($path, '/')); exit; }
function is_logged_in(): bool { return isset($_SESSION['user']['id']); }
function current_user(): ?array { return $_SESSION['user'] ?? null; }
function is_admin(): bool { return is_logged_in() && (current_user()['role'] ?? '') === 'admin'; }
function require_login(): void { if (!is_logged_in()) { set_flash('error', 'Please log in to continue.'); redirect('login.php'); } }
function require_admin(): void { require_login(); if (!is_admin()) { http_response_code(403); exit('Access denied.'); } }
function set_flash(string $type, string $message): void { $_SESSION['flash'] = ['type' => $type, 'message' => $message]; }
function get_flash(): ?array { $flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $flash; }
function csrf_token(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32)); return $_SESSION['csrf']; }
function verify_csrf(): void { if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) { http_response_code(419); exit('Invalid or expired form token. Please go back and try again.'); } }
function slugify(string $text): string { $text = strtolower(trim($text)); $text = preg_replace('/[^a-z0-9]+/', '-', $text); return trim($text, '-') ?: 'post'; }
function excerpt(string $text, int $length = 150): string { $text = trim(strip_tags($text)); return mb_strlen($text) > $length ? mb_substr($text, 0, $length) . '…' : $text; }


/** Save a validated post image and return its generated filename. */
function upload_post_image(?array $file): ?string
{
    if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('The image could not be uploaded. Please try again.');
    }
    if (!isset($file['tmp_name'], $file['size']) || !is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('Invalid image upload.');
    }
    if ((int)$file['size'] > 3 * 1024 * 1024) {
        throw new RuntimeException('Please choose an image smaller than 3 MB.');
    }

    $info = @getimagesize($file['tmp_name']);
    if ($info === false) {
        throw new RuntimeException('The selected file is not a valid image.');
    }
    $allowed = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    $imageType = $info[2] ?? 0;
    if (!isset($allowed[$imageType])) {
        throw new RuntimeException('Only JPG, PNG, and WEBP images are supported.');
    }
    if (($info[0] * $info[1]) > 25000000) {
        throw new RuntimeException('The image dimensions are too large. Please use a smaller image.');
    }

    $directory = dirname(__DIR__) . '/uploads/posts';
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) {
        throw new RuntimeException('The image upload folder could not be created.');
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$imageType];
    if (!move_uploaded_file($file['tmp_name'], $directory . '/' . $filename)) {
        throw new RuntimeException('The image could not be saved. Check folder permissions.');
    }
    return $filename;
}

/** Remove an image owned by the blog uploads folder. */
function delete_post_image(?string $filename): void
{
    if (!$filename || basename($filename) !== $filename) {
        return;
    }
    $path = dirname(__DIR__) . '/uploads/posts/' . $filename;
    if (is_file($path)) {
        @unlink($path);
    }
}
