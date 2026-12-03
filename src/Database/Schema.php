<?php
namespace GatedVideoPlayer\Database;

defined('ABSPATH') || exit;

class Schema {
    public function create_tables() {
        global $wpdb;
        $charset_collate = $wpdb->get_charset_collate();
        $table = $wpdb->prefix . 'gvp_leads';

        $sql = "CREATE TABLE $table (
            id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
            email varchar(255) NOT NULL,
            name varchar(255) NOT NULL DEFAULT '',
            video_url text NOT NULL,
            video_title varchar(255) NOT NULL DEFAULT '',
            ip_address varchar(45) NOT NULL DEFAULT '',
            created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (id),
            KEY email (email),
            KEY created_at (created_at)
        ) $charset_collate;";

        require_once ABSPATH . 'wp-admin/includes/upgrade.php';
        dbDelta($sql);
    }

    public function tables_exist(): bool {
        global $wpdb;
        $table = $wpdb->prefix . 'gvp_leads';
        return $wpdb->get_var("SHOW TABLES LIKE '$table'") === $table;
    }

    public function drop_tables() {
        global $wpdb;
        $wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}gvp_leads");
    }
}
