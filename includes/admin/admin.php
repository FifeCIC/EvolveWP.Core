<?php
/**
 * EvolveWP Core Admin - Main Admin Class
 *
 * The primary for main add_action() and file includes during an administration side request. There is
 * also a functions.evolvewp-core-admin.php for functions strictly related to admin.  
 * 
 * Do not include files only meant for the frontside.
 * Do not queue scripts or css only meant for frontside. 
 * 
 * @class    EvolveWP_Core_Admin
 * @author   Ryan Bayne
 * @category Admin
 * @package  EvolveWP Core/Admin
 * @version  1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

/**
 * EvolveWP_Core_Admin class.
 */
class EvolveWP_Core_Admin {

    /**
     * Constructor.
     */
    public function __construct() {         
        add_action( 'init', array( $this, 'includes' ) );
        add_action( 'current_screen', array( $this, 'conditional_includes' ) );
        add_action( 'admin_init', array( $this, 'buffer' ), 1 );
        add_action( 'admin_init', array( $this, 'admin_redirects' ) );
        add_action( 'admin_footer', 'evolvewp_core_print_js', 25 );
        add_filter( 'admin_footer_text', array( $this, 'admin_footer_text' ), 1 );
    }

    /**
     * Output buffering allows admin screens to make redirects later on.
     */
    public function buffer() {
        ob_start();
    }

    /**
     * Include any classes we need within admin.
     */
    public function includes() {
        include_once( dirname( __FILE__ ) . '/admin-functions.php' );
        include_once( dirname( __FILE__ ) . '/admin-settings.php' );
        include_once( dirname( __FILE__ ) . '/admin-menus.php' );
        include_once( dirname( __FILE__ ) . '/admin-notices.php' );
        include_once( dirname( __FILE__ ) . '/admin-assets.php' );
        include_once( dirname( __FILE__ ) . '/admin-pointers.php' );
        include_once( dirname( __FILE__ ) . '/admin-help.php' );
        
        // Help Tabs
        if ( apply_filters( 'evolvewp_core_enable_admin_help_tab', true ) ) {
            include_once( dirname( __FILE__ ) . '/admin-help.php' );
        }
                
        // Read-only navigation parameter — gates which wizard file to include.
        // Restricted to administrators; no state change occurs on this read.
        if ( current_user_can( 'manage_options' ) && ! empty( $_GET['page'] ) ) {
            switch ( sanitize_key( wp_unslash( $_GET['page'] ) ) ) {
                case 'evolvewp-core-setup' :
                    include_once( dirname( __FILE__ ) . '/admin-setup-wizard.php' );
                break;
            }
        }
    }

    /**
     * Include admin files conditionally based on specific page.
     */
    public function conditional_includes() {

        if ( ! $screen = get_current_screen() ) {
            return;
        }

        switch ( $screen->id ) {
            case 'dashboard' :
                include( 'admin-dashboard.php' );
            break;
            case 'evolvewp-core' :
            break;
            case 'users' :
            break;
            case 'user' :
            break;
            case 'profile' :
            break;
            case 'user-edit' :
            break;
            case 'evolvewp-core-settings' :
            break;
        }
    }

    /**
     * Handle redirects to setup/welcome page after install and updates.
     *
     * For setup wizard, transient must be present, the user must have access rights, and we must ignore the network/bulk plugin updaters.
     */
    public function admin_redirects() {

        // Nonced plugin install redirects (whitelisted)
        // Unslash and sanitise before use; current_user_can() checked before acting.
        if ( current_user_can( 'install_plugins' ) && ! empty( $_GET['evolvewp-core-install-plugin-redirect'] ) ) {
            $plugin_slug = sanitize_key( wp_unslash( $_GET['evolvewp-core-install-plugin-redirect'] ) );

            if ( in_array( $plugin_slug, array( 'evolvewp-core-gateway-stripe' ), true ) ) {
                $nonce = wp_create_nonce( 'install-plugin_' . $plugin_slug );
                $url   = self_admin_url( 'update.php?action=install-plugin&plugin=' . $plugin_slug . '&_wpnonce=' . $nonce );
            } else {
                $url = admin_url( 'plugin-install.php?tab=search&type=term&s=' . $plugin_slug );
            }

            wp_safe_redirect( $url );
            exit;
        }

        // Setup wizard redirect
        if ( get_transient( '_evolvewp_core_activation_redirect' ) ) {
            delete_transient( '_evolvewp_core_activation_redirect' );

            // Read-only navigation parameters — used only to check current page context.
            // current_user_can() checked below before any action is taken.
            $evolvewp_core_current_page    = ( isset( $_GET['page'] ) && current_user_can( 'manage_evolvewp-core' ) ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : '';
            $evolvewp_core_activate_multi  = isset( $_GET['activate-multi'] );

            if ( ( ! empty( $evolvewp_core_current_page ) && in_array( $evolvewp_core_current_page, array( 'evolvewp-core-setup' ), true ) ) || is_network_admin() || $evolvewp_core_activate_multi || ! current_user_can( 'manage_evolvewp-core' ) || apply_filters( 'evolvewp_core_prevent_automatic_wizard_redirect', false ) ) {
                return;
            }

            // If the user needs to install, send them to the setup wizard
            if ( EvolveWP_Core_Admin_Notices::has_notice( 'install' ) ) {
                wp_safe_redirect( admin_url( 'index.php?page=evolvewp-core-setup' ) );
                exit;
            }
        }
    }

    /**
     * Change the admin footer text on WordPress Seed admin pages.
     */
    public function admin_footer_text( $footer_text ) {
        if ( ! current_user_can( 'manage_evolvewp-core' ) ) {
            return;
        }
        $current_screen = get_current_screen();
        $evolvewp_core_pages   = evolvewp_core_get_screen_ids();

        // Check to make sure we're on a EvolveWP Core admin page
        if ( isset( $current_screen->id ) && apply_filters( 'evolvewp_core_display_admin_footer_text', in_array( $current_screen->id, $evolvewp_core_pages ) ) ) {
            $footer_text = __( 'Thank you for planting a WordPress Seed. I recommend removing this footer message. This text is an example only.', 'evolvewp-core' );
        }

        return $footer_text;
    }
}

return new EvolveWP_Core_Admin();