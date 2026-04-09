<?php
// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Check for maintenance mode
add_action('wp_loaded', 'maintenance_mode_check');

function maintenance_mode_check() {
    if (get_option('maintenance_mode_enabled') === '1' && !current_user_can('manage_options')) {
        maintenance_mode_display();
        exit;
    }
}

function maintenance_mode_display() {
    $message = get_option('maintenance_mode_message', __('We are currently performing maintenance. Please check back soon.', 'maintenance-mode'));

    // Send 503 status
    status_header(503);
    nocache_headers();

    // Simple HTML page
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title><?php _e('Maintenance Mode', 'maintenance-mode'); ?></title>
        <style>
            body {
                font-family: Arial, sans-serif;
                text-align: center;
                padding: 50px;
                background-color: #f4f4f4;
            }
            .container {
                max-width: 600px;
                margin: 0 auto;
                background: white;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0,0,0,0.1);
            }
            h1 {
                color: #333;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1><?php _e('Under Maintenance', 'maintenance-mode'); ?></h1>
            <div><?php echo wp_kses_post($message); ?></div>
        </div>
    </body>
    </html>
    <?php
}