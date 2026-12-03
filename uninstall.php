<?php
defined('WP_UNINSTALL_PLUGIN') || exit;

global $wpdb;
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}gvp_leads");

delete_option('gvp_version');
delete_option('gvp_button_text');
delete_option('gvp_gate_heading');
delete_option('gvp_accent_color');
delete_option('gvp_cookie_duration');
delete_option('gvp_success_message');
