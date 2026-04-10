<?php
/**
 * Admin Toolbar - Quick Tools
 * 
 * @package EvolveWP Core
 */

defined( 'ABSPATH' ) || die;

global $wp_admin_bar;

$wp_admin_bar->add_menu( array(
    'id'    => 'evolvewp_core_toolbar',
    'title' => '⚡ EvolveWP Core',
    'href'  => admin_url( 'admin.php?page=evolvewp-core-development' ),
) );

$wp_admin_bar->add_menu( array(
    'parent' => 'evolvewp_core_toolbar',
    'id'     => 'evolvewp_core_development',
    'title'  => 'Development',
    'href'   => admin_url( 'admin.php?page=evolvewp-core-development' ),
) );

$wp_admin_bar->add_menu( array(
    'parent' => 'evolvewp_core_toolbar',
    'id'     => 'evolvewp_core_settings',
    'title'  => 'Settings',
    'href'   => admin_url( 'admin.php?page=evolvewp-core-settings' ),
) );

if ( function_exists( 'evolvewp_core_is_developer_mode' ) && evolvewp_core_is_developer_mode() ) {
    $wp_admin_bar->add_menu( array(
        'parent' => 'evolvewp_core_toolbar',
        'id'     => 'evolvewp_core_clear_cache',
        'title'  => 'Clear Cache',
        'href'   => wp_nonce_url( admin_url( 'admin-post.php?action=evolvewp_core_clear_cache' ), 'evolvewp_core_clear_cache' ),
    ) );
}
