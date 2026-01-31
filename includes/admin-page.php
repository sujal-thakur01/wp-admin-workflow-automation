<?php
/**
 * Renders the admin settings page.
 */

defined('ABSPATH') || exit;

/**
 * Render admin page UI.
 */
function awa_render_admin_page() {

    if (!current_user_can(AWA_CAPABILITY)) {
        return;
    }

    $settings = awa_get_settings();
    ?>
    <div class="wrap">
        <h1>Admin Workflow Automation</h1>
        <p>Configure automated admin workflows securely.</p>

        <?php
        if (
            isset($_GET['awa_success']) &&
            sanitize_text_field($_GET['awa_success']) === '1'
        ) {
            ?>
            <div class="notice notice-success is-dismissible">
                <p><?php echo esc_html('Settings saved successfully.'); ?></p>
            </div>
            <?php
        }
        ?>

        <form method="post">
            <?php wp_nonce_field('awa_save_settings', 'awa_settings_nonce'); ?>

            <table class="form-table" role="presentation">
                <tbody>

                    <tr>
                        <th scope="row">
                            <label for="awa_enable_notice">Enable Admin Notice</label>
                        </th>
                        <td>
                            <input
                                type="checkbox"
                                id="awa_enable_notice"
                                name="awa_enable_notice"
                                value="1"
                                <?php checked(1, $settings['enable_notice']); ?>
                            />
                            <p class="description">
                                Display a global notice in wp-admin.
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row">
                            <label for="awa_notice_message">Notice Message</label>
                        </th>
                        <td>
                            <input
                                type="text"
                                id="awa_notice_message"
                                name="awa_notice_message"
                                class="regular-text"
                                value="<?php echo esc_attr($settings['notice_message']); ?>"
                            />
                            />
                        </td>
                    </tr>

                    <tr>
                        <th scope="row">
                            <label for="awa_notice_type">Notice Type</label>
                        </th>
                        <td>
                            <select id="awa_notice_type" name="awa_notice_type">
                                <option value="info" <?php selected('info', $settings['notice_type']); ?>>Info</option>
                                <option value="success" <?php selected('success', $settings['notice_type']); ?>>Success</option>
                                <option value="warning" <?php selected('warning', $settings['notice_type']); ?>>Warning</option>
                                <option value="error" <?php selected('error', $settings['notice_type']); ?>>Error</option>
                            </select>
                            <p class="description">
                                Select the style of the notice.
                            </p>
                        </td>
                    </tr>

                </tbody>
            </table>

            <?php submit_button('Save Changes', 'primary', 'awa_save_settings'); ?>
        </form>
    </div>
    <?php
}
