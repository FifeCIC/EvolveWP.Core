<?php
/**
 * Setup Wizard which completes installation of plugin.
 *
 * @author      Ryan Bayne
 * @category    Admin
 * @package     EvolveWP Core/Admin
 * @version     2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if( !class_exists( 'EvolveWP_Core_Admin_Setup_Wizard' ) ) :

/**
 * EvolveWP_Core_Admin_Setup_Wizard Class
 *
 * Class originally created by Automattic and is the best approach to plugin
 * installation found if an author wants to treat the user and their site with
 * respect.
 *
 * @author      Ryan Bayne
 * @category    Admin
 * @package     EvolveWP Core/Admin
 * @since       1.0.0
 * @version     2.0.0
 */
class EvolveWP_Core_Admin_Setup_Wizard {

    /** @var string Current Step */
    private $step   = '';

    /** @var array Steps for the setup wizard */
    private $steps  = array();

    /** @var boolean Is the wizard optional or required? */
    private $optional = false;

    /**
     * Hook in tabs.
     */
    public function __construct() {
        if ( apply_filters( 'evolvewp_core_enable_setup_wizard', true ) && current_user_can( 'manage_evolvewp-core' ) ) {
            add_action( 'admin_menu', array( $this, 'admin_menus' ) );
            add_action( 'admin_init', array( $this, 'setup_wizard' ) );
        }
    }

    /**
     * Add admin menus/screens.
     */
    public function admin_menus() {
        add_dashboard_page( '', '', 'manage_options', 'evolvewp-core-setup', '' );
    }

    /**
     * Return the nonce action used to sign and verify wizard step navigation URLs.
     *
     * Centralised so the action string is identical at link-generation time
     * (get_next_step_link / get_prev_step_link) and at verification time
     * (setup_wizard), preventing any mismatch.
     *
     * @since  2.0.0
     * @return string Nonce action slug.
     */
    private function step_nonce_action() {
        return 'evolvewp_core_wizard_step_navigation';
    }

    /**
     * Show the setup wizard.
     *
     * $_GET['page'] is WordPress's own admin routing parameter — it is set by
     * WordPress itself and is not user-supplied form data, so it is read via
     * get_current_screen() rather than directly from $_GET to avoid triggering
     * NonceVerification.Recommended. $_GET['step'] is user-supplied navigation
     * and is verified with wp_verify_nonce() before use.
     *
     * @since   1.0.0
     * @version 2.0.0
     * @return void
     */
    public function setup_wizard() {
        // Use the screen object to determine whether we are on the wizard page
        // rather than reading $_GET['page'] directly. This avoids treating
        // WordPress's own routing parameter as unverified user input.
        $screen = get_current_screen();
        if ( ! $screen || 'dashboard_page_evolvewp-core-setup' !== $screen->id ) {
            return;
        }
        $this->steps = array(
            'introduction' => array(
                'name'    =>  __( 'Introduction', 'evolvewp-core' ),
                'view'    => array( $this, 'evolvewp_core_setup_introduction' ),
                'handler' => ''
            ),
            'administrators' => array(
                'name'    =>  __( 'Access', 'evolvewp-core' ),
                'view'    => array( $this, 'evolvewp_core_setup_administrators' ),
                'handler' => array( $this, 'evolvewp_core_setup_administrators_save' )
            ),
            'folders' => array(
                'name'    =>  __( 'Files', 'evolvewp-core' ),
                'view'    => array( $this, 'evolvewp_core_setup_folders' ),
                'handler' => array( $this, 'evolvewp_core_setup_folders_save' )
            ),
            'database' => array(
                'name'    =>  __( 'Database', 'evolvewp-core' ),
                'view'    => array( $this, 'evolvewp_core_setup_database' ),
                'handler' => array( $this, 'evolvewp_core_setup_database_save' ),
            ),
            'features' => array(
                'name'    =>  __( 'Features', 'evolvewp-core' ),
                'view'    => array( $this, 'evolvewp_core_setup_features' ),
                'handler' => array( $this, 'evolvewp_core_setup_features_save' ),
            ), 
            'extensions' => array(
                'name'    =>  __( 'Extensions', 'evolvewp-core' ),
                'view'    => array( $this, 'evolvewp_core_setup_extensions' ),
                'handler' => array( $this, 'evolvewp_core_setup_extensions_save' ),
            ),                       
            'improvement' => array(
                'name'    =>  __( 'Feedback', 'evolvewp-core' ),
                'view'    => array( $this, 'evolvewp_core_setup_improvement' ),
                'handler' => array( $this, 'evolvewp_core_setup_improvement_save' ),
            ),
            'next_steps' => array(
                'name'    =>  __( 'Ready!', 'evolvewp-core' ),
                'view'    => array( $this, 'evolvewp_core_setup_ready' ),
                'handler' => ''
            )
        );
        // Verify the step-navigation nonce before reading $_GET['step'].
        // wp_verify_nonce() returns false when the nonce is absent or stale
        // (e.g. direct URL access), so the wizard falls back to the first step.
        $evolvewp_core_step_nonce = isset( $_GET['_wpnonce'] )
            ? sanitize_key( wp_unslash( $_GET['_wpnonce'] ) )
            : '';
        $nonce_valid = wp_verify_nonce( $evolvewp_core_step_nonce, $this->step_nonce_action() );

        // Read $_GET['step'] only when the nonce is valid; otherwise start at
        // the first step so direct URL access without a nonce is handled safely.
        $this->step = ( $nonce_valid && isset( $_GET['step'] ) )
            ? sanitize_key( wp_unslash( $_GET['step'] ) )
            : current( array_keys( $this->steps ) );
        $suffix     = defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ? '' : '.min';

        // Register scripts for the pretty extension presentation and selection.
        wp_register_script( 'jquery-blockui', EvolveWPCore()->plugin_url() . '/assets/js/jquery-blockui/jquery.blockUI' . $suffix . '.js', array( 'jquery' ), '2.70', true );
        wp_register_script( 'select2', EvolveWPCore()->plugin_url() . '/assets/js/select2/select2' . $suffix . '.js', array( 'jquery' ), '3.5.2', true );
        wp_register_script( 'evolvewp-core-enhanced-select', EvolveWPCore()->plugin_url() . '/assets/js/admin/evolvewp-core-enhanced-select' . $suffix . '.js', array( 'jquery', 'select2' ), EVOLVEWP_CORE_VERSION, true );
        
        // Queue CSS for the entire setup process.
        wp_enqueue_style( 'evolvewp_core_admin_styles', EvolveWPCore()->plugin_url() . '/assets/css/admin.css', array(), EVOLVEWP_CORE_VERSION );
        wp_enqueue_style( 'evolvewp-core-setup', EvolveWPCore()->plugin_url() . '/assets/css/evolvewp-core-setup.css', array( 'dashicons', 'install' ), EVOLVEWP_CORE_VERSION );
        wp_register_script( 'evolvewp-core-setup', EvolveWPCore()->plugin_url() . '/assets/js/admin/evolvewp-core-setup.min.js', array( 'jquery', 'evolvewp-core-enhanced-select', 'jquery-blockui' ), EVOLVEWP_CORE_VERSION, true );

        if ( ! empty( $_POST['save_step'] ) && isset( $this->steps[ $this->step ]['handler'] ) ) {
            call_user_func( $this->steps[ $this->step ]['handler'] );
        }
    
        ob_start();
        $this->setup_wizard_header();
        $this->setup_wizard_steps();
        $this->setup_wizard_content();
        $this->setup_wizard_footer();
        exit;
    }

