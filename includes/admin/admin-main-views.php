<?php
/**
 * EvolveWP Core Admin Main Views
 *
 * @package EvolveWP Core/Admin
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class EvolveWP_Core_Admin_Main_Views {
    
    public static function output() {
        ?>
        <div class="wrap">
            <h1><?php esc_html_e('EvolveWP Core Plugin', 'evolvewp-core'); ?></h1>
            
            <div class="evolvewp-core-main-dashboard">
                <p><?php esc_html_e('Welcome to EvolveWP Core - The AI-Powered WordPress Plugin Boilerplate', 'evolvewp-core'); ?></p>
                
                <div class="evolvewp-core-quick-links" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 30px;">
                    <div class="evolvewp-core-card" style="background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 4px;">
                        <h2><?php esc_html_e('Development Tools', 'evolvewp-core'); ?></h2>
                        <p><?php esc_html_e('Access 10-tab developer dashboard with assets, debugging, and architecture tools.', 'evolvewp-core'); ?></p>
                        <a href="<?php echo esc_url(admin_url('admin.php?page=evolvewp-core-development')); ?>" class="button button-primary"><?php esc_html_e('Open Development', 'evolvewp-core'); ?></a>
                    </div>
                    
                    <div class="evolvewp-core-card" style="background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 4px;">
                        <h2><?php esc_html_e('Settings', 'evolvewp-core'); ?></h2>
                        <p><?php esc_html_e('Configure plugin settings, API keys, and preferences.', 'evolvewp-core'); ?></p>
                        <a href="<?php echo esc_url(admin_url('options-general.php?page=evolvewp-core-settings')); ?>" class="button button-primary"><?php esc_html_e('Open Settings', 'evolvewp-core'); ?></a>
                    </div>
                    
                    <div class="evolvewp-core-card" style="background: #fff; padding: 20px; border: 1px solid #ddd; border-radius: 4px;">
                        <h2><?php esc_html_e('Documentation', 'evolvewp-core'); ?></h2>
                        <p><?php esc_html_e('Read guides, API reference, and integration examples.', 'evolvewp-core'); ?></p>
                        <a href="https://github.com/ryanbayne/evolvewp-core" target="_blank" class="button"><?php esc_html_e('View Docs', 'evolvewp-core'); ?></a>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
