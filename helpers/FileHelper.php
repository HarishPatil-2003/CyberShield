<?php
/**
 * CyberShield - File Upload Helper
 */

class FileHelper
{
    /**
     * Upload an avatar image. Returns the new filename or false on failure.
     */
    public static function uploadAvatar(array $file): string|false
    {
        $errors = SecurityHelper::validateUpload(
            $file,
            ALLOWED_IMAGE_TYPES,
            MAX_UPLOAD_SIZE
        );

        if (!empty($errors)) {
            return false;
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename  = 'avatar_' . bin2hex(random_bytes(8)) . '.' . strtolower($extension);
        $dest      = UPLOAD_PATH . '/avatars/' . $filename;

        if (!is_dir(UPLOAD_PATH . '/avatars')) {
            mkdir(UPLOAD_PATH . '/avatars', 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            // Resize to 200x200 if GD is available
            self::resizeImage($dest, 200, 200);
            return $filename;
        }

        return false;
    }

    /**
     * Resize an image using GD (if available).
     */
    private static function resizeImage(string $path, int $width, int $height): void
    {
        if (!extension_loaded('gd')) return;

        $info = @getimagesize($path);
        if (!$info) return;

        [$origW, $origH, $type] = $info;

        $src = match ($type) {
            IMAGETYPE_JPEG => imagecreatefromjpeg($path),
            IMAGETYPE_PNG  => imagecreatefrompng($path),
            IMAGETYPE_WEBP => imagecreatefromwebp($path),
            IMAGETYPE_GIF  => imagecreatefromgif($path),
            default        => null,
        };

        if (!$src) return;

        $dst = imagecreatetruecolor($width, $height);

        // Preserve transparency for PNG/GIF
        if (in_array($type, [IMAGETYPE_PNG, IMAGETYPE_GIF])) {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            $transparent = imagecolorallocatealpha($dst, 255, 255, 255, 127);
            imagefilledrectangle($dst, 0, 0, $width, $height, $transparent);
        }

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $width, $height, $origW, $origH);

        match ($type) {
            IMAGETYPE_JPEG => imagejpeg($dst, $path, 85),
            IMAGETYPE_PNG  => imagepng($dst, $path, 8),
            IMAGETYPE_WEBP => imagewebp($dst, $path, 85),
            IMAGETYPE_GIF  => imagegif($dst, $path),
            default        => null,
        };

        imagedestroy($src);
        imagedestroy($dst);
    }

    /**
     * Delete a file safely (does not delete default files).
     */
    public static function deleteFile(string $filename, string $subfolder = 'avatars'): bool
    {
        if ($filename === 'default.png') return false;
        $path = UPLOAD_PATH . '/' . $subfolder . '/' . basename($filename);
        if (file_exists($path)) {
            return unlink($path);
        }
        return false;
    }
}
