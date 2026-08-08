<?php
/**
 * Secure image upload helper.
 * Returns: new filename on success, '' if no file provided, false on error.
 */
declare(strict_types=1);

function handle_upload(string $field, string $subdir): string|false
{
    if (empty($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ''; // nothing uploaded — not an error
    }
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    if ($f['size'] > 3 * 1024 * 1024) { // 3MB
        return false;
    }
    // Validate real MIME type from file contents (not the client-sent header)
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($f['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];
    if (!isset($allowed[$mime])) {
        return false;
    }
    $ext  = $allowed[$mime];
    $name = date('Ymd') . '-' . bin2hex(random_bytes(8)) . '.' . $ext;
    $dir  = __DIR__ . '/../../uploads/' . $subdir;
    if (!is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
    $dest = $dir . '/' . $name;
    if (!move_uploaded_file($f['tmp_name'], $dest)) {
        return false;
    }
    @chmod($dest, 0644);
    return $name;
}
