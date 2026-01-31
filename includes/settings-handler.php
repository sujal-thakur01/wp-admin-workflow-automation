<?php
/**
 * Handles secure settings saving.
 */

defined('ABSPATH') || exit;

/**
 * Process settings form submission.
 */
function awa_handle_settings_save()
{

    // Run only on our plugin page
    if (
        !isset($_GET['page']) ||
        $_GET['page'] !== AWA_MENU_SLUG
    ) {
        return;
    }

    // Check if form was submitted
    if (!isset($_POST['awa_save_settings'])) {
        return;
    }

    // Verify nonce
    if (
        !isset($_POST['awa_settings_nonce']) ||
        !wp_verify_nonce($_POST['awa_settings_nonce'], 'awa_save_settings')
    ) {
        wp_die('Security verification failed.');
    }

    // Capability check
    if (!current_user_can(AWA_CAPABILITY)) {
        wp_die('Unauthorized action.');
    }

    // Sanitize inputs
    $enable_notice = isset($_POST['awa_enable_notice']) ? 1 : 0;
    $notice_message = isset($_POST['awa_notice_message'])
        ? sanitize_text_field($_POST['awa_notice_message'])
        : '';

    $notice_type = 'info';
    $allowed_types = ['info', 'success', 'warning', 'error'];
    if (isset($_POST['awa_notice_type']) && in_array($_POST['awa_notice_type'], $allowed_types)) {
        $notice_type = sanitize_text_field($_POST['awa_notice_type']);
    }

    // Save options
    update_option('awa_enable_notice', $enable_notice);
    update_option('awa_notice_message', $notice_message);
    update_option('awa_notice_type', $notice_type);

    // Redirect (PRG pattern)
    $redirect_url = add_query_arg(
        [
            'page' => AWA_MENU_SLUG,
            'awa_success' => '1',
        ],
        admin_url('admin.php')
    );

    wp_safe_redirect($redirect_url);
    exit;
}
