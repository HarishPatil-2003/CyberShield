<?php
/**
 * CyberShield - Global Helper Functions
 */

if (!function_exists('url')) {
    /**
     * Generate an absolute application URL.
     */
    function url(string $path = ''): string
    {
        return APP_URL . '/' . ltrim($path, '/');
    }
}

if (!function_exists('asset')) {
    /**
     * Generate an absolute asset URL.
     */
    function asset(string $path): string
    {
        return ASSET_URL . '/' . ltrim($path, '/');
    }
}

if (!function_exists('e')) {
    /**
     * HTML-escape a string.
     */
    function e(mixed $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    }
}

if (!function_exists('flash')) {
    /**
     * Retrieve and display flash messages.
     */
    function flash(string $type = ''): array
    {
        if ($type) {
            return Session::getFlash($type);
        }
        return Session::getAllFlash();
    }
}

if (!function_exists('csrf_field')) {
    /**
     * Generate a hidden CSRF input field.
     */
    function csrf_field(): string
    {
        $token = CsrfHelper::getToken();
        return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . e($token) . '">';
    }
}

if (!function_exists('csrf_token')) {
    /**
     * Get CSRF token value.
     */
    function csrf_token(): string
    {
        return CsrfHelper::getToken();
    }
}

if (!function_exists('redirect')) {
    function redirect(string $url): void
    {
        Response::redirect($url);
    }
}

if (!function_exists('time_ago')) {
    /**
     * Human-readable time difference.
     */
    function time_ago(string $datetime): string
    {
        $time = strtotime($datetime);
        $diff = time() - $time;

        if ($diff < 60) return 'just now';
        if ($diff < 3600) return floor($diff / 60) . ' min ago';
        if ($diff < 86400) return floor($diff / 3600) . ' hr ago';
        if ($diff < 604800) return floor($diff / 86400) . ' days ago';
        if ($diff < 2592000) return floor($diff / 604800) . ' weeks ago';
        if ($diff < 31536000) return floor($diff / 2592000) . ' months ago';
        return floor($diff / 31536000) . ' years ago';
    }
}

if (!function_exists('format_seconds')) {
    /**
     * Format seconds to MM:SS or HH:MM:SS.
     */
    function format_seconds(int $seconds): string
    {
        if ($seconds < 3600) {
            return sprintf('%02d:%02d', intdiv($seconds, 60), $seconds % 60);
        }
        return sprintf('%02d:%02d:%02d', intdiv($seconds, 3600), intdiv($seconds % 3600, 60), $seconds % 60);
    }
}

if (!function_exists('truncate')) {
    /**
     * Truncate text to a given length.
     */
    function truncate(string $text, int $length = 100, string $suffix = '...'): string
    {
        $plain = strip_tags($text);
        if (mb_strlen($plain) <= $length) return $plain;
        return mb_substr($plain, 0, $length) . $suffix;
    }
}

if (!function_exists('generate_token')) {
    /**
     * Generate a cryptographically secure random token.
     */
    function generate_token(int $length = 32): string
    {
        return bin2hex(random_bytes($length));
    }
}

if (!function_exists('risk_color')) {
    /**
     * Return Bootstrap color class for a risk level string.
     */
    function risk_color(string $level): string
    {
        return match (strtolower($level)) {
            'low'      => 'success',
            'medium'   => 'warning',
            'high'     => 'danger',
            'critical' => 'danger',
            default    => 'secondary',
        };
    }
}

if (!function_exists('risk_icon')) {
    function risk_icon(string $level): string
    {
        return match (strtolower($level)) {
            'low'      => 'fa-shield-check',
            'medium'   => 'fa-exclamation-triangle',
            'high'     => 'fa-times-circle',
            'critical' => 'fa-skull-crossbones',
            default    => 'fa-question-circle',
        };
    }
}

if (!function_exists('difficulty_badge')) {
    /**
     * Return a styled difficulty badge HTML.
     */
    function difficulty_badge(string $difficulty): string
    {
        $map = [
            'beginner'     => ['success', 'Beginner'],
            'intermediate' => ['warning', 'Intermediate'],
            'advanced'     => ['danger',  'Advanced'],
            'easy'         => ['success', 'Easy'],
            'medium'       => ['warning', 'Medium'],
            'hard'         => ['danger',  'Hard'],
        ];
        [$color, $label] = $map[strtolower($difficulty)] ?? ['secondary', ucfirst($difficulty)];
        return "<span class=\"badge bg-{$color}\">{$label}</span>";
    }
}

if (!function_exists('avatar_url')) {
    /**
     * Get the full URL to a user's avatar.
     */
    function avatar_url(string $avatar = 'default.png'): string
    {
        if (filter_var($avatar, FILTER_VALIDATE_URL)) {
            return $avatar;
        }
        $file = PUBLIC_PATH . '/assets/uploads/avatars/' . $avatar;
        if (file_exists($file)) {
            return asset('uploads/avatars/' . $avatar);
        }
        return asset('img/default-avatar.png');
    }
}

if (!function_exists('xp_to_level')) {
    /**
     * Compute user level from XP.
     */
    function xp_to_level(int $xp): int
    {
        return max(1, (int) floor(sqrt($xp / 100)) + 1);
    }
}

if (!function_exists('xp_progress')) {
    /**
     * Get XP progress percentage within current level.
     */
    function xp_progress(int $xp): int
    {
        $level        = xp_to_level($xp);
        $levelXpStart = (($level - 1) ** 2) * 100;
        $levelXpEnd   = ($level ** 2) * 100;
        $range        = $levelXpEnd - $levelXpStart;
        if ($range <= 0) return 100;
        return (int) min(100, (($xp - $levelXpStart) / $range) * 100);
    }
}

if (!function_exists('setting')) {
    /**
     * Get a platform setting from DB (cached in session).
     */
    function setting(string $key, mixed $default = null): mixed
    {
        $settings = Session::get('_settings', []);
        if (empty($settings)) {
            try {
                $db   = Database::getInstance();
                $rows = $db->query("SELECT setting_key, setting_value FROM settings")->fetchAll();
                foreach ($rows as $row) {
                    $settings[$row['setting_key']] = $row['setting_value'];
                }
                Session::set('_settings', $settings);
            } catch (Exception $e) {
                return $default;
            }
        }
        return $settings[$key] ?? $default;
    }
}

if (!function_exists('is_auth')) {
    function is_auth(): bool
    {
        return Session::has('user_id');
    }
}

if (!function_exists('current_user')) {
    function current_user(): ?array
    {
        return Session::get('user');
    }
}

if (!function_exists('is_admin')) {
    function is_admin(): bool
    {
        $user = current_user();
        return $user && isset($user['role_id']) && (int)$user['role_id'] === 1;
    }
}

if (!function_exists('active_route')) {
    /**
     * Return 'active' CSS class if current URI matches.
     */
    function active_route(string $path): string
    {
        $current = strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
        return $current === $path ? 'active' : '';
    }
}

if (!function_exists('active_route_prefix')) {
    function active_route_prefix(string $prefix): string
    {
        $current = $_SERVER['REQUEST_URI'] ?? '/';
        return str_starts_with($current, $prefix) ? 'active' : '';
    }
}
