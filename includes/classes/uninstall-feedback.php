<?php
/**
 * Uninstall Feedback System
 * Shows modal on plugin deactivation to collect user feedback
 *
 * @package EvolveWP Core/Admin
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class EvolveWP_Core_Uninstall_Feedback {
    
    public function __construct() {
        add_action('admin_footer', array($this, 'render_modal'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_assets'));
        add_action('wp_ajax_evolvewp_core_uninstall_feedback', array($this, 'handle_feedback'));
    }
    
    public function enqueue_assets($hook) {
        if ($hook !== 'plugins.php') {
            return;
        }
        
        wp_enqueue_style('evolvewp-core-uninstall-feedback', plugins_url('assets/css/uninstall-feedback.css', EVOLVEWP_CORE_PLUGIN_FILE), array(), EVOLVEWP_CORE_VERSION);
        wp_enqueue_script('evolvewp-core-uninstall-feedback', plugins_url('assets/js/uninstall-feedback.js', EVOLVEWP_CORE_PLUGIN_FILE), array('jquery'), EVOLVEWP_CORE_VERSION, true);
        
        wp_localize_script('evolvewp-core-uninstall-feedback', 'evolvewp-coreUninstall', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('evolvewp_core_uninstall_feedback'),
            'plugin_slug' => EVOLVEWP_CORE_PLUGIN_BASENAME,
        ));
    }
    
    public function render_modal() {
        $screen = get_current_screen();
        if ($screen->id !== 'plugins') {
            return;
        }
        ?>
        <div id="evolvewp-core-uninstall-feedback-modal" style="display:none;">
            <div class="evolvewp-core-modal-overlay"></div>
            <div class="evolvewp-core-modal-content">
                <div class="evolvewp-core-modal-header">
                    <h2><?php esc_html_e('Quick Feedback', 'evolvewp-core'); ?></h2>
                    <button class="evolvewp-core-modal-close">&times;</button>
                </div>
                
                <div class="evolvewp-core-modal-body">
                    <p><?php esc_html_e('If you have a moment, please let us know why you\'re deactivating EvolveWP Core:', 'evolvewp-core'); ?></p>
                    
                    <form id="evolvewp-core-feedback-form">
                        <label class="evolvewp-core-reason">
                            <input type="radio" name="reason" value="temporary">
                            <span><?php esc_html_e('Temporary deactivation', 'evolvewp-core'); ?></span>
                        </label>
                        
                        <label class="evolvewp-core-reason">
                            <input type="radio" name="reason" value="missing_features">
                            <span><?php esc_html_e('Missing features I need', 'evolvewp-core'); ?></span>
                        </label>
                        
                        <label class="evolvewp-core-reason">
                            <input type="radio" name="reason" value="found_better">
                            <span><?php esc_html_e('Found a better plugin', 'evolvewp-core'); ?></span>
                        </label>
                        
                        <label class="evolvewp-core-reason">
                            <input type="radio" name="reason" value="not_working">
                            <span><?php esc_html_e('Plugin not working', 'evolvewp-core'); ?></span>
                        </label>
                        
                        <label class="evolvewp-core-reason">
                            <input type="radio" name="reason" value="too_complex">
                            <span><?php esc_html_e('Too complex to use', 'evolvewp-core'); ?></span>
                        </label>
                        
                        <label class="evolvewp-core-reason">
                            <input type="radio" name="reason" value="other">
                            <span><?php esc_html_e('Other', 'evolvewp-core'); ?></span>
                        </label>
                        
                        <div class="evolvewp-core-details" style="display:none;">
                            <textarea name="details" placeholder="<?php esc_attr_e('Please tell us more...', 'evolvewp-core'); ?>" rows="4"></textarea>
                        </div>
                        
                        <div class="evolvewp-core-email">
                            <input type="email" name="email" placeholder="<?php esc_attr_e('Your email (optional)', 'evolvewp-core'); ?>">
                            <small><?php esc_html_e('We may follow up to help resolve issues', 'evolvewp-core'); ?></small>
                        </div>
                    </form>
                </div>
                
                <div class="evolvewp-core-modal-footer">
                    <button class="button button-secondary evolvewp-core-skip"><?php esc_html_e('Skip & Deactivate', 'evolvewp-core'); ?></button>
                    <button class="button button-primary evolvewp-core-submit"><?php esc_html_e('Submit & Deactivate', 'evolvewp-core'); ?></button>
                </div>
            </div>
        </div>
        <?php
    }
    
    public function handle_feedback() {
        check_ajax_referer('evolvewp_core_uninstall_feedback', 'nonce');
        
        $reason = sanitize_text_field(wp_unslash($_POST['reason'] ?? ''));
        $details = sanitize_textarea_field(wp_unslash($_POST['details'] ?? ''));
        $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
        
        // Log feedback
        $feedback = array(
            'reason' => $reason,
            'details' => $details,
            'email' => $email,
            'date' => current_time('mysql'),
            'site_url' => get_site_url(),
            'wp_version' => get_bloginfo('version'),
            'php_version' => PHP_VERSION,
        );
        
        // Save to options (last 50 feedbacks)
        $feedbacks = get_option('evolvewp_core_uninstall_feedbacks', array());
        array_unshift($feedbacks, $feedback);
        $feedbacks = array_slice($feedbacks, 0, 50);
        update_option('evolvewp_core_uninstall_feedbacks', $feedbacks);
        
        // Send email to admin
        $admin_email = get_option('admin_email');
        /* translators: %s: Site name */
        $subject = sprintf(__('[%s] Plugin Deactivation Feedback', 'evolvewp-core'), get_bloginfo('name'));
        /* translators: 1: Reason, 2: Details, 3: Email, 4: Site URL, 5: WP Version, 6: PHP Version */
        $message = sprintf(
            __("Reason: %1\$s\n\nDetails: %2\$s\n\nEmail: %3\$s\n\nSite: %4\$s\nWP Version: %5\$s\nPHP Version: %6\$s", 'evolvewp-core'),
            $reason,
            $details,
            $email,
            get_site_url(),
            get_bloginfo('version'),
            PHP_VERSION
        );
        
        wp_mail($admin_email, $subject, $message);
        
        // Optional: Send to external API
        // wp_remote_post('https://your-api.com/feedback', array('body' => $feedback));
        
        wp_send_json_success();
    }
}

return new EvolveWP_Core_Uninstall_Feedback();
