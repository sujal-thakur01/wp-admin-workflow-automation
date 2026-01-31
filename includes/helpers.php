<?php
/**
 * Helper functions for Admin Workflow Automation.
 */

defined('ABSPATH') || exit;

/**
 * Retrieve plugin settings with defaults.
 *
 * @return array
 */
function awa_get_settings()
{
    return [
        'enable_notice' => (int) get_option('awa_enable_notice', 0),
        'notice_message' => (string) get_option('awa_notice_message', ''),
        'notice_type' => (string) get_option('awa_notice_type', 'info'),
    ];
}
