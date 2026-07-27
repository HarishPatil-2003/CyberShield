<?php
/**
 * CyberShield — Front Controller & Entry Point
 * Bootstraps the PHP MVC framework.
 */

// Define Root Path
define('ROOT_PATH', dirname(__DIR__));

// Load Core configuration
require_once ROOT_PATH . '/config/config.php';

// Require core components needed for routing/app
require_once CORE_PATH . '/Router.php';
require_once CORE_PATH . '/App.php';

// Run Application
$app = new App();
$app->run();
