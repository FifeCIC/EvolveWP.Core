<?php
/**
 * Admin View: Notice - Install with wizard start button.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

?>
<div id="message" class="updated evolvewp-core-message evolvewp-core-connect">
    <p><strong><?php esc_html_e( 'Welcome to WordPress Seed', 'evolvewp-core' ); ?></strong> &#8211; <?php esc_html_e( 'You&lsquo;re almost ready to begin using the plugin.', 'evolvewp-core' ); ?></p>
    <p class="submit"><a href="<?php echo esc_url( admin_url( 'admin.php?page=evolvewp-core-setup' ) ); ?>" class="button-primary"><?php esc_html_e( 'Run the Setup Wizard', 'evolvewp-core' ); ?></a> <a class="button-secondary skip" href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'evolvewp-core-hide-notice', 'install' ), 'evolvewp_core_hide_notices_nonce', '_evolvewp_core_notice_nonce' ) ); ?>"><?php esc_html_e( 'Skip Setup', 'evolvewp-core' ); ?></a></p>
</div>
