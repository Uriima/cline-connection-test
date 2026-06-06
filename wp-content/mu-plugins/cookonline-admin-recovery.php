<?php
/**
 * Plugin Name: CookOnline Admin Recovery
 * Description: Keeps custom CookOnline code out of normal wp-admin requests so the WordPress dashboard can recover from critical errors.
 * Version: 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

function cookonline_admin_recovery_is_normal_admin_request() {
    if (!is_admin()) {
        return false;
    }

    if ((function_exists('wp_doing_ajax') && wp_doing_ajax()) || (function_exists('wp_doing_cron') && wp_doing_cron())) {
        return false;
    }

    global $pagenow;
    return !in_array($pagenow, array('admin-ajax.php', 'admin-post.php'), true);
}

function cookonline_admin_recovery_filter_active_plugins($plugins) {
    if (!cookonline_admin_recovery_is_normal_admin_request() || !is_array($plugins)) {
        return $plugins;
    }

    return array_values(array_diff($plugins, array('cookonline-core/cookonline-core.php')));
}
add_filter('option_active_plugins', 'cookonline_admin_recovery_filter_active_plugins', 1);

function cookonline_admin_recovery_notice() {
    if (!current_user_can('manage_options')) {
        return;
    }

    echo '<div class="notice notice-warning"><p>' . esc_html__('CookOnline recovery mode is active: the CookOnline Core plugin is bypassed on normal wp-admin screens so the dashboard can load. Front-end, AJAX, cron, and admin-post requests are not changed.', 'cookonline-tafid') . '</p></div>';
}
add_action('admin_notices', 'cookonline_admin_recovery_notice');
