<?php
namespace GatedVideoPlayer\Ajax;

defined('ABSPATH') || exit;

class OptInHandler {
    public function handle() {
        check_ajax_referer('gvp_nonce');

        $email = sanitize_email($_POST['email'] ?? '');
        $name = sanitize_text_field($_POST['name'] ?? '');
        $video_url = esc_url_raw($_POST['video_url'] ?? '');
        $video_title = sanitize_text_field($_POST['video_title'] ?? '');

        if (!is_email($email)) {
            wp_send_json_error(['message' => __('Please enter a valid email address.', 'gated-video-player')]);
        }

        if (empty($name)) {
            wp_send_json_error(['message' => __('Please enter your name.', 'gated-video-player')]);
        }

        if (empty($video_url)) {
            wp_send_json_error(['message' => __('Invalid video URL.', 'gated-video-player')]);
        }

        // Rate limiting: 10 opt-ins per IP per hour
        $ip = $this->get_client_ip();
        $transient_key = 'gvp_rate_' . md5($ip);
        $attempts = (int) get_transient($transient_key);

        if ($attempts >= 10) {
            wp_send_json_error(['message' => __('Too many requests. Please try again later.', 'gated-video-player')]);
        }

        set_transient($transient_key, $attempts + 1, HOUR_IN_SECONDS);

        // Save lead
        global $wpdb;
        $table = $wpdb->prefix . 'gvp_leads';

        $wpdb->insert($table, [
            'email'       => $email,
            'name'        => $name,
            'video_url'   => $video_url,
            'video_title' => $video_title,
            'ip_address'  => $ip,
        ], ['%s', '%s', '%s', '%s', '%s']);

        if ($wpdb->last_error) {
            wp_send_json_error(['message' => __('Could not save your information. Please try again.', 'gated-video-player')]);
        }

        wp_send_json_success(['message' => __('Success!', 'gated-video-player')]);
    }

    private function get_client_ip(): string {
        $ip = '';
        if (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ips = explode(',', sanitize_text_field($_SERVER['HTTP_X_FORWARDED_FOR']));
            $ip = trim($ips[0]);
        } elseif (!empty($_SERVER['REMOTE_ADDR'])) {
            $ip = sanitize_text_field($_SERVER['REMOTE_ADDR']);
        }
        return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
    }
}
