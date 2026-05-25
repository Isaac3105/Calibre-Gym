<?php
declare(strict_types=1);

function uploadImage(?array $file, string $targetDir, string $fileNamePrefix, ?string $oldPhotoPath = null): ?string {
    if (!$file || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    $check = getimagesize($file['tmp_name']);
    if ($check === false) {
        return null;
    }
    $absoluteTargetDir = __DIR__ . '/../' . ltrim($targetDir, '/');
    if (!is_dir($absoluteTargetDir)) {
        mkdir($absoluteTargetDir, 0777, true);
    }

    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];

    if (!in_array($fileExtension, $allowedExtensions, true)) {
        return null;
    }
    $safePrefix = preg_replace('/[^a-zA-Z0-9_-]/', '_', $fileNamePrefix);
    $newFileName = $safePrefix . '_' . time() . '.' . $fileExtension;
    $destination = $absoluteTargetDir . $newFileName;

    if (move_uploaded_file($file['tmp_name'], $destination)) {
        if (!empty($oldPhotoPath)) {
            $normalizedOldPath = ltrim($oldPhotoPath, './');
            $absoluteOldPath = __DIR__ . '/../' . $normalizedOldPath;
            if (file_exists($absoluteOldPath) && is_file($absoluteOldPath)) {
                unlink($absoluteOldPath);
            }
        }
        
        return './' . ltrim($targetDir, '/') . $newFileName;
    }

    return null;
}
?>
