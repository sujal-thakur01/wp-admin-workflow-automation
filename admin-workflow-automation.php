<?php
/**
 * Plugin Name: Admin Workflow Automation
 * Description: Demonstrates secure, procedural WordPress admin plugin patterns.
 * Version: 1.0.0
 * Author: Sujal Thakur
 * Text Domain: admin-workflow-automation
 */

defined('ABSPATH') || exit;

/**
 * Plugin constants
 */
define('AWA_MENU_SLUG', 'admin-workflow-automation');
define('AWA_CAPABILITY', 'manage_options');
define('AWA_PLUGIN_PATH', plugin_dir_path(__FILE__));

/**
 * Includes
 */
require_once AWA_PLUGIN_PATH . 'includes/helpers.php';
require_once AWA_PLUGIN_PATH . 'includes/settings-handler.php';
require_once AWA_PLUGIN_PATH . 'includes/admin-page.php';

/**
 * Handle settings save early in admin lifecycle.
 */
add_action('admin_init', 'awa_handle_settings_save');

/**
 * Register admin menu.
 */
function awa_register_admin_menu()
{
	add_menu_page(
		'Admin Automation',
		'Admin Automation',
		AWA_CAPABILITY,
		AWA_MENU_SLUG,
		'awa_render_admin_page',
		'dashicons-admin-tools',
		80
	);
}
add_action('admin_menu', 'awa_register_admin_menu');

/**
 * Display admin notice if enabled.
 */
function awa_display_admin_notice()
{
	$enabled = get_option('awa_enable_notice', 0);
	$message = get_option('awa_notice_message', '');
	$type = get_option('awa_notice_type', 'info');

	// Ensure valid type for class
	$allowed_types = ['info', 'success', 'warning', 'error'];
	if (!in_array($type, $allowed_types)) {
		$type = 'info';
	}

	if (!$enabled || empty($message)) {
		return;
	}
	?>
	<div class="notice notice-<?php echo esc_attr($type); ?> is-dismissible">
		<p><?php echo esc_html($message); ?></p>
	</div>
	<?php
}
add_action('admin_notices', 'awa_display_admin_notice');