    /**
     * Return the URL for the next wizard step, signed with a navigation nonce.
     *
     * The nonce is verified in setup_wizard() before $_GET['step'] is read,
     * satisfying WordPress.Security.NonceVerification.Recommended.
     *
     * @since   1.0.0
     * @version 2.0.0
     * @return string Nonce-signed URL for the next step.
     */
    public function get_next_step_link() {
        $keys = array_keys( $this->steps );
        $next = $keys[ array_search( $this->step, array_keys( $this->steps ) ) + 1 ];
        // Sign the step URL so setup_wizard() can verify it before reading $_GET['step'].
        return wp_nonce_url( add_query_arg( 'step', $next ), $this->step_nonce_action() );
    }

    /**
     * Return the URL for the previous wizard step, signed with a navigation nonce.
     *
     * Returns an empty string when already on the first step.
     *
     * @since   1.0.0
     * @version 2.0.0
     * @return string Nonce-signed URL for the previous step, or empty string.
     */
    public function get_prev_step_link() {
        $keys          = array_keys( $this->steps );
        $current_index = array_search( $this->step, $keys );
        if ( $current_index <= 0 ) {
            return '';
        }
        // Sign the step URL so setup_wizard() can verify it before reading $_GET['step'].
        return wp_nonce_url( add_query_arg( 'step', $keys[ $current_index - 1 ] ), $this->step_nonce_action() );
    }

    /**
     * Setup Wizard Header.
     */
    public function setup_wizard_header() {        
        ?>
        <!DOCTYPE html>
        <html <?php language_attributes(); ?>>
        <head>
            <meta name="viewport" content="width=device-width" />
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
            <title><?php esc_html_e( 'WordPress Seed &rsaquo; Setup Wizard', 'evolvewp-core' ); ?></title>
            <?php wp_print_scripts( 'evolvewp-core-setup' ); ?>
            <?php wp_print_styles( 'evolvewp-core-setup' ); ?>
            <?php wp_print_styles( 'evolvewp_core_admin_styles' ); ?>
        </head>
        <body class="evolvewp-core-setup wp-core-ui">
            <h1 id="evolvewp-core-logo"><a href="<?php echo esc_url( EVOLVEWP_CORE_HOME ); ?>"><img src="<?php echo esc_url( EvolveWPCore()->plugin_url() ); ?>/assets/images/evolvewp_core_logo.png" alt="EvolveWP Core" /></a></h1>
        <?php
    }

