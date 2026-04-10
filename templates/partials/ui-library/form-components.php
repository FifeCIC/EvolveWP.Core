<?php
/**
 * UI Library Form Components Partial
 *
 * @package evolvewp-core/Admin/Views/Partials
 * @version 1.0.0
 */

defined('ABSPATH') || exit;
?>
<div class="evolvewp-core-ui-section">
    <h3><?php esc_html_e('Form Components', 'evolvewp-core'); ?></h3>
    <p><?php esc_html_e('Standard form elements and input controls for consistent user input handling.', 'evolvewp-core'); ?></p>

    <!-- Text Inputs -->
    <div class="evolvewp-core-component-group">
        <h4><?php esc_html_e('Text Inputs', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-form-showcase">
            <div class="evolvewp-core-form-row">
                <label class="evolvewp-core-form-label" for="demo-text-input"><?php esc_html_e('Text Input', 'evolvewp-core'); ?></label>
                <input type="text" id="demo-text-input" class="evolvewp-core-form-input" placeholder="<?php esc_attr_e('Enter text...', 'evolvewp-core'); ?>">
            </div>
            <div class="evolvewp-core-form-row">
                <label class="evolvewp-core-form-label" for="demo-email-input"><?php esc_html_e('Email Input', 'evolvewp-core'); ?></label>
                <input type="email" id="demo-email-input" class="evolvewp-core-form-input" placeholder="<?php esc_attr_e('user@example.com', 'evolvewp-core'); ?>">
            </div>
            <div class="evolvewp-core-form-row">
                <label class="evolvewp-core-form-label" for="demo-password-input"><?php esc_html_e('Password Input', 'evolvewp-core'); ?></label>
                <input type="password" id="demo-password-input" class="evolvewp-core-form-input" placeholder="<?php esc_attr_e('Enter password...', 'evolvewp-core'); ?>">
            </div>
            <div class="evolvewp-core-form-row">
                <label class="evolvewp-core-form-label" for="demo-number-input"><?php esc_html_e('Number Input', 'evolvewp-core'); ?></label>
                <input type="number" id="demo-number-input" class="evolvewp-core-form-input evolvewp-core-form-input-number" min="0" max="100" value="50">
            </div>
        </div>
    </div>

    <!-- Textarea -->
    <div class="evolvewp-core-component-group">
        <h4><?php esc_html_e('Textarea', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-form-showcase">
            <div class="evolvewp-core-form-row">
                <label class="evolvewp-core-form-label" for="demo-textarea"><?php esc_html_e('Description', 'evolvewp-core'); ?></label>
                <textarea id="demo-textarea" class="evolvewp-core-form-textarea" rows="4" placeholder="<?php esc_attr_e('Enter detailed description...', 'evolvewp-core'); ?>"></textarea>
            </div>
        </div>
    </div>

    <!-- Select Dropdowns -->
    <div class="evolvewp-core-component-group">
        <h4><?php esc_html_e('Select Dropdowns', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-form-showcase">
            <div class="evolvewp-core-form-row">
                <label class="evolvewp-core-form-label" for="demo-select"><?php esc_html_e('Single Select', 'evolvewp-core'); ?></label>
                <select id="demo-select" class="evolvewp-core-form-select">
                    <option value=""><?php esc_html_e('Choose option...', 'evolvewp-core'); ?></option>
                    <option value="option1"><?php esc_html_e('Option 1', 'evolvewp-core'); ?></option>
                    <option value="option2"><?php esc_html_e('Option 2', 'evolvewp-core'); ?></option>
                    <option value="option3"><?php esc_html_e('Option 3', 'evolvewp-core'); ?></option>
                </select>
            </div>
            <div class="evolvewp-core-form-row">
                <label class="evolvewp-core-form-label" for="demo-multiselect"><?php esc_html_e('Multi Select', 'evolvewp-core'); ?></label>
                <select id="demo-multiselect" class="evolvewp-core-form-select evolvewp-core-form-select-multiple" multiple size="4">
                    <option value="apple"><?php esc_html_e('Apple', 'evolvewp-core'); ?></option>
                    <option value="banana" selected><?php esc_html_e('Banana', 'evolvewp-core'); ?></option>
                    <option value="cherry"><?php esc_html_e('Cherry', 'evolvewp-core'); ?></option>
                    <option value="date" selected><?php esc_html_e('Date', 'evolvewp-core'); ?></option>
                </select>
            </div>
        </div>
    </div>

    <!-- Checkbox and Radio Groups -->
    <div class="evolvewp-core-component-group">
        <h4><?php esc_html_e('Checkbox and Radio Groups', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-form-showcase">
            <div class="evolvewp-core-form-row">
                <fieldset class="evolvewp-core-form-fieldset">
                    <legend class="evolvewp-core-form-legend"><?php esc_html_e('Checkbox Group', 'evolvewp-core'); ?></legend>
                    <div class="evolvewp-core-form-checkbox-group">
                        <label class="evolvewp-core-form-checkbox-label">
                            <input type="checkbox" name="demo-checkbox[]" value="option1" checked class="evolvewp-core-form-checkbox">
                            <span class="evolvewp-core-form-checkbox-text"><?php esc_html_e('Option 1', 'evolvewp-core'); ?></span>
                        </label>
                        <label class="evolvewp-core-form-checkbox-label">
                            <input type="checkbox" name="demo-checkbox[]" value="option2" class="evolvewp-core-form-checkbox">
                            <span class="evolvewp-core-form-checkbox-text"><?php esc_html_e('Option 2', 'evolvewp-core'); ?></span>
                        </label>
                        <label class="evolvewp-core-form-checkbox-label">
                            <input type="checkbox" name="demo-checkbox[]" value="option3" checked class="evolvewp-core-form-checkbox">
                            <span class="evolvewp-core-form-checkbox-text"><?php esc_html_e('Option 3', 'evolvewp-core'); ?></span>
                        </label>
                    </div>
                </fieldset>
            </div>
            <div class="evolvewp-core-form-row">
                <fieldset class="evolvewp-core-form-fieldset">
                    <legend class="evolvewp-core-form-legend"><?php esc_html_e('Radio Group', 'evolvewp-core'); ?></legend>
                    <div class="evolvewp-core-form-radio-group">
                        <label class="evolvewp-core-form-radio-label">
                            <input type="radio" name="demo-radio" value="small" checked class="evolvewp-core-form-radio">
                            <span class="evolvewp-core-form-radio-text"><?php esc_html_e('Small', 'evolvewp-core'); ?></span>
                        </label>
                        <label class="evolvewp-core-form-radio-label">
                            <input type="radio" name="demo-radio" value="medium" class="evolvewp-core-form-radio">
                            <span class="evolvewp-core-form-radio-text"><?php esc_html_e('Medium', 'evolvewp-core'); ?></span>
                        </label>
                        <label class="evolvewp-core-form-radio-label">
                            <input type="radio" name="demo-radio" value="large" class="evolvewp-core-form-radio">
                            <span class="evolvewp-core-form-radio-text"><?php esc_html_e('Large', 'evolvewp-core'); ?></span>
                        </label>
                    </div>
                </fieldset>
            </div>
        </div>
    </div>

    <!-- Form Validation States -->
    <div class="evolvewp-core-component-group">
        <h4><?php esc_html_e('Validation States', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-form-showcase">
            <div class="evolvewp-core-form-row">
                <label class="evolvewp-core-form-label" for="demo-success-input"><?php esc_html_e('Success State', 'evolvewp-core'); ?></label>
                <input type="text" id="demo-success-input" class="evolvewp-core-form-input evolvewp-core-form-input-success" value="<?php esc_attr_e('Valid input', 'evolvewp-core'); ?>">
                <div class="evolvewp-core-form-feedback evolvewp-core-form-feedback-success">
                    <span class="dashicons dashicons-yes-alt"></span>
                    <?php esc_html_e('This field is valid', 'evolvewp-core'); ?>
                </div>
            </div>
            <div class="evolvewp-core-form-row">
                <label class="evolvewp-core-form-label" for="demo-error-input"><?php esc_html_e('Error State', 'evolvewp-core'); ?></label>
                <input type="text" id="demo-error-input" class="evolvewp-core-form-input evolvewp-core-form-input-error" value="<?php esc_attr_e('Invalid input', 'evolvewp-core'); ?>">
                <div class="evolvewp-core-form-feedback evolvewp-core-form-feedback-error">
                    <span class="dashicons dashicons-dismiss"></span>
                    <?php esc_html_e('This field has an error', 'evolvewp-core'); ?>
                </div>
            </div>
            <div class="evolvewp-core-form-row">
                <label class="evolvewp-core-form-label" for="demo-warning-input"><?php esc_html_e('Warning State', 'evolvewp-core'); ?></label>
                <input type="text" id="demo-warning-input" class="evolvewp-core-form-input evolvewp-core-form-input-warning" value="<?php esc_attr_e('Warning input', 'evolvewp-core'); ?>">
                <div class="evolvewp-core-form-feedback evolvewp-core-form-feedback-warning">
                    <span class="dashicons dashicons-warning"></span>
                    <?php esc_html_e('This field has a warning', 'evolvewp-core'); ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Input -->
    <div class="evolvewp-core-component-group">
        <h4><?php esc_html_e('Search Input', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-form-showcase">
            <div class="evolvewp-core-form-row">
                <label class="evolvewp-core-form-label" for="demo-search-input"><?php esc_html_e('Search', 'evolvewp-core'); ?></label>
                <div class="evolvewp-core-search-wrapper">
                    <input type="search" id="demo-search-input" class="evolvewp-core-form-input evolvewp-core-search-input" placeholder="<?php esc_attr_e('Search...', 'evolvewp-core'); ?>">
                    <span class="evolvewp-core-search-icon dashicons dashicons-search"></span>
                </div>
            </div>
        </div>
    </div>

    <!-- File Upload -->
    <div class="evolvewp-core-component-group">
        <h4><?php esc_html_e('File Upload', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-form-showcase">
            <div class="evolvewp-core-form-row">
                <label class="evolvewp-core-form-label" for="demo-file-input"><?php esc_html_e('File Upload', 'evolvewp-core'); ?></label>
                <input type="file" id="demo-file-input" class="evolvewp-core-form-file">
                <p class="evolvewp-core-form-description"><?php esc_html_e('Choose a file to upload (max 2MB)', 'evolvewp-core'); ?></p>
            </div>
        </div>
    </div>

    <!-- Form Layouts -->
    <div class="evolvewp-core-component-group">
        <h4><?php esc_html_e('Form Layouts', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-form-showcase">
            <!-- Horizontal Layout -->
            <div class="evolvewp-core-form-layout evolvewp-core-form-layout-horizontal">
                <h5><?php esc_html_e('Horizontal Layout', 'evolvewp-core'); ?></h5>
                <div class="evolvewp-core-form-row evolvewp-core-form-row-horizontal">
                    <label class="evolvewp-core-form-label evolvewp-core-form-label-horizontal" for="demo-horizontal-1"><?php esc_html_e('First Name:', 'evolvewp-core'); ?></label>
                    <input type="text" id="demo-horizontal-1" class="evolvewp-core-form-input">
                </div>
                <div class="evolvewp-core-form-row evolvewp-core-form-row-horizontal">
                    <label class="evolvewp-core-form-label evolvewp-core-form-label-horizontal" for="demo-horizontal-2"><?php esc_html_e('Last Name:', 'evolvewp-core'); ?></label>
                    <input type="text" id="demo-horizontal-2" class="evolvewp-core-form-input">
                </div>
            </div>

            <!-- Inline Layout -->
            <div class="evolvewp-core-form-layout evolvewp-core-form-layout-inline">
                <h5><?php esc_html_e('Inline Layout', 'evolvewp-core'); ?></h5>
                <div class="evolvewp-core-form-row evolvewp-core-form-row-inline">
                    <label class="evolvewp-core-form-label evolvewp-core-form-label-inline" for="demo-inline-1"><?php esc_html_e('City:', 'evolvewp-core'); ?></label>
                    <input type="text" id="demo-inline-1" class="evolvewp-core-form-input evolvewp-core-form-input-inline">
                    <label class="evolvewp-core-form-label evolvewp-core-form-label-inline" for="demo-inline-2"><?php esc_html_e('State:', 'evolvewp-core'); ?></label>
                    <select id="demo-inline-2" class="evolvewp-core-form-select evolvewp-core-form-select-inline">
                        <option value=""><?php esc_html_e('Select...', 'evolvewp-core'); ?></option>
                        <option value="ca"><?php esc_html_e('California', 'evolvewp-core'); ?></option>
                        <option value="ny"><?php esc_html_e('New York', 'evolvewp-core'); ?></option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Simple Contact Form -->
    <div class="evolvewp-core-component-group">
        <h4><?php esc_html_e('Simple Contact Form', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-form-showcase">
            <form method="post" action="" class="evolvewp-core-demo-form">
                <?php wp_nonce_field('evolvewp_core_ui_contact_form'); ?>
                <input type="hidden" name="evolvewp_core_form_action" value="contact_form">
                
                <div class="evolvewp-core-form-row">
                    <label class="evolvewp-core-form-label" for="contact-name"><?php esc_html_e('Name *', 'evolvewp-core'); ?></label>
                    <input type="text" id="contact-name" name="contact_name" class="evolvewp-core-form-input" required>
                </div>
                <div class="evolvewp-core-form-row">
                    <label class="evolvewp-core-form-label" for="contact-email"><?php esc_html_e('Email *', 'evolvewp-core'); ?></label>
                    <input type="email" id="contact-email" name="contact_email" class="evolvewp-core-form-input" required>
                </div>
                <div class="evolvewp-core-form-row">
                    <label class="evolvewp-core-form-label" for="contact-message"><?php esc_html_e('Message *', 'evolvewp-core'); ?></label>
                    <textarea id="contact-message" name="contact_message" class="evolvewp-core-form-textarea" rows="4" required></textarea>
                </div>
                <div class="evolvewp-core-form-actions">
                    <button type="submit" class="evolvewp-core-button evolvewp-core-button-primary"><?php esc_html_e('Send Message', 'evolvewp-core'); ?></button>
                </div>
            </form>
        </div>
    </div>

    <!-- Trading Settings Form -->
    <div class="evolvewp-core-component-group">
        <h4><?php esc_html_e('Trading Settings Form', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-form-showcase">
            <form method="post" action="" class="evolvewp-core-demo-form">
                <?php wp_nonce_field('evolvewp_core_ui_trading_settings'); ?>
                <input type="hidden" name="evolvewp_core_form_action" value="trading_settings">
                
                <div class="evolvewp-core-form-row">
                    <label class="evolvewp-core-form-label" for="risk-level"><?php esc_html_e('Risk Level', 'evolvewp-core'); ?></label>
                    <select id="risk-level" name="risk_level" class="evolvewp-core-form-select">
                        <option value="low"><?php esc_html_e('Low Risk', 'evolvewp-core'); ?></option>
                        <option value="medium" selected><?php esc_html_e('Medium Risk', 'evolvewp-core'); ?></option>
                        <option value="high"><?php esc_html_e('High Risk', 'evolvewp-core'); ?></option>
                    </select>
                </div>
                <div class="evolvewp-core-form-row">
                    <label class="evolvewp-core-form-label" for="max-investment"><?php esc_html_e('Max Investment ($)', 'evolvewp-core'); ?></label>
                    <input type="number" id="max-investment" name="max_investment" class="evolvewp-core-form-input" min="100" max="100000" value="5000">
                </div>
                <div class="evolvewp-core-form-row">
                    <fieldset class="evolvewp-core-form-fieldset">
                        <legend class="evolvewp-core-form-legend"><?php esc_html_e('Trading Preferences', 'evolvewp-core'); ?></legend>
                        <div class="evolvewp-core-form-checkbox-group">
                            <label class="evolvewp-core-form-checkbox-label">
                                <input type="checkbox" name="preferences[]" value="day_trading" class="evolvewp-core-form-checkbox">
                                <span class="evolvewp-core-form-checkbox-text"><?php esc_html_e('Day Trading', 'evolvewp-core'); ?></span>
                            </label>
                            <label class="evolvewp-core-form-checkbox-label">
                                <input type="checkbox" name="preferences[]" value="swing_trading" class="evolvewp-core-form-checkbox" checked>
                                <span class="evolvewp-core-form-checkbox-text"><?php esc_html_e('Swing Trading', 'evolvewp-core'); ?></span>
                            </label>
                            <label class="evolvewp-core-form-checkbox-label">
                                <input type="checkbox" name="preferences[]" value="long_term" class="evolvewp-core-form-checkbox">
                                <span class="evolvewp-core-form-checkbox-text"><?php esc_html_e('Long-term Investment', 'evolvewp-core'); ?></span>
                            </label>
                        </div>
                    </fieldset>
                </div>
                <div class="evolvewp-core-form-actions">
                    <button type="submit" class="evolvewp-core-button evolvewp-core-button-primary"><?php esc_html_e('Save Settings', 'evolvewp-core'); ?></button>
                    <button type="reset" class="evolvewp-core-button evolvewp-core-button-secondary"><?php esc_html_e('Reset', 'evolvewp-core'); ?></button>
                </div>
            </form>
        </div>
    </div>

    <!-- Ajax Validation Form -->
    <div class="evolvewp-core-component-group">
        <h4><?php esc_html_e('Ajax Validation Form', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-form-showcase">
            <form id="ajax-validation-form" class="evolvewp-core-demo-form">
                <?php wp_nonce_field('evolvewp_core_ui_ajax_validation', 'ajax_nonce'); ?>
                
                <div class="evolvewp-core-form-row">
                    <label class="evolvewp-core-form-label" for="username"><?php esc_html_e('Username *', 'evolvewp-core'); ?></label>
                    <input type="text" id="username" name="username" class="evolvewp-core-form-input" required>
                    <div id="username-feedback" class="evolvewp-core-form-feedback" style="display:none;"></div>
                </div>
                <div class="evolvewp-core-form-row">
                    <label class="evolvewp-core-form-label" for="symbol-check"><?php esc_html_e('Stock Symbol *', 'evolvewp-core'); ?></label>
                    <input type="text" id="symbol-check" name="symbol" class="evolvewp-core-form-input" placeholder="AAPL" required>
                    <div id="symbol-feedback" class="evolvewp-core-form-feedback" style="display:none;"></div>
                </div>
                <div class="evolvewp-core-form-actions">
                    <button type="submit" class="evolvewp-core-button evolvewp-core-button-primary" id="ajax-submit-btn"><?php esc_html_e('Validate & Submit', 'evolvewp-core'); ?></button>
                </div>
            </form>
        </div>
    </div>

    <script>
    jQuery(document).ready(function($) {
        // Username validation
        $('#username').on('blur', function() {
            var username = $(this).val();
            if (username.length < 3) return;
            
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'evolvewp_core_validate_username',
                    username: username,
                    nonce: $('#ajax_nonce').val()
                },
                success: function(response) {
                    var feedback = $('#username-feedback');
                    feedback.show();
                    
                    if (response.success) {
                        feedback.removeClass('evolvewp-core-form-feedback-error')
                               .addClass('evolvewp-core-form-feedback-success')
                               .html('<span class="dashicons dashicons-yes-alt"></span>' + response.data.message);
                        $('#username').removeClass('evolvewp-core-form-input-error')
                                     .addClass('evolvewp-core-form-input-success');
                    } else {
                        feedback.removeClass('evolvewp-core-form-feedback-success')
                               .addClass('evolvewp-core-form-feedback-error')
                               .html('<span class="dashicons dashicons-dismiss"></span>' + response.data.message);
                        $('#username').removeClass('evolvewp-core-form-input-success')
                                     .addClass('evolvewp-core-form-input-error');
                    }
                }
            });
        });
        
        // Symbol validation
        $('#symbol-check').on('blur', function() {
            var symbol = $(this).val().toUpperCase();
            if (symbol.length < 1) return;
            
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'evolvewp_core_validate_symbol',
                    symbol: symbol,
                    nonce: $('#ajax_nonce').val()
                },
                success: function(response) {
                    var feedback = $('#symbol-feedback');
                    feedback.show();
                    
                    if (response.success) {
                        feedback.removeClass('evolvewp-core-form-feedback-error')
                               .addClass('evolvewp-core-form-feedback-success')
                               .html('<span class="dashicons dashicons-yes-alt"></span>' + response.data.message);
                        $('#symbol-check').removeClass('evolvewp-core-form-input-error')
                                         .addClass('evolvewp-core-form-input-success');
                    } else {
                        feedback.removeClass('evolvewp-core-form-feedback-success')
                               .addClass('evolvewp-core-form-feedback-error')
                               .html('<span class="dashicons dashicons-dismiss"></span>' + response.data.message);
                        $('#symbol-check').removeClass('evolvewp-core-form-input-success')
                                         .addClass('evolvewp-core-form-input-error');
                    }
                }
            });
        });
        
        // Form submission
        $('#ajax-validation-form').on('submit', function(e) {
            e.preventDefault();
            
            $.ajax({
                url: ajaxurl,
                type: 'POST',
                data: {
                    action: 'evolvewp_core_submit_ajax_form',
                    username: $('#username').val(),
                    symbol: $('#symbol-check').val(),
                    nonce: $('#ajax_nonce').val()
                },
                success: function(response) {
                    if (response.success) {
                        alert('Form submitted successfully: ' + response.data.message);
                    } else {
                        alert('Error: ' + response.data.message);
                    }
                }
            });
        });
    });
    </script>
</div>
