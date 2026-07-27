<?php
/**
 * CyberShield - Rate Limit Middleware
 */

class RateLimitMiddleware
{
    public function handle(array $params = []): void
    {
        $ip  = Request::ip();
        $key = 'rate_limit_' . md5($ip . $_SERVER['REQUEST_URI']);

        if (SecurityHelper::rateLimitExceeded($key, MAX_LOGIN_ATTEMPTS, LOGIN_LOCKOUT_TIME)) {
            if (Request::isAjax()) {
                Response::json(['error' => 'Too many requests. Please try again later.'], 429);
            }
            http_response_code(429);
            die('<h1>429 Too Many Requests</h1><p>Please wait and try again.</p>');
        }
    }
}
