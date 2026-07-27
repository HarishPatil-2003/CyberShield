<?php
/**
 * CyberShield - CSRF Protection Helper
 */

class CsrfHelper
{
    /**
     * Get or generate the CSRF token for this session.
     */
    public static function getToken(): string
    {
        if (!Session::has(CSRF_TOKEN_NAME)) {
            Session::set(CSRF_TOKEN_NAME, bin2hex(random_bytes(32)));
        }
        return Session::get(CSRF_TOKEN_NAME);
    }

    /**
     * Validate the submitted CSRF token.
     * Aborts with 403 if invalid.
     */
    public static function validate(): void
    {
        $submitted = $_POST[CSRF_TOKEN_NAME]
            ?? $_SERVER['HTTP_X_CSRF_TOKEN']
            ?? '';

        $stored = Session::get(CSRF_TOKEN_NAME, '');

        if (!$stored || !hash_equals($stored, $submitted)) {
            http_response_code(403);
            if (Request::isAjax()) {
                Response::json(['error' => 'Invalid CSRF token.'], 403);
            }
            die('<h1>403 Forbidden</h1><p>Invalid security token. Please go back and try again.</p>');
        }

        // Rotate token after successful validation
        Session::set(CSRF_TOKEN_NAME, bin2hex(random_bytes(32)));
    }

    /**
     * Generate a hidden input field with the CSRF token.
     */
    public static function field(): string
    {
        $token = self::getToken();
        return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . e($token) . '">';
    }
}
