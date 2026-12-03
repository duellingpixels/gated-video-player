<?php
namespace GatedVideoPlayer\Public;

defined('ABSPATH') || exit;

class Shortcode {
    private static int $instance_count = 0;
    private bool $shortcode_rendered = false;

    public function register_shortcode() {
        add_shortcode('gated_video', [$this, 'render']);
    }

    /**
     * Check if the current page needs gated video assets.
     * Use the 'gvp_force_assets' filter to force-load on pages with
     * dynamically loaded content (popups, AJAX tabs, etc.).
     */
    private function page_needs_assets(): bool {
        if (apply_filters('gvp_force_assets', false)) {
            return true;
        }

        if ($this->shortcode_rendered) {
            return true;
        }

        $post = get_post();
        if ($post && has_shortcode($post->post_content, 'gated_video')) {
            return true;
        }

        return false;
    }

    /**
     * Enqueue frontend CSS only when the shortcode is present.
     */
    public function enqueue_assets_conditionally() {
        if (is_admin() || !$this->page_needs_assets()) {
            return;
        }

        $css_file = GVP_PATH . 'assets/js/gated-video-player.css';
        $css_ver = file_exists($css_file) ? filemtime($css_file) : GVP_VERSION;

        wp_enqueue_style(
            'gated-video-player',
            GVP_URL . 'assets/js/gated-video-player.css',
            [],
            $css_ver
        );
    }

    /**
     * Print the ES module script only when the shortcode is present.
     * WordPress wp_enqueue_script doesn't support type="module" reliably,
     * so we bypass it and print the tag directly.
     */
    public function print_module_script() {
        if (is_admin() || !$this->page_needs_assets()) {
            return;
        }

        $js_file = GVP_PATH . 'assets/js/gated-video-player.js';
        $js_ver = file_exists($js_file) ? filemtime($js_file) : GVP_VERSION;
        $js_url = GVP_URL . 'assets/js/gated-video-player.js?ver=' . $js_ver;

        $config = wp_json_encode([
            'ajaxUrl'        => admin_url('admin-ajax.php'),
            'nonce'          => wp_create_nonce('gvp_nonce'),
            'buttonText'     => get_option('gvp_button_text', 'Watch Free Video'),
            'gateHeading'    => get_option('gvp_gate_heading', ''),
            'accentColor'    => get_option('gvp_accent_color', '#ffc107'),
            'cookieDuration' => (int) get_option('gvp_cookie_duration', 30),
            'successMessage' => get_option('gvp_success_message', 'Enjoy the video!'),
        ]);

        printf(
            '<script>window.gvpData = %s;</script>' . "\n" .
            '<script type="module" src="%s" id="gated-video-player-js"></script>' . "\n",
            $config,
            esc_url($js_url)
        );
    }

    public function render($atts): string {
        $atts = shortcode_atts([
            'url'         => '',
            'title'       => '',
            'description' => '',
            'button_text' => '',
            'poster'      => '',
        ], $atts, 'gated_video');

        if (empty($atts['url'])) {
            return '<p>' . esc_html__('Gated Video Player: Please provide a video URL.', 'gated-video-player') . '</p>';
        }

        $this->shortcode_rendered = true;
        self::$instance_count++;

        $data_attrs = sprintf(
            'data-gvp-root data-gvp-url="%s" data-gvp-title="%s" data-gvp-description="%s" data-gvp-button="%s" data-gvp-poster="%s"',
            esc_attr($atts['url']),
            esc_attr($atts['title']),
            esc_attr($atts['description']),
            esc_attr($atts['button_text']),
            esc_attr($atts['poster'])
        );

        return sprintf('<div %s></div>', $data_attrs);
    }
}
