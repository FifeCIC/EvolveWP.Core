<?php
/**
 * Admin View: Custom Notices
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

?>
<div id="message" class="updated evolvewp-core-message">
    <a class="evolvewp-core-message-close notice-dismiss" href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'evolvewp-core-hide-notice', $notice ), 'evolvewp_core_hide_notices_nonce', '_evolvewp_core_notice_nonce' ) ); ?>"><?php esc_html_e( 'Dismiss', 'evolvewp-core' ); ?></a>
    <?php echo wp_kses_post( wpautop( $notice_html ) ); ?>
</div>
