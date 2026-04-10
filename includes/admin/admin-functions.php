<?php
/**
 * EvolveWP Core - Admin Only Functions
 *
 * @author   Ryan Bayne
 * @category Admin
 * @package  EvolveWP Core/Admin
 * @since    1.0.0
 */
 
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Get all WordPress EvolveWP Core screen ids.
 *
 * @return array
 */
function evolvewp_core_get_screen_ids() {
    $screen_ids = array(
        'toplevel_page_evolvewp-core',
        'evolvewp_core_page_evolvewp-core-settings',
    );

    return apply_filters( 'evolvewp_core_screen_ids', $screen_ids );
}
