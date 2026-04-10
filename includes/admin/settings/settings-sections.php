<?php
/**
 * EvolveWP Core Sections Settings
 *
 * @author   Ryan Bayne
 * @category Admin
 * @package  EvolveWP Core/Admin
 * @version  1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

if ( ! class_exists( 'EvolveWP_Core_Settings_Sections' ) ) :

/**
 * EvolveWP_Core_Settings_Sections.
 */
class EvolveWP_Core_Settings_Sections extends EvolveWP_Core_Settings_Page {

    /**
     * Constructor.
     */
    public function __construct() {

        $this->id    = 'sections';
        $this->label = __( 'Sections Example', 'evolvewp-core' );

        add_filter( 'evolvewp_core_settings_tabs_array', array( $this, 'add_settings_page' ), 20 );
        add_action( 'evolvewp_core_settings_' . $this->id, array( $this, 'output' ) );
        add_action( 'evolvewp_core_settings_save_' . $this->id, array( $this, 'save' ) );
        add_action( 'evolvewp_core_sections_' . $this->id, array( $this, 'output_sections' ) );
    }

    /**
     * Get sections.
     *
     * @return array
     */
    public function get_sections() {

        $sections = array(
            ''              => __( 'Section A', 'evolvewp-core' ),
            'sectionb'       => __( 'Section B', 'evolvewp-core' ),
        );

        return apply_filters( 'evolvewp_core_get_sections_' . $this->id, $sections );
    }

    /**
     * Output the settings.
     */
    public function output() {
        global $current_section;

        $settings = $this->get_settings( $current_section );

        EvolveWP_Core_Admin_Settings::output_fields( $settings );
    }

    /**
     * Save settings.
     */
    public function save() {
        global $current_section;

        $settings = $this->get_settings( $current_section );
        EvolveWP_Core_Admin_Settings::save_fields( $settings );
    }

    /**
     * Get settings array.
     *
     * @return array
     */
    public function get_settings( $current_section = '' ) {
        if ( 'sectionb' == $current_section ) {

            $settings = apply_filters( 'evolvewp_core_sectionb_settings', array(
            
                array(
                    'title' => __( 'Title and Introduction Example', 'evolvewp-core' ),
                    'type'     => 'title',
                    'desc'     => __( 'This is the example of an introduction which is part of the titles data.', 'evolvewp-core' ),
                    'id'     => 'image_options'
                ),

                array(
                    'title'         => __( 'Example Checkbox', 'evolvewp-core' ),
                    'desc'          => __( 'Example input descripton.', 'evolvewp-core' ),
                    'id'            => 'evolvewp_core_enable_examplecheckbox2',
                    'default'       => 'yes',
                    'desc_tip'      => __( 'This is an example of a tip.', 'evolvewp-core' ),
                    'type'          => 'checkbox'
                ),

                array(
                    'type'     => 'sectionend',
                    'id'     => 'image_options'
                )

            ));
        } else {
            $settings = apply_filters( 'evolvewp_core_checkboxesexamples_general_settings', array(
 
                array(
                    'title' => __( 'Checkboxes Examples', 'evolvewp-core' ),
                    'type'     => 'title',
                    'desc'     => '',
                    'id'     => 'checkboxes_example_options',
                ),

                array(
                    'title'           => __( 'Checkbox Group', 'evolvewp-core' ),
                    'desc'            => __( 'Checkbox group with start and end parameters in use.', 'evolvewp-core' ),
                    'id'              => 'evolvewp_core_checkbox_example_start',
                    'default'         => 'yes',
                    'type'            => 'checkbox',
                    'checkboxgroup'   => 'start',
                    'show_if_checked' => 'option',
                ),

                array(
                    'desc'            => __( 'Middle Checkbox', 'evolvewp-core' ),
                    'id'              => 'evolvewp_core_checkbox_example_middle',
                    'default'         => 'yes',
                    'type'            => 'checkbox',
                    'checkboxgroup'   => '',
                    'show_if_checked' => 'yes',
                    'autoload'        => false,
                ),

                array(
                    'desc'            => __( 'End Checkbox"', 'evolvewp-core' ),
                    'id'              => 'evolvewp_core_checkbox_example_end',
                    'default'         => 'no',
                    'type'            => 'checkbox',
                    'checkboxgroup'   => 'end',
                    'show_if_checked' => 'yes',
                    'autoload'        => false,
                ),

                array(
                    'type'     => 'sectionend',
                    'id'     => 'checkboxes_example_options'
                ),

            ));
        }

        return apply_filters( 'evolvewp_core_get_settings_' . $this->id, $settings, $current_section );
    }
}

endif;

return new EvolveWP_Core_Settings_Sections();