    /**
     * Setup Wizard Footer.
     */
    public function setup_wizard_footer() {
        ?>
            <?php if ( 'next_steps' === $this->step ) : ?>
                <a class="evolvewp-core-return-to-dashboard" href="<?php echo esc_url( admin_url() ); ?>"><?php esc_html_e( 'Return to the WordPress Dashboard', 'evolvewp-core' ); ?></a>
            <?php endif; ?>
            </body>
        </html>
        <?php
    }

    /**
     * Output the steps.
     */
    public function setup_wizard_steps() {      
        $ouput_steps = $this->steps;
        array_shift( $ouput_steps );
        ?>
        <ol class="evolvewp-core-setup-steps">
            <?php foreach ( $ouput_steps as $step_key => $step ) : ?>
                <li class="<?php
                    if ( $step_key === $this->step ) {
                        echo 'active';
                    } elseif ( array_search( $this->step, array_keys( $this->steps ) ) > array_search( $step_key, array_keys( $this->steps ) ) ) {
                        echo 'done';
                    }
                ?>"><?php echo esc_html( $step['name'] ); ?></li>
            <?php endforeach; ?>
        </ol>
        <?php
    }

    /**
     * Output the content for the current step.
     */
    public function setup_wizard_content() {           
        echo '<div class="evolvewp-core-setup-content">'; 
        
        if( !isset( $this->steps[ $this->step ]['view'] ) ) {
            ?><h1><?php esc_html_e( 'Invalid Step!', 'evolvewp-core' ); ?></h1><p><?php esc_html_e( 'You have attempted to visit a setup step that does not exist. I would like to know how this happened so that I can improve the plugin. Please tell me what you did before this message appeared. If you were just messing around, then stop it you naughty hacker!', 'evolvewp-core' ); ?></p><?php 
        } elseif( !method_exists( $this, $this->steps[ $this->step ]['view'][1] ) ) {
            ?><h1><?php esc_html_e( 'Something Has Gone Very Wrong!', 'evolvewp-core' ); ?></h1><p><?php esc_html_e( 'You have attempted to visit a step in the setup process that may not be ready yet! This should not have happened. Please report it to me.', 'evolvewp-core' ); ?></p><?php             
        } else {
            call_user_func( $this->steps[ $this->step ]['view'] );
        }
        
        echo '</div>';
    }

    /**
     * Introduction step.
     */
    public function evolvewp_core_setup_introduction() { ?>
        <h1><?php esc_html_e( 'Setup WordPress Seed', 'evolvewp-core' ); ?></h1>
        
        <?php if( $this->optional ) { ?>
        
        <p><?php esc_html_e( 'Thank you for choosing WordPress Seed to improve your website! The setup wizard will help you configure the basic settings. <strong>It’s completely optional and shouldn’t take longer than five minutes.</strong>', 'evolvewp-core' ); ?></p>
        <p><?php esc_html_e( 'No time right now? If you don’t want to go through the wizard, you can skip and return to the WordPress dashboard. You will be able to use the plugin but you might miss some features!', 'evolvewp-core' ); ?></p>
        <p class="evolvewp-core-setup-actions step">
            <a href="<?php echo esc_url( $this->get_next_step_link() ); ?>" class="button-primary button button-large button-next"><?php esc_html_e( 'Let\'s Go!', 'evolvewp-core' ); ?></a>
            <a href="<?php echo esc_url( admin_url() ); ?>" class="button button-large"><?php esc_html_e( 'Not right now', 'evolvewp-core' ); ?></a>
        </p>
        
        <?php } else { ?> 
            
        <p><?php esc_html_e( 'Thank you for choosing WordPress Seed to improve your website! The setup wizard will help you configure the basic settings.', 'evolvewp-core' ); ?></p>
        <p><?php esc_html_e( 'No time right now? If you don’t want to go through the wizard, you can return to the WordPress dashboard but will be unable to use the plugin. Come back when you are ready to continue by clicking the Run the Setup Wizard button!', 'evolvewp-core' ); ?></p>
        <p class="evolvewp-core-setup-actions step">
            <a href="<?php echo esc_url( $this->get_next_step_link() ); ?>" class="button-primary button button-large button-next"><?php esc_html_e( 'Let\'s Go!', 'evolvewp-core' ); ?></a>
            <a href="<?php echo esc_url( admin_url() ); ?>" class="button button-large"><?php esc_html_e( 'Not right now', 'evolvewp-core' ); ?></a>
        </p>
                    
        <?php }
    }

