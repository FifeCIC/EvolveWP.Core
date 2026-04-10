<?php
/**
 * Dashboard Widgets
 * 
 * @package EvolveWP Core
 */

defined( 'ABSPATH' ) || die;

class EvolveWP_Core_Dashboard_Widgets {
    
    public function __construct() {
        add_action( 'wp_dashboard_setup', array( $this, 'add_widgets' ) );
    }
    
    public function add_widgets() {
        wp_add_dashboard_widget(
            'evolvewp_core_stats_widget',
            __( 'EvolveWP Core Stats', 'evolvewp-core' ),
            array( $this, 'render_stats_widget' )
        );
        
        wp_add_dashboard_widget(
            'evolvewp_core_quick_links_widget',
            __( 'EvolveWP Core Quick Links', 'evolvewp-core' ),
            array( $this, 'render_quick_links_widget' )
        );
    }
    
    public function render_stats_widget() {
        $stats = $this->get_plugin_stats();
        ?>
        <div class="evolvewp-core-dashboard-widget">
            <ul>
                <li><strong><?php esc_html_e( 'Active Features:', 'evolvewp-core' ); ?></strong> <?php echo (int) $stats['features']; ?></li>
                <li><strong><?php esc_html_e( 'API Calls Today:', 'evolvewp-core' ); ?></strong> <?php echo (int) $stats['api_calls']; ?></li>
                <li><strong><?php esc_html_e( 'Cache Hit Rate:', 'evolvewp-core' ); ?></strong> <?php echo (int) $stats['cache_rate']; ?>%</li>
            </ul>
            <p><a href="<?php echo esc_url( admin_url( 'admin.php?page=evolvewp-core-development' ) ); ?>" class="button button-primary"><?php esc_html_e( 'View Details', 'evolvewp-core' ); ?></a></p>
        </div>
        <?php
    }
    
    public function render_quick_links_widget() {
        ?>
        <div class="evolvewp-core-dashboard-widget">
            <ul>
                <li><a href="<?php echo esc_url( admin_url( 'admin.php?page=evolvewp-core-development' ) ); ?>"><?php esc_html_e( 'Development Dashboard', 'evolvewp-core' ); ?></a></li>
                <li><a href="<?php echo esc_url( admin_url( 'admin.php?page=evolvewp-core-settings' ) ); ?>"><?php esc_html_e( 'Settings', 'evolvewp-core' ); ?></a></li>
                <li><a href="<?php echo esc_url( admin_url( 'admin.php?page=evolvewp-core-learning' ) ); ?>"><?php esc_html_e( 'Learning Centre', 'evolvewp-core' ); ?></a></li>
            </ul>
        </div>
        <?php
    }
    
    private function get_plugin_stats() {
        return array(
            'features' => 5,
            'api_calls' => wp_cache_get( 'evolvewp_core_api_calls_today' ) ?: 0,
            'cache_rate' => 85
        );
    }
}

return new EvolveWP_Core_Dashboard_Widgets();
