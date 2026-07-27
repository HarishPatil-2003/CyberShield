<?php
/**
 * CyberShield - Security Helper
 */

class SecurityHelper
{
    /**
     * Hash a password using bcrypt.
     */
    public static function hashPassword(string $password): string
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    /**
     * Verify a password against a hash.
     */
    public static function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    /**
     * Validate password strength.
     * Min 8 chars, at least one uppercase, one lowercase, one digit, one special char.
     */
    public static function validatePassword(string $password): array
    {
        $errors = [];
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters long.';
        }
        if (!preg_match('/[A-Z]/', $password)) {
            $errors[] = 'Password must contain at least one uppercase letter.';
        }
        if (!preg_match('/[a-z]/', $password)) {
            $errors[] = 'Password must contain at least one lowercase letter.';
        }
        if (!preg_match('/[0-9]/', $password)) {
            $errors[] = 'Password must contain at least one number.';
        }
        if (!preg_match('/[^a-zA-Z0-9]/', $password)) {
            $errors[] = 'Password must contain at least one special character.';
        }
        return $errors;
    }

    /**
     * Sanitize a string against XSS.
     */
    public static function xss(string $value): string
    {
        return htmlspecialchars(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }

    /**
     * Validate and sanitize an email address.
     */
    public static function email(string $email): string|false
    {
        return filter_var(trim($email), FILTER_VALIDATE_EMAIL);
    }

    /**
     * Validate an integer.
     */
    public static function int(mixed $value): int|false
    {
        return filter_var($value, FILTER_VALIDATE_INT);
    }

    /**
     * Check if request rate limit is exceeded.
     * Returns true if request should be blocked.
     */
    public static function rateLimitExceeded(string $key, int $max, int $window): bool
    {
        $sessionKey = '_rate_' . $key;
        $now        = time();
        $data       = Session::get($sessionKey, ['count' => 0, 'start' => $now]);

        if ($now - $data['start'] > $window) {
            // Reset window
            $data = ['count' => 1, 'start' => $now];
        } else {
            $data['count']++;
        }

        Session::set($sessionKey, $data);
        return $data['count'] > $max;
    }

    /**
     * Generate a secure random certificate ID.
     */
    public static function certId(): string
    {
        return strtoupper('CS-' . bin2hex(random_bytes(6)) . '-' . date('Y'));
    }

    /**
     * Set secure cookie.
     */
    public static function setCookie(string $name, string $value, int $expire = 0): void
    {
        setcookie($name, $value, [
            'expires'  => $expire,
            'path'     => '/',
            'secure'   => isset($_SERVER['HTTPS']),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    /**
     * Set security headers.
     */
    public static function setSecurityHeaders(): void
    {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
        header("Content-Security-Policy: default-src 'self' 'unsafe-inline' 'unsafe-eval' https: data:;");
    }

    /**
     * Validate uploaded file.
     */
    public static function validateUpload(array $file, array $allowedTypes = [], int $maxSize = 0): array
    {
        $errors = [];
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'File upload error (code ' . $file['error'] . ').';
            return $errors;
        }
        if ($maxSize > 0 && $file['size'] > $maxSize) {
            $errors[] = 'File is too large. Maximum size: ' . round($maxSize / 1048576, 1) . ' MB.';
        }
        if (!empty($allowedTypes)) {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime  = $finfo->file($file['tmp_name']);
            if (!in_array($mime, $allowedTypes, true)) {
                $errors[] = 'Invalid file type: ' . $mime;
            }
        }
        return $errors;
    }
}
