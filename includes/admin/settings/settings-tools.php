<?php
/**
 * EvolveWP Core Tools Settings Page
 *
 * @package EvolveWP Core/Admin/Settings
 * @version 1.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! class_exists( 'EvolveWP_Core_Settings_Tools' ) ) :

/**
 * EvolveWP_Core_Settings_Tools
 */
class EvolveWP_Core_Settings_Tools extends EvolveWP_Core_Settings_Page {

    /**
     * Constructor
     */
    public function __construct() {
        $this->id    = 'tools';
        $this->label = __( 'Tools', 'evolvewp-core' );

        parent::__construct();
    }

    /**
     * Get settings array
     */
    public function get_settings() {
        $settings = array(

            array(
                'title' => __( 'Plugin Tools', 'evolvewp-core' ),
                'type'  => 'title',
                'desc'  => __( 'Utilities for managing your plugin settings and data.', 'evolvewp-core' ),
                'id'    => 'tools_section'
            ),

            array(
                'type' => 'sectionend',
                'id'   => 'tools_section'
            ),

        );

        return apply_filters( 'evolvewp_core_tools_settings', $settings );
    }

    /**
     * Output the settings
     */
    public function output() {
        $settings = $this->get_settings();
        EvolveWP_Core_Admin_Settings::output_fields( $settings );
        
        // Output import/export UI
        do_action( 'evolvewp_core_settings_export_import' );
    }

    /**
     * Save settings
     */
    public function save() {
        // Import/export handles its own saving
    }
}

endif;

return new EvolveWP_Core_Settings_Tools();
