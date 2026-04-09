<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Add admin menu
add_action('admin_menu', 'maintenance_mode_admin_menu');

function maintenance_mode_admin_menu() {
    add_menu_page(
        __('Maintenance Mode', 'maintenance-mode'),
        __('Wartungsmodus', 'maintenance-mode'),
        'manage_options',
        'maintenance-mode',
        'maintenance_mode_settings_page',
        'dashicons-hammer',
        30
    );
}

// Register settings
add_action('admin_init', 'maintenance_mode_register_settings');

function maintenance_mode_register_settings() {
    register_setting('maintenance_mode_settings', 'maintenance_mode_enabled', 'sanitize_text_field');
    register_setting('maintenance_mode_settings', 'maintenance_mode_message', 'wp_kses_post'); // Allow HTML

    add_settings_section(
        'maintenance_mode_section',
        __('Maintenance Mode Settings', 'maintenance-mode'),
        'maintenance_mode_section_callback',
        'maintenance-mode'
    );

    add_settings_field(
        'maintenance_mode_enabled',
        __('Enable Maintenance Mode', 'maintenance-mode'),
        'maintenance_mode_enabled_callback',
        'maintenance-mode',
        'maintenance_mode_section'
    );

    add_settings_field(
        'maintenance_mode_message',
        __('Maintenance Message', 'maintenance-mode'),
        'maintenance_mode_message_callback',
        'maintenance-mode',
        'maintenance_mode_section'
    );
}

function maintenance_mode_section_callback() {
    echo '<p>' . __('Configure the maintenance mode settings.', 'maintenance-mode') . '</p>';
}

function maintenance_mode_enabled_callback() {
    $enabled = get_option('maintenance_mode_enabled', '0');
    echo '<input type="checkbox" name="maintenance_mode_enabled" value="1" ' . checked(1, $enabled, false) . ' />';
    echo '<label for="maintenance_mode_enabled">' . __('Activate maintenance mode', 'maintenance-mode') . '</label>';
}

function maintenance_mode_message_callback() {
    $message = get_option('maintenance_mode_message', __('We are currently performing maintenance. Please check back soon.', 'maintenance-mode'));
    wp_editor($message, 'maintenance_mode_message', array(
        'textarea_name' => 'maintenance_mode_message',
        'media_buttons' => false,
        'textarea_rows' => 10,
        'teeny' => true,
    ));
}

// Settings page
function maintenance_mode_settings_page() {
    ?>
    <div class="wrap">
        <h1><?php _e('Maintenance Mode Settings', 'maintenance-mode'); ?></h1>
        <form method="post" action="options.php">
            <?php
            settings_fields('maintenance_mode_settings');
            do_settings_sections('maintenance-mode');
            submit_button();
            ?>
        </form>
    </div>
    <?php
}