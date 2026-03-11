<?php
/**
 * Plugin Name: Notify - Notification Bar
 * Description: A customizable notification bar plugin for WordPress.
 * Version: 1.0
 * Author: Abhilash Sahoo
 * Text Domain: notify-notification-bar
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
global $wpdb;
define('NOTIFY_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('NOTIFY_PLUGIN_URL', plugin_dir_url(__FILE__));
define('NOTIFY_TABLE_NAME', $wpdb->prefix . 'notify_notifications');

// Include required files
require_once NOTIFY_PLUGIN_PATH . 'includes/admin-settings.php';

// Activation hook to create the database table
register_activation_hook(__FILE__, 'notify_create_table');
function notify_create_table() {
    global $wpdb;
    $table_name = NOTIFY_TABLE_NAME;
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE $table_name (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        notification_data text NOT NULL,
        status tinyint(1) DEFAULT 1 NOT NULL,
        PRIMARY KEY  (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}

// Enqueue scripts and styles
add_action('admin_enqueue_scripts', 'notify_admin_enqueue_scripts');
function notify_admin_enqueue_scripts() {
    wp_enqueue_style('wp-color-picker');
    wp_enqueue_script('notify-admin-script', NOTIFY_PLUGIN_URL . 'assets/js/notify-admin.js', array('wp-color-picker', 'jquery'), false, true);
    wp_enqueue_style('notify-admin-style', NOTIFY_PLUGIN_URL . 'assets/css/notify-admin.css');
}

// Register settings menu
add_action('admin_menu', 'notify_admin_menu');
function notify_admin_menu() {
    add_menu_page(
        'Notify Settings',
        'Notify Settings',
        'manage_options',
        'notify-settings',
        'notify_settings_page',
        'dashicons-admin-generic'
    );
}

// Settings page content
function notify_settings_page() {
    global $wpdb;
    $table_name = NOTIFY_TABLE_NAME;

    if (isset($_POST['submit_notification']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['notify_nonce'] ?? '')), 'notify_add_notification')) {
        $notification_data = array(
            'message' => sanitize_text_field($_POST['notify_message']),
            'position' => sanitize_text_field($_POST['notify_display_position']),
            'background_color' => sanitize_text_field($_POST['notify_background_color']),
            'text_color' => sanitize_text_field($_POST['notify_text_color']),
        );
        $status = 1;

        $wpdb->insert($table_name, array(
            'notification_data' => wp_json_encode($notification_data),
            'status' => $status,
        ));
    }

    if (isset($_POST['action'], $_POST['id'], $_POST['notify_action_nonce']) && wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['notify_action_nonce'])), 'notify_action')) {
        $id = intval($_POST['id']);
        if ($_POST['action'] == 'delete') {
            $wpdb->delete($table_name, array('id' => $id));
        } elseif ($_POST['action'] == 'disable') {
            $wpdb->update($table_name, array('status' => 0), array('id' => $id));
        } elseif ($_POST['action'] == 'enable') {
            $wpdb->update($table_name, array('status' => 1), array('id' => $id));
        }
    }

    $notifications = $wpdb->get_results("SELECT * FROM $table_name");

    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Notify Settings', 'notify-notification-bar'); ?></h1>
        <button id="new-notification" class="button button-primary"><?php esc_html_e('New Notification', 'notify-notification-bar'); ?></button>
        <div id="notification-settings" style="display: none;">
            <form method="post" action="">
                <?php wp_nonce_field('notify_add_notification', 'notify_nonce'); ?>
                <h2><?php esc_html_e('Add New Notification', 'notify-notification-bar'); ?></h2>
                <p>
                    <label for="notify_message"><?php _e('Notification Message', 'notify-notification-bar'); ?></label>
                    <input type="text" id="notify_message" name="notify_message" class="regular-text" required>
                </p>
                <p>
                    <label for="notify_display_position"><?php _e('Display Position', 'notify-notification-bar'); ?></label>
                    <select id="notify_display_position" name="notify_display_position">
                        <option value="top"><?php _e('Top', 'notify-notification-bar'); ?></option>
                        <option value="bottom"><?php _e('Bottom', 'notify-notification-bar'); ?></option>
                    </select>
                </p>
                <p>
                    <label for="notify_background_color"><?php _e('Background Color', 'notify-notification-bar'); ?></label>
                    <input type="text" id="notify_background_color" name="notify_background_color" value="#ffcc00" class="notify-color-field" required>
                </p>
                <p>
                    <label for="notify_text_color"><?php _e('Text Color', 'notify-notification-bar'); ?></label>
                    <input type="text" id="notify_text_color" name="notify_text_color" value="#000000" class="notify-color-field" required>
                </p>
                <p>
                    <input type="submit" name="submit_notification" class="button button-primary" value="<?php _e('Add Notification', 'notify-notification-bar'); ?>">
                </p>
            </form>
        </div>
        <h2><?php esc_html_e('Existing Notifications', 'notify-notification-bar'); ?></h2>
        <table class="wp-list-table widefat fixed striped">
            <thead>
                <tr>
                    <th><?php esc_html_e('Message', 'notify-notification-bar'); ?></th>
                    <th><?php esc_html_e('Position', 'notify-notification-bar'); ?></th>
                    <th><?php esc_html_e('Background Color', 'notify-notification-bar'); ?></th>
                    <th><?php esc_html_e('Text Color', 'notify-notification-bar'); ?></th>
                    <th><?php esc_html_e('Status', 'notify-notification-bar'); ?></th>
                    <th><?php esc_html_e('Actions', 'notify-notification-bar'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($notifications as $notification) :
                    $data = json_decode($notification->notification_data);
                ?>
                    <tr>
                        <td><?php echo esc_html($data->message); ?></td>
                        <td><?php echo esc_html($data->position); ?></td>
                        <td><?php echo esc_html($data->background_color); ?></td>
                        <td><?php echo esc_html($data->text_color); ?></td>
                        <td><?php echo esc_html($notification->status ? __('Enabled', 'notify-notification-bar') : __('Disabled', 'notify-notification-bar')); ?></td>
                        <td>
                            <form method="post" action="" style="display:inline;">
                                <?php wp_nonce_field('notify_action', 'notify_action_nonce'); ?>
                                <input type="hidden" name="id" value="<?php echo intval($notification->id); ?>">
                                <?php if ($notification->status) : ?>
                                    <input type="hidden" name="action" value="disable">
                                    <input type="submit" class="button" value="<?php esc_html_e('Disable', 'notify-notification-bar'); ?>">
                                <?php else : ?>
                                    <input type="hidden" name="action" value="enable">
                                    <input type="submit" class="button" value="<?php esc_html_e('Enable', 'notify-notification-bar'); ?>">
                                <?php endif; ?>
                            </form>
                            <form method="post" action="" style="display:inline;">
                                <?php wp_nonce_field('notify_action', 'notify_action_nonce'); ?>
                                <input type="hidden" name="id" value="<?php echo intval($notification->id); ?>">
                                <input type="hidden" name="action" value="delete">
                                <input type="submit" class="button" value="<?php esc_html_e('Delete', 'notify-notification-bar'); ?>" onclick="return confirm('<?php esc_html_e('Are you sure you want to delete this notification?', 'notify-notification-bar'); ?>');">
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
}

// Enqueue frontend scripts and styles
add_action('wp_enqueue_scripts', 'notify_enqueue_scripts');
function notify_enqueue_scripts() {
    wp_enqueue_script('notify-cookie-script', NOTIFY_PLUGIN_URL . 'assets/js/notify-cookie.js', array('jquery'), '1.0', true);
    wp_enqueue_style('notify-style', NOTIFY_PLUGIN_URL . 'assets/css/notify-style.css');
}

// Display notification bar
add_action('wp_footer', 'notify_display_notification_bar');
function notify_display_notification_bar() {
    global $wpdb;
    $table_name = NOTIFY_TABLE_NAME;

    $notifications = $wpdb->get_results("SELECT * FROM $table_name WHERE status = 1");

    foreach ($notifications as $notification) {
        $data = json_decode($notification->notification_data);
        ?>
        <div id="notify-notification-bar-<?php echo esc_attr($notification->id); ?>" class="notify-notification-bar <?php echo esc_attr($data->position); ?>" style="display: none; background-color: <?php echo esc_attr($data->background_color); ?>; color: <?php echo esc_attr($data->text_color); ?>;">
            <p><?php echo esc_html($data->message); ?></p>
            <button class="notify-dismiss" data-id="<?php echo esc_attr($notification->id); ?>">Dismiss</button>
        </div>
        <?php
    }
}
?>
