<?php

/**
 * Plugin Name: POS System
 * Description: A POS system integrated with products with Vue Js
 * Version: 1.0.0
 * Author: Vincent Mark Bondoc Carabbacan
 * Email: vmbcarabbacan@gmail.com
 */


if (!defined('ABSPATH')) exit;

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}


// Basic autoloader for plugin classes (PSR-4 like)
spl_autoload_register(function ($class) {
    $prefix = 'VMBCPOS\\';
    $base_dir = __DIR__ . '/src/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) return;
    $relative = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative) . '.php';
    if (file_exists($file)) require $file;
});


use VMBCPOS\Infrastructure\Container\Container;

global $vmbcPos;

$vmbcPos = new Container();

$register = require __DIR__ . '/src/Infrastructure/Container/Register.php';
$register($vmbcPos);


// Boot plugin
add_action('plugins_loaded', function () {
    $app = new VMBCPOS\Infrastructure\WP\PluginInstallation(__FILE__);
    $app->run();
});
