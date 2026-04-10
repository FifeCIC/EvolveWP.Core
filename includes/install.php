<?php
/**
 * EvolveWP Core Installation Class
 *
 * @package EvolveWP Core/Classes
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

class EvolveWP_Core_Install {

    public function __construct() {
        register_activation_hook(EVOLVEWP_CORE_PLUGIN_FILE, array($this, 'install'));
        add_action('admin_init', array($this, 'check_version'), 5);
    }

    public function check_version() {
        if (get_option('evolvewp_core_version') !== EVOLVEWP_CORE_VERSION) {
            $this->install();
            do_action('evolvewp_core_updated');
        }
    }

    public function install() {
        if ('yes' === get_transient('evolvewp_core_installing')) {
            return;
        }

        set_transient('evolvewp_core_installing', 'yes', MINUTE_IN_SECONDS * 10);
        
        $this->create_options();
        $this->create_roles();
        $this->setup_environment();
        $this->create_cron_jobs();
        
        delete_transient('evolvewp_core_installing');
        
        delete_option('evolvewp_core_version');
        add_option('evolvewp_core_version', EVOLVEWP_CORE_VERSION);
        
        flush_rewrite_rules();
        
        do_action('evolvewp_core_installed');
    }

    private function create_options() {
        add_option('evolvewp_core_installed', 'yes');
        add_option('evolvewp_core_demo_mode', 'yes');
    }
    
    private function create_roles() {
        add_role(
            'evolvewp_core_user',
            __('EvolveWP Core User', 'evolvewp-core'),
            array(
                'read' => true,
                'manage_evolvewp-core' => true
            )
        );
        
        $admin = get_role('administrator');
        if ($admin) {
            $admin->add_cap('manage_evolvewp-core');
        }
    }
    
    private function setup_environment() {
        $this->register_post_types();
        $this->register_taxonomies();
    }
    
    private function register_post_types() {
        if (!is_blog_installed() || post_type_exists('evolvewp_core_item')) {
            return;
        }
        
        register_post_type('evolvewp_core_item', array(
            'labels' => array(
                'name' => __('Items', 'evolvewp-core'),
                'singular_name' => __('Item', 'evolvewp-core'),
                'add_new' => __('Add Item', 'evolvewp-core'),
                'edit_item' => __('Edit Item', 'evolvewp-core'),
                'view_item' => __('View Item', 'evolvewp-core')
            ),
            'public' => true,
            'show_ui' => true,
            'show_in_menu' => 'evolvewp-core',
            'supports' => array('title', 'editor', 'thumbnail'),
            'show_in_rest' => true,
            'rewrite' => array('slug' => 'evolvewp-core-item')
        ));
    }
    
    private function register_taxonomies() {
        if (!is_blog_installed() || taxonomy_exists('evolvewp_core_category')) {
            return;
        }
        
        register_taxonomy('evolvewp_core_category', array('evolvewp_core_item'), array(
            'hierarchical' => true,
            'labels' => array(
                'name' => __('Categories', 'evolvewp-core'),
                'singular_name' => __('Category', 'evolvewp-core')
            ),
            'show_ui' => true,
            'show_in_rest' => true,
            'rewrite' => array('slug' => 'evolvewp-core-category')
        ));
    }
    
    private function create_cron_jobs() {
        // Example: Daily cleanup job (commented out by default)
        // if (!wp_next_scheduled('evolvewp_core_daily_cleanup')) {
        //     wp_schedule_event(time(), 'daily', 'evolvewp_core_daily_cleanup');
        // }
    }
}

new EvolveWP_Core_Install();
