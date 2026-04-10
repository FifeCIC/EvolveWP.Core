<?php
/**
 * EvolveWP Core - Primary Sidebar Widgets File
 *
 * @author   Ryan Bayne
 * @category Widgets
 * @package  EvolveWP Core/Widgets
 * @since    1.0.0
 */
 
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Include widget classes.
//include_once( 'abstracts/abstract-evolvewp-core-widget.php' );

/**
 * Register Widgets.
 */
function evolvewp_core_register_widgets() {
    //register_widget( 'EvolveWP_Core_Widget_Example' );
}
add_action( 'widgets_init', 'evolvewp_core_register_widgets' );