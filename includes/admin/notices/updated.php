<?php
/**
 * Admin View: Notice - Updated
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

?>
<div id="message" class="updated evolvewp-core-message evolvewp-core-connect">
    <a class="evolvewp-core-message-close notice-dismiss" href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'evolvewp-core-hide-notice', 'update', remove_query_arg( 'do_update_evolvewp-core' ) ), 'evolvewp_core_hide_notices_nonce', '_evolvewp_core_notice_nonce' ) ); ?>"><?php esc_html_e( 'Dismiss', 'evolvewp-core' ); ?></a>

    <p><?php esc_html_e( 'EvolveWP Core data update complete. Thank you for updating to the latest version!', 'evolvewp-core' ); ?></p>
</div>
