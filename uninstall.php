<?php
/**
 * Remove DropATreat settings when the plugin is deleted.
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('dropatreat_settings');
