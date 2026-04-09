<?php
/**
 * Plugin Name: Maintenance Mode
 * Plugin URI: https://example.com/maintenance-mode
 * Description: A simple maintenance mode plugin for WordPress.
 * Version: 1.0.0
 * Author: Maurice Pauluhn
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: maintenance-mode
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define constants
define('MAINTENANCE_MODE_VERSION', '1.0.0');
define('MAINTENANCE_MODE_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('MAINTENANCE_MODE_PLUGIN_URL', plugin_dir_url(__FILE__));

// Include admin functions
require_once MAINTENANCE_MODE_PLUGIN_DIR . 'admin.php';

// Include frontend functions
require_once MAINTENANCE_MODE_PLUGIN_DIR . 'frontend.php';

// Activation hook
register_activation_hook(__FILE__, 'maintenance_mode_activate');

function maintenance_mode_activate() {
    // Set default options if not set
    if (!get_option('maintenance_mode_enabled')) {
        update_option('maintenance_mode_enabled', '0');
    }
    if (!get_option('maintenance_mode_message')) {
        update_option('maintenance_mode_message', __('We are currently performing maintenance. Please check back soon.', 'maintenance-mode'));
    }
}

// Deactivation hook
register_deactivation_hook(__FILE__, 'maintenance_mode_deactivate');

function maintenance_mode_deactivate() {
    // Optionally clean up options, but for now, leave them
}