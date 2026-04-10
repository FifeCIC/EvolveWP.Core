<?php
/**
 * UI Library Animation Showcase Partial
 *
 * @package evolvewp-core/Admin/Views/Partials
 * @version 1.0.9
 */

defined('ABSPATH') || exit;
?>
<div class="evolvewp-core-ui-section">
    <h3><?php esc_html_e('Animation Showcase', 'evolvewp-core'); ?></h3>
    <p><?php esc_html_e('CSS animations and transitions for enhancing user experience and providing visual feedback.', 'evolvewp-core'); ?></p>
    
    <div class="evolvewp-core-component-group">
        <!-- Fade Animations -->
        <div class="component-demo">
            <h4><?php esc_html_e('Fade Animations', 'evolvewp-core'); ?></h4>
            <div class="evolvewp-core-component-showcase">
                <div class="animation-item">
                    <div class="animation-label"><?php esc_html_e('Fade In', 'evolvewp-core'); ?></div>
                    <div class="evolvewp-core-card fade-in-demo" data-animation="evolvewp-core-fade-in"><?php esc_html_e('Hover Me', 'evolvewp-core'); ?></div>
                </div>
                <div class="animation-item">
                    <div class="animation-label"><?php esc_html_e('Fade Out', 'evolvewp-core'); ?></div>
                    <div class="evolvewp-core-card fade-out-demo" data-animation="evolvewp-core-fade-out"><?php esc_html_e('Hover Me', 'evolvewp-core'); ?></div>
                </div>
            </div>
        </div>
        
        <!-- Slide Animations -->
        <div class="component-demo">
            <h4><?php esc_html_e('Slide Animations', 'evolvewp-core'); ?></h4>
            <div class="evolvewp-core-component-showcase">
                <div class="animation-item">
                    <div class="animation-label"><?php esc_html_e('Slide Down', 'evolvewp-core'); ?></div>
                    <div class="evolvewp-core-card slide-down-demo" data-animation="evolvewp-core-slide-in-down"><?php esc_html_e('Hover Me', 'evolvewp-core'); ?></div>
                </div>
                <div class="animation-item">
                    <div class="animation-label"><?php esc_html_e('Slide Up', 'evolvewp-core'); ?></div>
                    <div class="evolvewp-core-card slide-up-demo" data-animation="evolvewp-core-slide-in-up"><?php esc_html_e('Hover Me', 'evolvewp-core'); ?></div>
                </div>
                <div class="animation-item">
                    <div class="animation-label"><?php esc_html_e('Slide Left', 'evolvewp-core'); ?></div>
                    <div class="evolvewp-core-card slide-left-demo" data-animation="evolvewp-core-slide-in-left"><?php esc_html_e('Hover Me', 'evolvewp-core'); ?></div>
                </div>
                <div class="animation-item">
                    <div class="animation-label"><?php esc_html_e('Slide Right', 'evolvewp-core'); ?></div>
                    <div class="evolvewp-core-card slide-right-demo" data-animation="evolvewp-core-slide-in-right"><?php esc_html_e('Hover Me', 'evolvewp-core'); ?></div>
                </div>
            </div>
        </div>
        
        <!-- Continuous Animations -->
        <div class="component-demo">
            <h4><?php esc_html_e('Continuous Animations', 'evolvewp-core'); ?></h4>
            <div class="evolvewp-core-component-showcase">
                <div class="animation-item">
                    <div class="animation-label"><?php esc_html_e('Pulse', 'evolvewp-core'); ?></div>
                    <div class="evolvewp-core-card evolvewp-core-pulse"><?php esc_html_e('Pulse', 'evolvewp-core'); ?></div>
                </div>
                <div class="animation-item">
                    <div class="animation-label"><?php esc_html_e('Heartbeat', 'evolvewp-core'); ?></div>
                    <div class="evolvewp-core-card evolvewp-core-heartbeat"><?php esc_html_e('Heartbeat', 'evolvewp-core'); ?></div>
                </div>
                <div class="animation-item">
                    <div class="animation-label"><?php esc_html_e('Spin', 'evolvewp-core'); ?></div>
                    <div class="evolvewp-core-card">
                        <span class="dashicons dashicons-update evolvewp-core-spin"></span>
                    </div>
                </div>
                <div class="animation-item">
                    <div class="animation-label"><?php esc_html_e('Bounce', 'evolvewp-core'); ?></div>
                    <div class="evolvewp-core-card evolvewp-core-bounce"><?php esc_html_e('Bounce', 'evolvewp-core'); ?></div>
                </div>
            </div>
        </div>
        
        <!-- Attention Animations -->
        <div class="component-demo">
            <h4><?php esc_html_e('Attention Animations', 'evolvewp-core'); ?></h4>
            <div class="evolvewp-core-component-showcase">
                <div class="animation-item">
                    <div class="animation-label"><?php esc_html_e('Shake', 'evolvewp-core'); ?></div>
                    <div class="evolvewp-core-card shake-demo" data-animation="evolvewp-core-shake"><?php esc_html_e('Click Me', 'evolvewp-core'); ?></div>
                </div>
                <div class="animation-item">
                    <div class="animation-label"><?php esc_html_e('Flash', 'evolvewp-core'); ?></div>
                    <div class="evolvewp-core-card evolvewp-core-flash"><?php esc_html_e('Flash', 'evolvewp-core'); ?></div>
                </div>
                <div class="animation-item">
                    <div class="animation-label"><?php esc_html_e('Highlight', 'evolvewp-core'); ?></div>
                    <div class="evolvewp-core-card highlight-demo" data-animation="evolvewp-core-highlight"><?php esc_html_e('Click Me', 'evolvewp-core'); ?></div>
                </div>
            </div>
        </div>
        
        <!-- Scale Animations -->
        <div class="component-demo">
            <h4><?php esc_html_e('Scale Animations', 'evolvewp-core'); ?></h4>
            <div class="evolvewp-core-component-showcase">
                <div class="animation-item">
                    <div class="animation-label"><?php esc_html_e('Scale In', 'evolvewp-core'); ?></div>
                    <div class="evolvewp-core-card scale-in-demo" data-animation="evolvewp-core-scale-in"><?php esc_html_e('Hover Me', 'evolvewp-core'); ?></div>
                </div>
                <div class="animation-item">
                    <div class="animation-label"><?php esc_html_e('Scale Out', 'evolvewp-core'); ?></div>
                    <div class="evolvewp-core-card scale-out-demo" data-animation="evolvewp-core-scale-out"><?php esc_html_e('Hover Me', 'evolvewp-core'); ?></div>
                </div>
            </div>
        </div>
        
        <!-- Transitions -->
        <div class="component-demo">
            <h4><?php esc_html_e('Transitions', 'evolvewp-core'); ?></h4>
            <div class="evolvewp-core-component-showcase">
                <div class="animation-item">
                    <div class="animation-label"><?php esc_html_e('Color Transition', 'evolvewp-core'); ?></div>
                    <div class="evolvewp-core-card evolvewp-core-transition-colors transition-demo"><?php esc_html_e('Hover Me', 'evolvewp-core'); ?></div>
                </div>
                <div class="animation-item">
                    <div class="animation-label"><?php esc_html_e('Transform Transition', 'evolvewp-core'); ?></div>
                    <div class="evolvewp-core-card evolvewp-core-transition-transform transform-demo"><?php esc_html_e('Hover Me', 'evolvewp-core'); ?></div>
                </div>
                <div class="animation-item">
                    <div class="animation-label"><?php esc_html_e('Fast Transition', 'evolvewp-core'); ?></div>
                    <div class="evolvewp-core-card evolvewp-core-transition-fast transition-demo"><?php esc_html_e('Hover Me', 'evolvewp-core'); ?></div>
                </div>
                <div class="animation-item">
                    <div class="animation-label"><?php esc_html_e('Slow Transition', 'evolvewp-core'); ?></div>
                    <div class="evolvewp-core-card evolvewp-core-transition-slow transition-demo"><?php esc_html_e('Hover Me', 'evolvewp-core'); ?></div>
                </div>
            </div>
        </div>
        
        <!-- Sequenced Animations -->
        <div class="component-demo">
            <h4><?php esc_html_e('Sequenced Animations', 'evolvewp-core'); ?></h4>
            <div class="animation-sequence">
                <button id="sequence-trigger" class="button button-primary"><?php esc_html_e('Start Sequence', 'evolvewp-core'); ?></button>
                <div class="sequence-container">
                    <div class="sequence-item evolvewp-core-delay-100"><?php esc_html_e('First', 'evolvewp-core'); ?></div>
                    <div class="sequence-item evolvewp-core-delay-300"><?php esc_html_e('Second', 'evolvewp-core'); ?></div>
                    <div class="sequence-item evolvewp-core-delay-500"><?php esc_html_e('Third', 'evolvewp-core'); ?></div>
                    <div class="sequence-item evolvewp-core-delay-700"><?php esc_html_e('Fourth', 'evolvewp-core'); ?></div>
                </div>
            </div>
        </div>
    </div>
</div>
