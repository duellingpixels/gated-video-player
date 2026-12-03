<?php
namespace GatedVideoPlayer\Admin;

defined('ABSPATH') || exit;

class Settings {
    private const OPTION_GROUP = 'gvp_settings';
    private const PAGE_SLUG = 'gvp-settings';

    public function register_settings() {
        $settings = [
            'gvp_button_text' => [
                'type' => 'string',
                'sanitize_callback' => 'sanitize_text_field',
                'default' => 'Watch Free Video',
            ],
            'gvp_gate_heading' => [
                'type' => 'string',
                'sanitize_callback' => 'sanitize_text_field',
                'default' => '',
            ],
            'gvp_accent_color' => [
                'type' => 'string',
                'sanitize_callback' => 'sanitize_hex_color',
                'default' => '#ffc107',
            ],
            'gvp_cookie_duration' => [
                'type' => 'integer',
                'sanitize_callback' => 'absint',
                'default' => 30,
            ],
            'gvp_success_message' => [
                'type' => 'string',
                'sanitize_callback' => 'sanitize_text_field',
                'default' => 'Enjoy the video!',
            ],
        ];

        foreach ($settings as $name => $args) {
            register_setting(self::OPTION_GROUP, $name, $args);
        }

        // Gate Defaults section
        add_settings_section(
            'gvp_gate_defaults',
            __('Gate Defaults', 'gated-video-player'),
            fn() => printf('<p>%s</p>', esc_html__('Default values for the video gate. These can be overridden per shortcode.', 'gated-video-player')),
            self::PAGE_SLUG
        );

        add_settings_field('gvp_button_text', __('Button Text', 'gated-video-player'), [$this, 'render_text_field'], self::PAGE_SLUG, 'gvp_gate_defaults', [
            'label_for' => 'gvp_button_text',
            'description' => __('Default CTA button text', 'gated-video-player'),
        ]);

        add_settings_field('gvp_gate_heading', __('Gate Heading', 'gated-video-player'), [$this, 'render_text_field'], self::PAGE_SLUG, 'gvp_gate_defaults', [
            'label_for' => 'gvp_gate_heading',
            'description' => __('Default heading shown above the email form', 'gated-video-player'),
        ]);

        add_settings_field('gvp_accent_color', __('Accent Color', 'gated-video-player'), [$this, 'render_color_field'], self::PAGE_SLUG, 'gvp_gate_defaults', [
            'label_for' => 'gvp_accent_color',
            'description' => __('Colour of the outline shown around the name and email fields while a visitor is typing in them. It does not change the button or any other part of the gate.', 'gated-video-player'),
        ]);

        add_settings_field('gvp_success_message', __('Success Message', 'gated-video-player'), [$this, 'render_text_field'], self::PAGE_SLUG, 'gvp_gate_defaults', [
            'label_for' => 'gvp_success_message',
            'description' => __('Shown briefly after a successful opt-in', 'gated-video-player'),
        ]);

        // Cookie section
        add_settings_section(
            'gvp_cookie_settings',
            __('Cookie Settings', 'gated-video-player'),
            fn() => printf('<p>%s</p>', esc_html__('Control how long visitors can access videos before needing to opt in again.', 'gated-video-player')),
            self::PAGE_SLUG
        );

        add_settings_field('gvp_cookie_duration', __('Cookie Duration (days)', 'gated-video-player'), [$this, 'render_number_field'], self::PAGE_SLUG, 'gvp_cookie_settings', [
            'label_for' => 'gvp_cookie_duration',
            'description' => __('days before the visitor must opt in again', 'gated-video-player'),
        ]);
    }

    public function render_text_field(array $args) {
        $id = $args['label_for'];
        $value = get_option($id, '');
        printf(
            '<input type="text" id="%s" name="%s" value="%s" class="regular-text" />',
            esc_attr($id),
            esc_attr($id),
            esc_attr($value)
        );
        if (!empty($args['description'])) {
            printf('<p class="description">%s</p>', esc_html($args['description']));
        }
    }

    public function render_color_field(array $args) {
        $id = $args['label_for'];
        $value = get_option($id, '#ffc107');
        printf(
            '<input type="color" id="%s" name="%s" value="%s" />',
            esc_attr($id),
            esc_attr($id),
            esc_attr($value)
        );
        if (!empty($args['description'])) {
            printf('<p class="description">%s</p>', esc_html($args['description']));
        }
    }

    public function render_number_field(array $args) {
        $id = $args['label_for'];
        $value = get_option($id, 30);
        printf(
            '<input type="number" id="%s" name="%s" value="%s" min="1" max="365" class="small-text" />',
            esc_attr($id),
            esc_attr($id),
            esc_attr($value)
        );
        if (!empty($args['description'])) {
            printf(' <span class="description">%s</span>', esc_html($args['description']));
        }
    }

    public function render_page() {
        if (!current_user_can('manage_options')) {
            return;
        }
        ?>
        <div class="wrap">
            <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
            <form action="options.php" method="post">
                <?php
                settings_fields(self::OPTION_GROUP);
                do_settings_sections(self::PAGE_SLUG);
                submit_button();
                ?>
            </form>
            <hr />
            <h2><?php esc_html_e('Shortcode', 'gated-video-player'); ?></h2>
            <p><?php esc_html_e('Add a gated video to any page using:', 'gated-video-player'); ?></p>
            <code>[gated_video url="https://www.youtube.com/watch?v=VIDEO_ID" title="Your Video Title" description="Optional description" button_text="Watch Now"]</code>
        </div>
        <?php
    }
}
