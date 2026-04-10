<?php
/**
 * UI Library Accordion Components Partial
 *
 * @package EvolveWP Core/Admin/Views/Partials
 * @version 1.0.0
 */

defined('ABSPATH') || exit;
?>
<div class="evolvewp-core-ui-section">
    <h3><?php esc_html_e('Accordion Components', 'evolvewp-core'); ?></h3>
    <p><?php esc_html_e('Collapsible content panels, expandable sections, tree-view components, and FAQ-style accordions for organizing information.', 'evolvewp-core'); ?></p>
    
    <div class="evolvewp-core-component-group">
        <!-- Basic Accordion -->
        <div class="component-demo">
            <h4><?php esc_html_e('Basic Accordion', 'evolvewp-core'); ?></h4>
            <div class="evolvewp-core-accordion">
                <div class="evolvewp-core-accordion-item">
                    <div class="evolvewp-core-accordion-header">
                        <h4><?php esc_html_e('Feature Overview', 'evolvewp-core'); ?></h4>
                        <span class="evolvewp-core-accordion-icon dashicons dashicons-arrow-down-alt2"></span>
                    </div>
                    <div class="evolvewp-core-accordion-content">
                        <p><?php esc_html_e('This section contains detailed information about plugin features, including configuration options, usage examples, and best practices.', 'evolvewp-core'); ?></p>
                        <div class="evolvewp-core-grid evolvewp-core-grid-2">
                            <div class="evolvewp-core-card">
                                <h5><?php esc_html_e('Core Features', 'evolvewp-core'); ?></h5>
                                <ul>
                                    <li><?php esc_html_e('Custom post types', 'evolvewp-core'); ?></li>
                                    <li><?php esc_html_e('REST API endpoints', 'evolvewp-core'); ?></li>
                                    <li><?php esc_html_e('Settings framework', 'evolvewp-core'); ?></li>
                                </ul>
                            </div>
                            <div class="evolvewp-core-card">
                                <h5><?php esc_html_e('Advanced Features', 'evolvewp-core'); ?></h5>
                                <ul>
                                    <li><?php esc_html_e('Background processing', 'evolvewp-core'); ?></li>
                                    <li><?php esc_html_e('Logging system', 'evolvewp-core'); ?></li>
                                    <li><?php esc_html_e('Asset management', 'evolvewp-core'); ?></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="evolvewp-core-accordion-item">
                    <div class="evolvewp-core-accordion-header">
                        <h4><?php esc_html_e('Configuration', 'evolvewp-core'); ?></h4>
                        <span class="evolvewp-core-accordion-icon dashicons dashicons-arrow-down-alt2"></span>
                    </div>
                    <div class="evolvewp-core-accordion-content">
                        <p><?php esc_html_e('Configuration options and settings for customizing plugin behavior.', 'evolvewp-core'); ?></p>
                        <div class="evolvewp-core-table-container">
                            <table class="evolvewp-core-table">
                                <thead>
                                    <tr>
                                        <th><?php esc_html_e('Setting', 'evolvewp-core'); ?></th>
                                        <th><?php esc_html_e('Value', 'evolvewp-core'); ?></th>
                                        <th><?php esc_html_e('Status', 'evolvewp-core'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><?php esc_html_e('Debug Mode', 'evolvewp-core'); ?></td>
                                        <td>Enabled</td>
                                        <td><span class="evolvewp-core-badge evolvewp-core-badge-success"><?php esc_html_e('Active', 'evolvewp-core'); ?></span></td>
                                    </tr>
                                    <tr>
                                        <td><?php esc_html_e('Logging', 'evolvewp-core'); ?></td>
                                        <td>File + Database</td>
                                        <td><span class="evolvewp-core-badge evolvewp-core-badge-success"><?php esc_html_e('Active', 'evolvewp-core'); ?></span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                
                <div class="evolvewp-core-accordion-item">
                    <div class="evolvewp-core-accordion-header">
                        <h4><?php esc_html_e('Performance', 'evolvewp-core'); ?></h4>
                        <span class="evolvewp-core-accordion-icon dashicons dashicons-arrow-down-alt2"></span>
                    </div>
                    <div class="evolvewp-core-accordion-content">
                        <p><?php esc_html_e('Performance metrics and optimization settings.', 'evolvewp-core'); ?></p>
                        <div class="media-progress-bar">
                            <div style="width: 85%;"><?php esc_html_e('85% Optimized', 'evolvewp-core'); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php
    // Add interactive functionality
    $evolvewp_core_accordion_script = "
        jQuery(document).ready(function($) {
            $('.evolvewp-core-accordion-header').on('click', function() {
                var \$item = $(this).closest('.evolvewp-core-accordion-item');
                var \$content = \$item.find('.evolvewp-core-accordion-content').first();
                var \$icon = $(this).find('.evolvewp-core-accordion-icon');
                
                \$content.slideToggle(300);
                \$item.toggleClass('evolvewp-core-accordion-expanded');
                \$icon.toggleClass('dashicons-arrow-down-alt2 dashicons-arrow-up-alt2');
                
                \$item.siblings('.evolvewp-core-accordion-item').each(function() {
                    var \$siblingContent = $(this).find('.evolvewp-core-accordion-content').first();
                    var \$siblingIcon = $(this).find('.evolvewp-core-accordion-icon').first();
                    
                    if (\$siblingContent.is(':visible')) {
                        \$siblingContent.slideUp(300);
                        $(this).removeClass('evolvewp-core-accordion-expanded');
                        \$siblingIcon.removeClass('dashicons-arrow-up-alt2').addClass('dashicons-arrow-down-alt2');
                    }
                });
            });
        });
    ";
    
    wp_add_inline_script('jquery', $evolvewp_core_accordion_script);
    ?>
</div>
