<?php
/**
 * UI Library Modal Components Partial
 *
 * @package evolvewp-core/Admin/Views/Partials
 * @version 1.0.6
 */

defined('ABSPATH') || exit;
?>
<div class="evolvewp-core-ui-section">
    <h3><?php esc_html_e('Modal Components', 'evolvewp-core'); ?></h3>
    <p><?php esc_html_e('Dialog boxes or pop-up windows that are displayed on top of the current page.', 'evolvewp-core'); ?></p>

    <div class="evolvewp-core-component-group">
        <!-- Basic Modal Demo -->
        <div class="component-demo">
            <h4><?php esc_html_e('Basic Modal', 'evolvewp-core'); ?></h4>
            <button class="evolvewp-core-button evolvewp-core-button-primary" id="open-demo-modal"><?php esc_html_e('Open Modal', 'evolvewp-core'); ?></button>

            <!-- Modal Structure (hidden by default) -->
            <div id="ui-library-demo-modal" class="evolvewp-core-modal" style="display:none;">
                <div class="evolvewp-core-modal-content">
                    <div class="evolvewp-core-modal-header">
                        <h2><?php esc_html_e('Sample Modal Title', 'evolvewp-core'); ?></h2>
                        <button class="evolvewp-core-modal-close" aria-label="<?php esc_attr_e('Close modal', 'evolvewp-core'); ?>">&times;</button>
                    </div>
                    <div class="evolvewp-core-modal-body">
                        <p><?php esc_html_e('This is the content of the modal. You can put any HTML here, including forms, text, or other components.', 'evolvewp-core'); ?></p>
                        <p><?php esc_html_e('Modal dialogs are useful for displaying additional information, forms, or confirmation messages without navigating away from the current page.', 'evolvewp-core'); ?></p>
                    </div>
                    <div class="evolvewp-core-modal-footer">
                        <button class="evolvewp-core-button evolvewp-core-button-secondary close-demo-modal"><?php esc_html_e('Cancel', 'evolvewp-core'); ?></button>
                        <button class="evolvewp-core-button evolvewp-core-button-primary"><?php esc_html_e('Save Changes', 'evolvewp-core'); ?></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Task Detail Modal Demo -->
        <div class="component-demo">
            <h4><?php esc_html_e('Task Detail Modal', 'evolvewp-core'); ?></h4>
            <button class="evolvewp-core-button evolvewp-core-button-secondary" id="open-task-modal"><?php esc_html_e('View Task Details', 'evolvewp-core'); ?></button>

            <!-- Task Detail Modal Structure -->
            <div id="ui-library-task-modal" class="evolvewp-core-modal" style="display:none;">
                <div class="evolvewp-core-modal-content">
                    <div class="evolvewp-core-modal-header">
                        <h2><?php esc_html_e('Task Details', 'evolvewp-core'); ?></h2>
                        <button class="evolvewp-core-modal-close" aria-label="<?php esc_attr_e('Close modal', 'evolvewp-core'); ?>">&times;</button>
                    </div>
                    <div class="evolvewp-core-modal-body">
                        <div class="evolvewp-core-task-detail-header">
                            <h3 class="evolvewp-core-task-detail-title"><?php esc_html_e('Analyze AAPL Stock Performance', 'evolvewp-core'); ?></h3>
                        </div>
                        
                        <div class="evolvewp-core-task-detail-meta">
                            <div class="evolvewp-core-task-detail-meta-item">
                                <span class="evolvewp-core-task-detail-meta-label"><?php esc_html_e('Status:', 'evolvewp-core'); ?></span>
                                <span class="status-active"><?php esc_html_e('Active', 'evolvewp-core'); ?></span>
                            </div>
                            <div class="evolvewp-core-task-detail-meta-item">
                                <span class="evolvewp-core-task-detail-meta-label"><?php esc_html_e('Priority:', 'evolvewp-core'); ?></span>
                                <span class="priority-high"><?php esc_html_e('High', 'evolvewp-core'); ?></span>
                            </div>
                            <div class="evolvewp-core-task-detail-meta-item">
                                <span class="evolvewp-core-task-detail-meta-label"><?php esc_html_e('Created:', 'evolvewp-core'); ?></span>
                                <span><?php echo esc_html( gmdate( 'Y-m-d H:i' ) ); ?></span>
                            </div>
                        </div>

                        <div class="evolvewp-core-task-description">
                            <h4><?php esc_html_e('Description', 'evolvewp-core'); ?></h4>
                            <p><?php esc_html_e('Complete technical analysis of Apple Inc. (AAPL) stock performance over the last quarter. Include price movements, volume analysis, and comparison with sector averages.', 'evolvewp-core'); ?></p>
                        </div>

                        <div class="evolvewp-core-task-attachments">
                            <h4><?php esc_html_e('Attachments', 'evolvewp-core'); ?></h4>
                            <ul>
                                <li><span class="dashicons dashicons-media-spreadsheet"></span> AAPL_Q3_Data.xlsx</li>
                                <li><span class="dashicons dashicons-chart-line"></span> Technical_Indicators.pdf</li>
                            </ul>
                        </div>
                    </div>
                    <div class="evolvewp-core-modal-footer">
                        <button class="evolvewp-core-button evolvewp-core-button-secondary close-task-modal"><?php esc_html_e('Close', 'evolvewp-core'); ?></button>
                        <button class="evolvewp-core-button evolvewp-core-button-primary"><?php esc_html_e('Edit Task', 'evolvewp-core'); ?></button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Loading Modal Demo -->
        <div class="component-demo">
            <h4><?php esc_html_e('Loading Modal', 'evolvewp-core'); ?></h4>
            <button class="evolvewp-core-button evolvewp-core-button-secondary" id="open-loading-modal"><?php esc_html_e('Show Loading', 'evolvewp-core'); ?></button>

            <!-- Loading Modal Structure -->
            <div id="ui-library-loading-modal" class="evolvewp-core-modal" style="display:none;">
                <div class="evolvewp-core-modal-content">
                    <div class="evolvewp-core-modal-header">
                        <h2><?php esc_html_e('Processing Request', 'evolvewp-core'); ?></h2>
                    </div>
                    <div class="evolvewp-core-modal-body">
                        <div class="evolvewp-core-loading-spinner">
                            <span class="spinner is-active"></span>
                            <p><?php esc_html_e('Please wait while we process your request...', 'evolvewp-core'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Confirmation Modal Demo -->
        <div class="component-demo">
            <h4><?php esc_html_e('Confirmation Modal', 'evolvewp-core'); ?></h4>
            <button class="evolvewp-core-button evolvewp-core-button-danger" id="open-confirm-modal"><?php esc_html_e('Delete Item', 'evolvewp-core'); ?></button>

            <!-- Confirmation Modal Structure -->
            <div id="ui-library-confirm-modal" class="evolvewp-core-modal" style="display:none;">
                <div class="evolvewp-core-modal-content">
                    <div class="evolvewp-core-modal-header">
                        <h2><?php esc_html_e('Confirm Deletion', 'evolvewp-core'); ?></h2>
                        <button class="evolvewp-core-modal-close" aria-label="<?php esc_attr_e('Close modal', 'evolvewp-core'); ?>">&times;</button>
                    </div>
                    <div class="evolvewp-core-modal-body">
                        <div style="display: flex; align-items: center; gap: 15px;">
                            <span class="dashicons dashicons-warning" style="color: #d63638; font-size: 32px; width: 32px; height: 32px;"></span>
                            <div>
                                <p style="margin: 0; font-weight: 600;"><?php esc_html_e('Are you sure you want to delete this item?', 'evolvewp-core'); ?></p>
                                <p style="margin: 5px 0 0 0; color: #646970;"><?php esc_html_e('This action cannot be undone.', 'evolvewp-core'); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="evolvewp-core-modal-footer">
                        <button class="evolvewp-core-button evolvewp-core-button-secondary close-confirm-modal"><?php esc_html_e('Cancel', 'evolvewp-core'); ?></button>
                        <button class="evolvewp-core-button evolvewp-core-button-danger"><?php esc_html_e('Delete', 'evolvewp-core'); ?></button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php
    // Add inline script for modal functionality using existing patterns
    $evolvewp_core_modal_script = "
        jQuery(document).ready(function($) {
            // Basic modal functionality
            $('#open-demo-modal').on('click', function() {
                $('#ui-library-demo-modal').show().addClass('open');
            });

            $('#open-task-modal').on('click', function() {
                $('#ui-library-task-modal').show().addClass('open');
            });

            $('#open-loading-modal').on('click', function() {
                var modal = $('#ui-library-loading-modal');
                modal.show().addClass('open');
                
                // Auto close loading modal after 3 seconds
                setTimeout(function() {
                    modal.hide().removeClass('open');
                }, 3000);
            });

            $('#open-confirm-modal').on('click', function() {
                $('#ui-library-confirm-modal').show().addClass('open');
            });

            // Close modal functionality
            $('.evolvewp-core-modal-close, .close-demo-modal, .close-task-modal, .close-confirm-modal').on('click', function() {
                $(this).closest('.evolvewp-core-modal').hide().removeClass('open');
            });

            // Close modal by clicking outside
            $('.evolvewp-core-modal').on('click', function(event) {
                if ($(event.target).is('.evolvewp-core-modal')) {
                    $(this).hide().removeClass('open');
                }
            });

            // Escape key to close modal
            $(document).on('keydown', function(event) {
                if (event.keyCode === 27) { // ESC key
                    $('.evolvewp-core-modal:visible').hide().removeClass('open');
                }
            });
        });
    ";

    wp_add_inline_script('jquery', $evolvewp_core_modal_script);
    ?>
</div>