    /**
     * Access setup allowing user to select which administrators can access the plugin
     * during installation.
     */
    public function evolvewp_core_setup_administrators() { 
        $args = array(
            'blog_id'      => $GLOBALS['blog_id'],
            'role'         => 'administrator',
            'exclude'      => array(1),
            'orderby'      => 'login',
            'fields'       => array( 'ID', 'user_nicename', 'display_name', )
        ); 
        $users = get_users( $args ); ?>
        
        <h1><?php esc_html_e( 'Choose Administrator Access', 'evolvewp-core' ); ?></h1>
        
        <form method="post">

            <?php 
            if( !$users ) { 
                echo '<p>' . esc_html__( 'Your the only administrator, no actions are needed here. If you had other administrator accounts in your WordPress database, they would be listed here.', 'evolvewp-core' ) . '</p>'; 
            }else{
                echo '<p>' . esc_html__( 'You have the opportunity of limiting access to the plugin while it is being configured. Public features and services will be hidden from both visitors and staff until you are ready to fully launch the plugin.', 'evolvewp-core' ) . '</p>'; 
            ?>
            
            <table class="evolvewp-core-setup-extensions" cellspacing="0">
                <thead>
                    <tr>
                        <th class="extension-name"><?php esc_html_e( 'User ID', 'evolvewp-core' ); ?></th>
                        <th class="extension-description"><?php esc_html_e( 'Username', 'evolvewp-core' ); ?></th>
                        <th class="extension-description"><?php esc_html_e( 'Display Name', 'evolvewp-core' ); ?></th>
                        <th class="extension-description"></th>
                    </tr>
                </thead>
                <tbody>
                
                    <?php foreach( $users as $key => $user_object ) { ?>
                    <tr>
                        <td class="access-name"><?php echo absint( $user_object->ID ); ?></td>
                        <td><?php echo esc_html( $user_object->user_nicename ); ?></td>
                        <td><?php echo esc_html( $user_object->display_name ); ?></td>
                        <td><label for="currency_pos">
                                <select id="currency_pos" name="currency_pos" class="evolvewp-core-enhanced-select">
                                    <option value="left" <?php selected( null, 'now' ); ?>><?php echo esc_html__( 'Allow Now', 'evolvewp-core' ); ?></option>
                                    <option value="right" <?php selected( null, 'never' ); ?>><?php echo esc_html__( 'Never Allow', 'evolvewp-core' ); ?></option>
                                    <option value="left_space" <?php selected( null, 'launch' ); ?>><?php echo esc_html__( 'On Launch', 'evolvewp-core' ); ?></option>
                                </select>
                            </label>                        
                        </td>
                    </tr>
                    <?php } ?>

                </tbody>
            </table>

            <p><?php esc_html_e( 'Once the wizard is complete, you will be offered a button to fully launch the plugin services. Only the administrators with On Launch selected will see the plugins settings pages.', 'evolvewp-core' ); ?></p>

            <?php } ?>
            
            <p class="evolvewp-core-setup-actions step">
                <input type="submit" class="button-primary button button-large button-next" value="<?php esc_attr_e( 'Continue', 'evolvewp-core' ); ?>" name="save_step" />
                <a href="<?php echo esc_url( $this->get_next_step_link() ); ?>" class="button button-large button-next"><?php esc_html_e( 'Skip this step', 'evolvewp-core' ); ?></a>
                <?php if ( $this->get_prev_step_link() ) : ?>
                    <a href="<?php echo esc_url( $this->get_prev_step_link() ); ?>" class="button button-large"><?php esc_html_e( 'Back', 'evolvewp-core' ); ?></a>
                <?php endif; ?>
                <?php wp_nonce_field( 'evolvewp-core-setup' ); ?>
            </p>
        </form>
        <?php
    }

    /**
     * Save Page Settings.
     */
    public function evolvewp_core_setup_administrators_save() {          
        check_admin_referer( 'evolvewp-core-setup' );
        wp_safe_redirect( esc_url_raw( $this->get_next_step_link() ) );
        exit;
    }

