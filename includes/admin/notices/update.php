<?php
/**
 * Admin View: Notice - Update
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

?>
<div id="message" class="updated evolvewp-core-message evolvewp-core-connect">
    <p><strong><?php esc_html_e( 'EvolveWP Core Data Update', 'evolvewp-core' ); ?></strong> &#8211; <?php esc_html_e( 'We need to update your store\'s database to the latest version.', 'evolvewp-core' ); ?></p>
    <p class="submit"><a href="<?php echo esc_url( add_query_arg( array( 'do_update_evolvewp-core' => 'true', '_evolvewp_core_update_nonce' => wp_create_nonce( 'evolvewp_core_do_update' ) ), admin_url( 'admin.php?page=evolvewp-core-settings' ) ) ); ?>" class="evolvewp-core-update-now button-primary"><?php esc_html_e( 'Run the updater', 'evolvewp-core' ); ?></a></p>
</div>
<script type="text/javascript">
    jQuery( '.evolvewp-core-update-now' ).click( 'click', function() {
        return window.confirm( '<?php echo esc_js( __( 'It is strongly recommended that you backup your database before proceeding. Are you sure you wish to run the updater now?', 'evolvewp-core' ) ); ?>' ); // jshint ignore:line
    });
</script>
