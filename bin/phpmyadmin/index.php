<?php

declare(strict_types=1);

use PhpMyAdmin\Common;
use PhpMyAdmin\Routing;
use PhpMyAdmin\Config;
use PhpMyAdmin\DatabaseInterface;

if (! defined('ROOT_PATH')) {
    // phpcs:disable PSR1.Files.SideEffects
    define('ROOT_PATH', __DIR__ . DIRECTORY_SEPARATOR);
    // phpcs:enable
}

if (PHP_VERSION_ID < 70205) {
    die('<p>PHP 7.2.5+ is required.</p><p>Currently installed version is: ' . PHP_VERSION . '</p>');
}

// phpcs:disable PSR1.Files.SideEffects
define('PHPMYADMIN', true);
// phpcs:enable

require_once ROOT_PATH . 'libraries/constants.php';

// Ensure sessions directory exists with proper permissions
$sessionDir = ROOT_PATH . 'tmp/sessions';
if (!is_dir($sessionDir)) {
    if (!@mkdir($sessionDir, 0777, true)) {
        die('Unable to create session directory: ' . $sessionDir);
    }
    chmod($sessionDir, 0777);
}

if (!is_writable($sessionDir)) {
    die('Session directory is not writable: ' . $sessionDir);
}

// Add AUTOLOAD_FILE constant definition
if (! defined('AUTOLOAD_FILE')) {
    define('AUTOLOAD_FILE', ROOT_PATH . 'vendor/autoload.php');
}

/**
 * Activate autoloader
 */
if (! @is_readable(AUTOLOAD_FILE)) {
    die(
        '<p>File <samp>' . AUTOLOAD_FILE . '</samp> missing or not readable.</p>'
        . '<p>Most likely you did not run Composer to '
        . '<a href="https://docs.phpmyadmin.net/en/latest/setup.html#installing-from-git">'
        . 'install library files</a>.</p>'
    );
}

require AUTOLOAD_FILE;

global $route, $containerBuilder, $request;

try {
    // Initialize the application
    Common::run();
    
    // Set up routing
    $dispatcher = Routing::getDispatcher();
    Routing::callControllerForRoute($request, $route, $dispatcher, $containerBuilder);
} catch (Exception $e) {
    // Handle any initialization errors
    die('Initialization error: ' . htmlspecialchars($e->getMessage()));
}
