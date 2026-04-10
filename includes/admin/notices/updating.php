<?php
/**
 * Admin View: Notice - Updating
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

?>
<div id="message" class="updated evolvewp-core-message evolvewp-core-connect">
    <p><strong><?php esc_html_e( 'EvolveWP Core Data Update', 'evolvewp-core' ); ?></strong> &#8211; <?php esc_html_e( 'Your database is being updated in the background.', 'evolvewp-core' ); ?> <a href="<?php echo esc_url( add_query_arg( 'force_update_evolvewp-core', 'true', admin_url( 'admin.php?page=evolvewp-core-settings' ) ) ); ?>"><?php esc_html_e( 'Taking a while? Click here to run it now.', 'evolvewp-core' ); ?></a></p>
</div>
