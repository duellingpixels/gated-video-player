<?php
namespace GatedVideoPlayer\Core;

defined('ABSPATH') || exit;

class Deactivator {
    public static function deactivate() {
        // Nothing to clean up on deactivation.
        // Table removal happens in uninstall.php.
    }
}
