<?php
namespace GatedVideoPlayer\Core;

defined('ABSPATH') || exit;

use GatedVideoPlayer\Database\Schema;

class Activator {
    public static function activate() {
        $schema = new Schema();
        $schema->create_tables();
        update_option('gvp_version', GVP_VERSION);
    }
}
