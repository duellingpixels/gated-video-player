<?php
namespace GatedVideoPlayer;

defined('ABSPATH') || exit;

class Plugin {
    private $loader;

    public function __construct($plugin_file) {
        $this->loader = new Core\Loader();
        $this->define_admin_hooks();
        $this->define_ajax_hooks();
        $this->define_public_hooks();
    }

    public function run() {
        $this->loader->run();
    }

    private function define_admin_hooks() {
        $leads = new Admin\Leads();
        $this->loader->add_action('admin_menu', $leads, 'add_admin_menu');
        $this->loader->add_action('admin_init', $leads, 'process_bulk_actions');
        $this->loader->add_action('admin_init', $leads, 'handle_csv_export');

        $settings = new Admin\Settings();
        $this->loader->add_action('admin_init', $settings, 'register_settings');
    }

    private function define_ajax_hooks() {
        $optin = new Ajax\OptInHandler();
        $this->loader->add_action('wp_ajax_gvp_optin', $optin, 'handle');
        $this->loader->add_action('wp_ajax_nopriv_gvp_optin', $optin, 'handle');
    }

    private function define_public_hooks() {
        $shortcode = new Public\Shortcode();
        $this->loader->add_action('init', $shortcode, 'register_shortcode');
        $this->loader->add_action('wp_enqueue_scripts', $shortcode, 'enqueue_assets_conditionally');
        $this->loader->add_action('wp_footer', $shortcode, 'print_module_script');
    }
}
