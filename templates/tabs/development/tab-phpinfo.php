<?php
/**
 * EvolveWP Core Development - PHP Info Tab
 *
 * @package EvolveWP Core/Admin/Views
 */

if (!defined('ABSPATH')) {
    exit;
}

class EvolveWP_Core_Admin_Development_PHPInfo {
    public static function output() {
        ?>
        <div class="evolvewp-core-dev-section">
            <h2><?php esc_html_e('PHP Configuration', 'evolvewp-core'); ?></h2>
            
            <table class="widefat">
                <tbody>
                    <tr>
                        <th><?php esc_html_e('PHP Version', 'evolvewp-core'); ?></th>
                        <td><?php echo esc_html(PHP_VERSION); ?></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Memory Limit', 'evolvewp-core'); ?></th>
                        <td><?php echo esc_html(ini_get('memory_limit')); ?></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Max Execution Time', 'evolvewp-core'); ?></th>
                        <td><?php echo esc_html(ini_get('max_execution_time')); ?> seconds</td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Max Upload Size', 'evolvewp-core'); ?></th>
                        <td><?php echo esc_html(ini_get('upload_max_filesize')); ?></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Max Post Size', 'evolvewp-core'); ?></th>
                        <td><?php echo esc_html(ini_get('post_max_size')); ?></td>
                    </tr>
                    <tr>
                        <th><?php esc_html_e('Display Errors', 'evolvewp-core'); ?></th>
                        <td><?php echo ini_get('display_errors') ? esc_html__('On', 'evolvewp-core') : esc_html__('Off', 'evolvewp-core'); ?></td>
                    </tr>
                </tbody>
            </table>

            <h3><?php esc_html_e('Loaded Extensions', 'evolvewp-core'); ?></h3>
            <div style="columns: 3; column-gap: 20px;">
                <?php
                $extensions = get_loaded_extensions();
                sort($extensions);
                foreach ($extensions as $ext) {
                    echo '<div style="break-inside: avoid; padding: 2px 0;"><code>' . esc_html($ext) . '</code></div>';
                }
                ?>
            </div>
        </div>
        <?php
    }
}
