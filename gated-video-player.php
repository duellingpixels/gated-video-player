<?php
/**
 * Plugin Name: Gated Video Player
 * Plugin URI: https://duellingpixels.com/
 * Description: Embed videos behind a form. Visitors enter their name and email address before the video plays.
 * Version: 1.0.2
 * Requires at least: 6.0
 * Tested up to: 6.7
 * Requires PHP: 8.0
 * Author: Duelling Pixels
 * Author URI: https://duellingpixels.com
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: gated-video-player
 * Domain Path: /languages
 */

defined('ABSPATH') || exit;

define('GVP_VERSION', '1.0.2');
define('GVP_PATH', plugin_dir_path(__FILE__));
define('GVP_URL', plugin_dir_url(__FILE__));
define('GVP_BASENAME', plugin_basename(__FILE__));

// Composer autoload (if present)
if (file_exists(GVP_PATH . 'vendor/autoload.php')) {
    require_once GVP_PATH . 'vendor/autoload.php';
}

// Fallback PSR-4 autoloader
spl_autoload_register(function ($class) {
    $prefix = 'GatedVideoPlayer\\';
    $base_dir = __DIR__ . '/src/';
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

// Initialize plugin
function gvp_init() {
    $plugin = new GatedVideoPlayer\Plugin(__FILE__);
    $plugin->run();
}
add_action('plugins_loaded', 'gvp_init');

// Activation/Deactivation hooks
if (!class_exists('GatedVideoPlayer\\Core\\Activator')) {
    require_once GVP_PATH . 'src/Core/Activator.php';
}
if (!class_exists('GatedVideoPlayer\\Core\\Deactivator')) {
    require_once GVP_PATH . 'src/Core/Deactivator.php';
}
register_activation_hook(__FILE__, [GatedVideoPlayer\Core\Activator::class, 'activate']);
register_deactivation_hook(__FILE__, [GatedVideoPlayer\Core\Deactivator::class, 'deactivate']);

// Settings link on Plugins page
add_filter('plugin_action_links_' . plugin_basename(__FILE__), function ($links) {
    $settings_link = '<a href="' . esc_url(admin_url('admin.php?page=gvp-settings')) . '">'
        . esc_html__('Settings', 'gated-video-player') . '</a>';
    array_unshift($links, $settings_link);
    return $links;
});
