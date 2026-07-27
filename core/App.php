<?php
/**
 * CyberShield - Application Bootstrap
 */

class App
{
    private Router $router;

    public function __construct()
    {
        $this->router = new Router();
    }

    public function run(): void
    {
        // Require core components
        require_once CORE_PATH . '/Session.php';
        require_once CORE_PATH . '/Database.php';
        require_once CORE_PATH . '/Model.php';
        require_once CORE_PATH . '/Controller.php';
        require_once CORE_PATH . '/View.php';
        require_once CORE_PATH . '/Request.php';
        require_once CORE_PATH . '/Response.php';
        require_once HELPER_PATH . '/functions.php';
        require_once HELPER_PATH . '/SecurityHelper.php';
        require_once HELPER_PATH . '/CsrfHelper.php';
        require_once HELPER_PATH . '/MailHelper.php';
        require_once HELPER_PATH . '/FileHelper.php';

        // Start session
        Session::start();

        // Register routes
        $router = $this->router;
        require_once CONFIG_PATH . '/routes.php';

        // Dispatch current request
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $uri    = $_SERVER['REQUEST_URI']    ?? '/';

        // Handle POST method override (_method field)
        if ($method === 'POST' && isset($_POST['_method'])) {
            $method = strtoupper($_POST['_method']);
        }

        $this->router->dispatch($method, $uri);
    }
}