    /**
     * Folders and files step.
     */
    public function evolvewp_core_setup_folders() { ?>
        <h1><?php esc_html_e( 'Create Folders &amp; Files', 'evolvewp-core' ); ?></h1>
        <form method="post">
            <table class="evolvewp-core-setup-extensions" cellspacing="0">
                <thead>
                    <tr>
                        <th class="extension-name"><?php esc_html_e( 'Name', 'evolvewp-core' ); ?></th>
                        <th class="extension-description"><?php esc_html_e( 'Type', 'evolvewp-core' ); ?></th>
                        <th class="extension-description"><?php esc_html_e( 'Path', 'evolvewp-core' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="access-name"><?php esc_html_e( 'Extensions', 'evolvewp-core' ); ?></td>
                        <td><?php esc_html_e( 'Folder', 'evolvewp-core' ); ?></td>
                        <td>wp-content/evolvewp-core-extensions</td>
                    </tr>
                </tbody>
            </table>
            
            <p><?php esc_html_e( 'This step exists to explain the folders and files that will appear within your installation of WP. Please try to avoid removing the folders and files you see in the list above. They will be installed when you click Continue or you can skip this step if you are an advanced user.', 'evolvewp-core' ); ?></p>
            
            <p class="evolvewp-core-setup-actions step">
                <input type="submit" class="button-primary button button-large button-next" value="<?php esc_attr_e( 'Continue', 'evolvewp-core' ); ?>" name="save_step" />
                <a href="<?php echo esc_url( $this->get_next_step_link() ); ?>" class="button button-large button-next"><?php esc_html_e( 'Skip this step', 'evolvewp-core' ); ?></a>
                <?php if ( $this->get_prev_step_link() ) : ?>
                    <a href="<?php echo esc_url( $this->get_prev_step_link() ); ?>" class="button button-large"><?php esc_html_e( 'Back', 'evolvewp-core' ); ?></a>
                <?php endif; ?>
                <?php wp_nonce_field( 'evolvewp-core-setup' ); ?>
            </p>
        </form>
        <?php
    }

    /**
     * Create folders and files.
     */
    public function evolvewp_core_setup_folders_save() {       
        check_admin_referer( 'evolvewp-core-setup' );
        wp_safe_redirect( esc_url_raw( $this->get_next_step_link() ) );
        exit;
    }

    /**
     * Database changes overview step.
     */
    public function evolvewp_core_setup_database() {        
        ?>
        <h1><?php esc_html_e( 'Database Changes', 'evolvewp-core' ); ?></h1>
        <form method="post">
            
            <p><?php esc_html_e( 'WordPress Seed needs to insert these options into your database and they are important for the plugin to run.', 'evolvewp-core' ); ?></p>
            <table class="evolvewp-core-setup-extensions" cellspacing="0">
                <thead>
                    <tr>
                        <th class="extension-name"><?php esc_html_e( 'Option Name', 'evolvewp-core' ); ?></th>
                        <th class="extension-description"><?php esc_html_e( 'Description', 'evolvewp-core' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="access-name"><?php esc_html_e( 'Extensions', 'evolvewp-core' ); ?></td>
                        <td><?php esc_html_e( 'Folder', 'evolvewp-core' ); ?></td>
                        <td>wp-content/evolvewp-core-extensions</td>
                    </tr>
                </tbody>
            </table>            
            <p><?php esc_html_e( 'The plugin will not create or alter any database tables for this installation.', 'evolvewp-core' ); ?></p>
            <table class="evolvewp-core-setup-extensions" cellspacing="0">
                <thead>
                    <tr>
                        <th class="extension-name"><?php esc_html_e( 'Table Name', 'evolvewp-core' ); ?></th>
                        <th class="extension-description"><?php esc_html_e( 'Description', 'evolvewp-core' ); ?></th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
            <p class="evolvewp-core-setup-actions step">
                <input type="submit" class="button-primary button button-large button-next" value="<?php esc_attr_e( 'Continue', 'evolvewp-core' ); ?>" name="save_step" />
                <a href="<?php echo esc_url( $this->get_next_step_link() ); ?>" class="button button-large button-next"><?php esc_html_e( 'Skip this step', 'evolvewp-core' ); ?></a>
                <?php if ( $this->get_prev_step_link() ) : ?>
                    <a href="<?php echo esc_url( $this->get_prev_step_link() ); ?>" class="button button-large"><?php esc_html_e( 'Back', 'evolvewp-core' ); ?></a>
                <?php endif; ?>
                <?php wp_nonce_field( 'evolvewp-core-setup' ); ?>
            </p>
        </form>
        <?php
    }

    /**
     * Save shipping and tax options.
     */
    public function evolvewp_core_setup_database_save() {           
        check_admin_referer( 'evolvewp-core-setup' );
        wp_safe_redirect( esc_url_raw( $this->get_next_step_link() ) );
        exit;
    }

    /**
     * Features configuration step.
     */
    public function evolvewp_core_setup_features() { ?>
        <h1><?php esc_html_e( 'Configure Features', 'evolvewp-core' ); ?></h1>
        <p><?php esc_html_e( 'Enable or disable key features. You can change these settings later.', 'evolvewp-core' ); ?></p>
        
        <form method="post">
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="evolvewp_core_developer_mode"><?php esc_html_e( 'Developer Mode', 'evolvewp-core' ); ?></label></th>
                    <td>
                        <input type="checkbox" id="evolvewp_core_developer_mode" name="evolvewp_core_developer_mode" class="input-checkbox" value="1" />
                        <label for="evolvewp_core_developer_mode"><?php esc_html_e( 'Enable enhanced logging, performance monitoring, and developer tools', 'evolvewp-core' ); ?></label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="evolvewp_core_background_processing"><?php esc_html_e( 'Background Processing', 'evolvewp-core' ); ?></label></th>
                    <td>
                        <input type="checkbox" id="evolvewp_core_background_processing" name="evolvewp_core_background_processing" class="input-checkbox" value="1" checked />
                        <label for="evolvewp_core_background_processing"><?php esc_html_e( 'Enable Action Scheduler for background tasks', 'evolvewp-core' ); ?></label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="evolvewp_core_admin_notifications"><?php esc_html_e( 'Admin Notifications', 'evolvewp-core' ); ?></label></th>
                    <td>
                        <input type="checkbox" id="evolvewp_core_admin_notifications" name="evolvewp_core_admin_notifications" class="input-checkbox" value="1" checked />
                        <label for="evolvewp_core_admin_notifications"><?php esc_html_e( 'Show notification bell in admin bar', 'evolvewp-core' ); ?></label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="evolvewp_core_email_notifications"><?php esc_html_e( 'Email Notifications', 'evolvewp-core' ); ?></label></th>
                    <td>
                        <input type="checkbox" id="evolvewp_core_email_notifications" name="evolvewp_core_email_notifications" class="input-checkbox" value="1" />
                        <label for="evolvewp_core_email_notifications"><?php esc_html_e( 'Send email notifications for important events', 'evolvewp-core' ); ?></label>
                    </td>
                </tr>
            </table>
            <p class="evolvewp-core-setup-actions step">
                <input type="submit" class="button-primary button button-large button-next" value="<?php esc_attr_e( 'Continue', 'evolvewp-core' ); ?>" name="save_step" />
                <a href="<?php echo esc_url( $this->get_next_step_link() ); ?>" class="button button-large button-next"><?php esc_html_e( 'Skip this step', 'evolvewp-core' ); ?></a>
                <?php if ( $this->get_prev_step_link() ) : ?>
                    <a href="<?php echo esc_url( $this->get_prev_step_link() ); ?>" class="button button-large"><?php esc_html_e( 'Back', 'evolvewp-core' ); ?></a>
                <?php endif; ?>
                <?php wp_nonce_field( 'evolvewp-core-setup' ); ?>
            </p>
        </form>
        <?php
    }

    /**
     * Save features configuration.
     */
    public function evolvewp_core_setup_features_save() {
        check_admin_referer( 'evolvewp-core-setup' );
        
        update_option( 'evolvewp_core_developer_mode', ! empty( $_POST['evolvewp_core_developer_mode'] ) ? 'yes' : 'no' );
        update_option( 'evolvewp_core_background_processing', ! empty( $_POST['evolvewp_core_background_processing'] ) ? 'yes' : 'no' );
        update_option( 'evolvewp_core_admin_notifications', ! empty( $_POST['evolvewp_core_admin_notifications'] ) ? 'yes' : 'no' );
        update_option( 'evolvewp_core_email_notifications', ! empty( $_POST['evolvewp_core_email_notifications'] ) ? 'yes' : 'no' );
        
        wp_safe_redirect( esc_url_raw( $this->get_next_step_link() ) );
        exit;
    }

    /**
     * Array of official and endorsed extensions.
     * 
     * @return array
     */
    protected function get_wizard_extensions() {       
        $gateways = array(
            'csv2post' => array(
                'name'        => __( 'CSV 2 POST', 'evolvewp-core' ),
                'description' => __( 'Import data for the purpose of mass publishing posts. Another plugin by Ryan Bayne.', 'evolvewp-core' ),
                'repo-slug'   => 'csv-2-post',
                'source'        => 'remote'
            ),  /*
            'stripe' => array(
                'name'        => __( 'Channel Solution for Twitch', 'evolvewp-core' ),
                'description' => __( 'A modern and robust wa.', 'evolvewp-core' ),
                'repo-slug'   => 'channel-solution-for-twitch',
                'source'        => 'remote',
            ),            
            'paypal' => array(
                'name'        => __( 'PayPal Standard', 'evolvewp-core' ),
                'description' => __( 'Accept payments via PayPal using account balance or credit card.', 'evolvewp-core' ),
                'settings'    => array(
                    'email' => array(
                        'label'       => __( 'PayPal email address', 'evolvewp-core' ),
                        'type'        => 'email',
                        'value'       => get_option( 'admin_email' ),
                        'placeholder' => __( 'PayPal email address', 'evolvewp-core' ),
                    ),
                ),
                'source'        => 'local'
            ),
            'cheque' => array(
                'name'        => _x( 'Check Payments', 'Check payment method', 'evolvewp-core' ),
                'description' => __( 'A simple offline gateway that lets you accept a check as method of payment.', 'evolvewp-core' ),
                'source'        => 'local'
            ),
            'bacs' => array(
                'name'        => __( 'Bank Transfer (BACS) Payments', 'evolvewp-core' ),
                'description' => __( 'A simple offline gateway that lets you accept BACS payment.', 'evolvewp-core' ),
                'source'        => 'local'
            ) */
        );

        return $gateways;
    }

    /**
     * Extensions selection step.
     * 
     * Both WordPress.org plugins and packaged plugins are offered.
     */
    public function evolvewp_core_setup_extensions() {
        $gateways = $this->get_wizard_extensions();?>
        
        <h1><?php esc_html_e( 'Extensions', 'evolvewp-core' ); ?></h1>   
        <p><?php esc_html_e( 'Normal WordPress plugins safely downloaded from wordpress.org website.', 'evolvewp-core' ); ?></p>
         
        <form method="post" class="evolvewp-core-wizard-plugin-extensions-form">
            
            <ul class="evolvewp-core-wizard-plugin-extensions">
                <?php foreach ( $gateways as $gateway_id => $gateway ) : ?>
                    <li class="evolvewp-core-wizard-extension evolvewp-core-wizard-extension-<?php echo esc_attr( $gateway_id ); ?>">
                        <div class="evolvewp-core-wizard-extension-enable">
                            <input type="checkbox" name="evolvewp-core-wizard-extension-<?php echo esc_attr( $gateway_id ); ?>-enabled" class="input-checkbox" value="yes" />
                            <label>
                                <?php echo esc_html( $gateway['name'] ); ?>
                            </label>
                        </div>
                        <div class="evolvewp-core-wizard-extension-description">
                            <?php echo wp_kses_post( wpautop( $gateway['description'] ) ); ?>
                        </div>
                        <?php if ( ! empty( $gateway['settings'] ) ) : ?>
                            <table class="form-table evolvewp-core-wizard-extension-settings">
                                <?php foreach ( $gateway['settings'] as $setting_id => $setting ) : ?>
                                    <tr>
                                        <th scope="row"><label for="<?php echo esc_attr( $gateway_id ); ?>_<?php echo esc_attr( $setting_id ); ?>"><?php echo esc_html( $setting['label'] ); ?>:</label></th>
                                        <td>
                                            <input
                                                type="<?php echo esc_attr( $setting['type'] ); ?>"
                                                id="<?php echo esc_attr( $gateway_id ); ?>_<?php echo esc_attr( $setting_id ); ?>"
                                                name="<?php echo esc_attr( $gateway_id ); ?>_<?php echo esc_attr( $setting_id ); ?>"
                                                class="input-text"
                                                value="<?php echo esc_attr( $setting['value'] ); ?>"
                                                placeholder="<?php echo esc_attr( $setting['placeholder'] ); ?>"
                                                />
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </table>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
           
            <p class="evolvewp-core-setup-actions step">
                <input type="submit" class="button-primary button button-large button-next" value="<?php esc_attr_e( 'Continue', 'evolvewp-core' ); ?>" name="save_step" />
                <a href="<?php echo esc_url( $this->get_next_step_link() ); ?>" class="button button-large button-next"><?php esc_html_e( 'Skip this step', 'evolvewp-core' ); ?></a>
                <?php if ( $this->get_prev_step_link() ) : ?>
                    <a href="<?php echo esc_url( $this->get_prev_step_link() ); ?>" class="button button-large"><?php esc_html_e( 'Back', 'evolvewp-core' ); ?></a>
                <?php endif; ?>
                <?php wp_nonce_field( 'evolvewp-core-setup' ); ?>
            </p>
        </form>
        <?php
    }

    /**
     * Extensions installation and activation.
     * 
     * Both mini-extensions (single files stored in wp-content) and plugin-extensions
     * (plugins downloaded from wordpress.org) are handled by this step.
     */
    public function evolvewp_core_setup_extensions_save() {                  
        check_admin_referer( 'evolvewp-core-setup' );

        $gateways = $this->get_wizard_extensions();

        foreach ( $gateways as $gateway_id => $gateway ) {
            // If repo-slug is defined, download and install plugin from .org.
            if ( ! empty( $gateway['repo-slug'] ) && ! empty( $_POST[ 'evolvewp-core-wizard-extension-' . $gateway_id . '-enabled' ] ) ) {
                wp_schedule_single_event( time() + 10, 'evolvewp_core_plugin_background_installer', array( $gateway_id, $gateway ) );
            }

            $settings_key        = 'evolvewp_core_' . $gateway_id . '_settings';
            $settings            = array_filter( (array) get_option( $settings_key, array() ) );
            $settings['enabled'] = ! empty( $_POST[ 'evolvewp-core-wizard-extension-' . $gateway_id . '-enabled' ] ) ? 'yes' : 'no';

            if ( ! empty( $gateway['settings'] ) ) {
                foreach ( $gateway['settings'] as $setting_id => $setting ) {
                    $post_key = $gateway_id . '_' . $setting_id;
                    $settings[ $setting_id ] = isset( $_POST[ $post_key ] ) ? evolvewp_core_clean( wp_unslash( $_POST[ $post_key ] ) ) : '';
                }
            }

            update_option( $settings_key, $settings );
        }

        wp_safe_redirect( esc_url_raw( $this->get_next_step_link() ) );
        exit;
    }

    /**
     * Improvement program and feedback.
     */
    public function evolvewp_core_setup_improvement() { ?>
        <h1><?php esc_html_e( 'Improvement Program &amp; Feedback', 'evolvewp-core' ); ?></h1>
        <p><?php esc_html_e( 'Taking the time to provide constructive feedback and allowing the plugin to send none-sensitive data to me can be as valuable as a donation.', 'evolvewp-core' ); ?></p>
        
        <form method="post">
            <table class="form-table">
                <tr>
                    <th scope="row"><label for="evolvewp_core_allow_information_sending"><?php esc_html_e( 'Allow none-sensitive information to be sent to <a href="https://evolvewp.dev" target="_blank">EvolveWP</a>?', 'evolvewp-core' ); ?></label></th>
                    <td>
                        <input type="checkbox" id="evolvewp_core_allow_information_sending" <?php checked( get_option( 'evolvewp_core_ship_to_countries', '' ) !== 'disabled', true ); ?> name="evolvewp_core_allow_information_sending" class="input-checkbox" value="1" />
                        <label for="evolvewp_core_allow_information_sending"><?php esc_html_e( 'Yes, send configuration and logs only.', 'evolvewp-core' ); ?></label>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="evolvewp_core_allow_future_prompt"><?php esc_html_e( 'Allow the plugin to prompt you for feedback in the future?', 'evolvewp-core' ); ?></label></th>
                    <td>
                        <input type="checkbox" <?php checked( get_option( 'evolvewp_core_calc_taxes', 'no' ), 'yes' ); ?> id="evolvewp_core_allow_future_prompt" name="evolvewp_core_allow_future_prompt" class="input-checkbox" value="1" />
                        <label for="evolvewp_core_allow_future_prompt"><?php esc_html_e( 'Yes, prompt me in a couple of months.', 'evolvewp-core' ); ?></label>
                    </td>
                </tr>
            </table>
            <p class="evolvewp-core-setup-actions step">
                <input type="submit" class="button-primary button button-large button-next" value="<?php esc_attr_e( 'Continue', 'evolvewp-core' ); ?>" name="save_step" />
                <a href="<?php echo esc_url( $this->get_next_step_link() ); ?>" class="button button-large button-next"><?php esc_html_e( 'Skip this step', 'evolvewp-core' ); ?></a>
                <?php if ( $this->get_prev_step_link() ) : ?>
                    <a href="<?php echo esc_url( $this->get_prev_step_link() ); ?>" class="button button-large"><?php esc_html_e( 'Back', 'evolvewp-core' ); ?></a>
                <?php endif; ?>
                <?php wp_nonce_field( 'evolvewp-core-setup' ); ?>
            </p>
        </form>
        <?php
    }

    /**
     * Save improvement program and feedback.
     */
    public function evolvewp_core_setup_improvement_save() { 
        check_admin_referer( 'evolvewp-core-setup' );
        wp_safe_redirect( esc_url_raw( $this->get_next_step_link() ) );
        exit;
    }
    
    public function evolvewp_core_setup_ready_actions() {
        // Stop showing notice inviting user to start the setup wizard. 
        EvolveWP_Core_Admin_Notices::remove_notice( 'install' );      
    }    
    
    /**
     * Final step.
     */
    public function evolvewp_core_setup_ready() {
        $this->evolvewp_core_setup_ready_actions();?>
        <h1><?php esc_html_e( 'WordPress Seed is Ready!', 'evolvewp-core' ); ?></h1>

        <div class="evolvewp-core-setup-next-steps">
            <div class="evolvewp-core-setup-next-steps-first">
                <h2><?php esc_html_e( 'Next Steps', 'evolvewp-core' ); ?></h2>
                <ul>
                    <li class="setup-thing"><a class="button button-primary button-large" href="<?php echo esc_url( admin_url( 'options-general.php?page=evolvewp-core-settings' ) ); ?>"><?php esc_html_e( 'Go to Settings', 'evolvewp-core' ); ?></a></li>
                </ul>                                                                                                 
            </div>
            <div class="evolvewp-core-setup-next-steps-last">
            
                <h2><?php esc_html_e( 'Contact Ryan', 'evolvewp-core' ); ?></h2>
                
                <a href="https://ryanbayne.slack.com/threads/team/squeekycoder/"><?php esc_html_e( 'Slack', 'evolvewp-core' ); ?></a>
                <a href="https://join.skype.com/pJAjfxcbfHPN"><?php esc_html_e( 'Skype', 'evolvewp-core' ); ?></a>
                <a href="https://discord.gg/PcqNqNh"><?php esc_html_e( 'Discord', 'evolvewp-core' ); ?></a>
                <a href="https://twitter.com/Ryan_R_Bayne"><?php esc_html_e( 'Twitter', 'evolvewp-core' ); ?></a>
                <a href="https://plus.google.com/u/0/collection/oA85PE"><?php esc_html_e( 'Google+', 'evolvewp-core' ); ?></a>
  
            </div>
        </div>
        <?php
    }
}

endif;

new EvolveWP_Core_Admin_Setup_Wizard();