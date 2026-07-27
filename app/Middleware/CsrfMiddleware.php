<?php
/**
 * CyberShield - CSRF Middleware
 */

class CsrfMiddleware
{
    public function handle(array $params = []): void
    {
        if (Request::isPost()) {
            CsrfHelper::validate();
        }
    }
}
