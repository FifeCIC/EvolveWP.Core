<?php
/**
 * UI Library Status Indicators Partial
 *
 * @package evolvewp-core/Admin/Views/Partials
 * @version 1.2.0
 */

defined('ABSPATH') || exit;
?>
<div class="evolvewp-core-ui-section">
    <h3><?php esc_html_e('Status Indicators', 'evolvewp-core'); ?></h3>
    <p><?php esc_html_e('Visual indicators for trading status, market conditions, and data states using existing evolvewp-core styles.', 'evolvewp-core'); ?></p>
    
    <div class="evolvewp-core-component-group">
        <!-- Trading Status Badges -->
        <div class="component-demo">
            <h4><?php esc_html_e('Trading Status Badges', 'evolvewp-core'); ?></h4>
            <div class="evolvewp-core-component-showcase">
                <div class="status-example">
                    <div class="status-label"><?php esc_html_e('Position Status', 'evolvewp-core'); ?></div>
                    <div class="status-badges-row">
                        <span class="evolvewp-core-badge evolvewp-core-badge-success"><?php esc_html_e('Open', 'evolvewp-core'); ?></span>
                        <span class="evolvewp-core-badge evolvewp-core-badge-warning"><?php esc_html_e('Pending', 'evolvewp-core'); ?></span>
                        <span class="evolvewp-core-badge evolvewp-core-badge-error"><?php esc_html_e('Closed', 'evolvewp-core'); ?></span>
                        <span class="evolvewp-core-badge evolvewp-core-badge-info"><?php esc_html_e('Monitoring', 'evolvewp-core'); ?></span>
                    </div>
                </div>
                
                <div class="status-example">
                    <div class="status-label"><?php esc_html_e('Market Status', 'evolvewp-core'); ?></div>
                    <div class="status-badges-row">
                        <span class="evolvewp-core-badge evolvewp-core-badge-success">
                            <span class="dashicons dashicons-yes-alt"></span>
                            <?php esc_html_e('Market Open', 'evolvewp-core'); ?>
                        </span>
                        <span class="evolvewp-core-badge evolvewp-core-badge-error">
                            <span class="dashicons dashicons-dismiss"></span>
                            <?php esc_html_e('Market Closed', 'evolvewp-core'); ?>
                        </span>
                        <span class="evolvewp-core-badge evolvewp-core-badge-warning">
                            <span class="dashicons dashicons-clock"></span>
                            <?php esc_html_e('Pre-Market', 'evolvewp-core'); ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Connection Status -->
        <div class="component-demo">
            <h4><?php esc_html_e('Connection Status', 'evolvewp-core'); ?></h4>
            <div class="evolvewp-core-component-showcase">
                <div class="connection-status-grid">
                    <div class="connection-status-item">
                        <div class="connection-status-header">
                            <span class="connection-status-dot connection-status-connected"></span>
                            <span class="connection-status-label"><?php esc_html_e('Alpha Vantage API', 'evolvewp-core'); ?></span>
                        </div>
                        <div class="connection-status-details">
                            <small><?php esc_html_e('Connected • 25ms latency', 'evolvewp-core'); ?></small>
                        </div>
                    </div>
                    
                    <div class="connection-status-item">
                        <div class="connection-status-header">
                            <span class="connection-status-dot connection-status-warning"></span>
                            <span class="connection-status-label"><?php esc_html_e('Trading Platform', 'evolvewp-core'); ?></span>
                        </div>
                        <div class="connection-status-details">
                            <small><?php esc_html_e('Limited • Rate limited', 'evolvewp-core'); ?></small>
                        </div>
                    </div>
                    
                    <div class="connection-status-item">
                        <div class="connection-status-header">
                            <span class="connection-status-dot connection-status-error"></span>
                            <span class="connection-status-label"><?php esc_html_e('News Feed', 'evolvewp-core'); ?></span>
                        </div>
                        <div class="connection-status-details">
                            <small><?php esc_html_e('Disconnected • Check credentials', 'evolvewp-core'); ?></small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Performance Indicators -->
        <div class="component-demo">
            <h4><?php esc_html_e('Performance Indicators', 'evolvewp-core'); ?></h4>
            <div class="evolvewp-core-component-showcase">
                <div class="performance-indicators-grid">
                    <div class="performance-card">
                        <div class="performance-value positive">+12.5%</div>
                        <div class="performance-label"><?php esc_html_e('Portfolio Return', 'evolvewp-core'); ?></div>
                        <div class="performance-trend">
                            <span class="dashicons dashicons-arrow-up-alt"></span>
                            <span class="trend-value">+2.3%</span>
                        </div>
                    </div>
                    
                    <div class="performance-card">
                        <div class="performance-value negative">-3.8%</div>
                        <div class="performance-label"><?php esc_html_e('Daily P&L', 'evolvewp-core'); ?></div>
                        <div class="performance-trend">
                            <span class="dashicons dashicons-arrow-down-alt"></span>
                            <span class="trend-value">-1.2%</span>
                        </div>
                    </div>
                    
                    <div class="performance-card">
                        <div class="performance-value neutral">$45,230</div>
                        <div class="performance-label"><?php esc_html_e('Available Balance', 'evolvewp-core'); ?></div>
                        <div class="performance-trend">
                            <span class="dashicons dashicons-minus"></span>
                            <span class="trend-value">0.0%</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Activity Status -->
        <div class="component-demo">
            <h4><?php esc_html_e('Activity Status', 'evolvewp-core'); ?></h4>
            <div class="evolvewp-core-component-showcase">
                <div class="activity-status-list">
                    <div class="activity-status-item">
                        <div class="activity-status-icon">
                            <span class="spinner is-active"></span>
                        </div>
                        <div class="activity-status-content">
                            <div class="activity-status-title"><?php esc_html_e('Processing Order', 'evolvewp-core'); ?></div>
                            <div class="activity-status-description"><?php esc_html_e('BUY 100 AAPL @ Market', 'evolvewp-core'); ?></div>
                        </div>
                        <div class="activity-status-time"><?php esc_html_e('2m ago', 'evolvewp-core'); ?></div>
                    </div>
                    
                    <div class="activity-status-item">
                        <div class="activity-status-icon activity-success">
                            <span class="dashicons dashicons-yes-alt"></span>
                        </div>
                        <div class="activity-status-content">
                            <div class="activity-status-title"><?php esc_html_e('Order Filled', 'evolvewp-core'); ?></div>
                            <div class="activity-status-description"><?php esc_html_e('SELL 50 TSLA @ $245.50', 'evolvewp-core'); ?></div>
                        </div>
                        <div class="activity-status-time"><?php esc_html_e('5m ago', 'evolvewp-core'); ?></div>
                    </div>
                    
                    <div class="activity-status-item">
                        <div class="activity-status-icon activity-error">
                            <span class="dashicons dashicons-warning"></span>
                        </div>
                        <div class="activity-status-content">
                            <div class="activity-status-title"><?php esc_html_e('Order Rejected', 'evolvewp-core'); ?></div>
                            <div class="activity-status-description"><?php esc_html_e('Insufficient buying power', 'evolvewp-core'); ?></div>
                        </div>
                        <div class="activity-status-time"><?php esc_html_e('8m ago', 'evolvewp-core'); ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Process Status Indicators -->
        <div class="component-demo">
            <h4><?php esc_html_e('Process Status Indicators', 'evolvewp-core'); ?></h4>
            <div class="evolvewp-core-component-showcase">
                <div class="process-status-examples">
                    <div class="process-status-item">
                        <span class="process-status-dot process-status-running"></span>
                        <span class="process-status-label"><?php esc_html_e('Running Process', 'evolvewp-core'); ?></span>
                        <span class="process-runtime">00:02:45</span>
                    </div>
                    
                    <div class="process-status-item">
                        <span class="process-status-dot process-status-stopped"></span>
                        <span class="process-status-label"><?php esc_html_e('Stopped Process', 'evolvewp-core'); ?></span>
                        <span class="process-runtime">--:--:--</span>
                    </div>
                    
                    <div class="process-status-item">
                        <span class="process-status-dot process-status-error"></span>
                        <span class="process-status-label"><?php esc_html_e('Error State', 'evolvewp-core'); ?></span>
                        <span class="process-runtime">Failed</span>
                    </div>
                </div>
                
                <div class="component-notes">
                    <h5><?php esc_html_e('Usage Notes:', 'evolvewp-core'); ?></h5>
                    <ul>
                        <li><?php esc_html_e('Green dot with pulse animation indicates active/running state', 'evolvewp-core'); ?></li>
                        <li><?php esc_html_e('Red dot indicates stopped/inactive state', 'evolvewp-core'); ?></li>
                        <li><?php esc_html_e('Orange dot indicates error or warning state', 'evolvewp-core'); ?></li>
                        <li><?php esc_html_e('Runtime counter uses monospace font for consistent alignment', 'evolvewp-core'); ?></li>
                    </ul>
                </div>
            </div>
        </div>
        
        <!-- Data Freshness Indicators -->
        <div class="component-demo">
            <h4><?php esc_html_e('Data Freshness Indicators', 'evolvewp-core'); ?></h4>
            <div class="evolvewp-core-component-showcase">
                <div class="data-freshness-grid">
                    <div class="data-freshness-item">
                        <div class="data-freshness-header">
                            <span class="data-freshness-title"><?php esc_html_e('Market Data', 'evolvewp-core'); ?></span>
                            <span class="data-freshness-indicator fresh">
                                <span class="dashicons dashicons-update"></span>
                            </span>
                        </div>
                        <div class="data-freshness-timestamp"><?php esc_html_e('Last updated: 2 seconds ago', 'evolvewp-core'); ?></div>
                    </div>
                    
                    <div class="data-freshness-item">
                        <div class="data-freshness-header">
                            <span class="data-freshness-title"><?php esc_html_e('Portfolio Values', 'evolvewp-core'); ?></span>
                            <span class="data-freshness-indicator stale">
                                <span class="dashicons dashicons-clock"></span>
                            </span>
                        </div>
                        <div class="data-freshness-timestamp"><?php esc_html_e('Last updated: 5 minutes ago', 'evolvewp-core'); ?></div>
                    </div>
                    
                    <div class="data-freshness-item">
                        <div class="data-freshness-header">
                            <span class="data-freshness-title"><?php esc_html_e('News Feed', 'evolvewp-core'); ?></span>
                            <span class="data-freshness-indicator error">
                                <span class="dashicons dashicons-dismiss"></span>
                            </span>
                        </div>
                        <div class="data-freshness-timestamp"><?php esc_html_e('Update failed - check connection', 'evolvewp-core'); ?></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Health Check Status -->
        <div class="component-demo">
            <h4><?php esc_html_e('System Health Status', 'evolvewp-core'); ?></h4>
            <div class="evolvewp-core-component-showcase">
                <div class="health-check-container">
                    <div class="health-check-overall">
                        <div class="health-check-score">
                            <div class="health-score-value">87%</div>
                            <div class="health-score-label"><?php esc_html_e('System Health', 'evolvewp-core'); ?></div>
                        </div>
                        <div class="health-check-status health-good">
                            <span class="dashicons dashicons-yes-alt"></span>
                            <?php esc_html_e('Good', 'evolvewp-core'); ?>
                        </div>
                    </div>
                    
                    <div class="health-check-details">
                        <div class="health-check-item">
                            <span class="health-check-icon health-check-pass">
                                <span class="dashicons dashicons-yes"></span>
                            </span>
                            <span class="health-check-label"><?php esc_html_e('API Connections', 'evolvewp-core'); ?></span>
                            <span class="health-check-value"><?php esc_html_e('3/3 Active', 'evolvewp-core'); ?></span>
                        </div>
                        
                        <div class="health-check-item">
                            <span class="health-check-icon health-check-warning">
                                <span class="dashicons dashicons-warning"></span>
                            </span>
                            <span class="health-check-label"><?php esc_html_e('Data Sync', 'evolvewp-core'); ?></span>
                            <span class="health-check-value"><?php esc_html_e('2 minute delay', 'evolvewp-core'); ?></span>
                        </div>
                        
                        <div class="health-check-item">
                            <span class="health-check-icon health-check-pass">
                                <span class="dashicons dashicons-yes"></span>
                            </span>
                            <span class="health-check-label"><?php esc_html_e('Database', 'evolvewp-core'); ?></span>
                            <span class="health-check-value"><?php esc_html_e('Optimal', 'evolvewp-core'); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Trading Signals Status -->
        <div class="component-demo">
            <h4><?php esc_html_e('Trading Signals Status', 'evolvewp-core'); ?></h4>
            <div class="evolvewp-core-component-showcase">
                <div class="signals-status-grid">
                    <div class="signal-status-card signal-bullish">
                        <div class="signal-status-header">
                            <span class="signal-status-icon">
                                <span class="dashicons dashicons-arrow-up-alt"></span>
                            </span>
                            <span class="signal-status-label"><?php esc_html_e('Bullish Signal', 'evolvewp-core'); ?></span>
                        </div>
                        <div class="signal-status-count">12</div>
                        <div class="signal-status-description"><?php esc_html_e('Active buy signals', 'evolvewp-core'); ?></div>
                    </div>
                    
                    <div class="signal-status-card signal-bearish">
                        <div class="signal-status-header">
                            <span class="signal-status-icon">
                                <span class="dashicons dashicons-arrow-down-alt"></span>
                            </span>
                            <span class="signal-status-label"><?php esc_html_e('Bearish Signal', 'evolvewp-core'); ?></span>
                        </div>
                        <div class="signal-status-count">5</div>
                        <div class="signal-status-description"><?php esc_html_e('Active sell signals', 'evolvewp-core'); ?></div>
                    </div>
                    
                    <div class="signal-status-card signal-neutral">
                        <div class="signal-status-header">
                            <span class="signal-status-icon">
                                <span class="dashicons dashicons-minus"></span>
                            </span>
                            <span class="signal-status-label"><?php esc_html_e('Neutral', 'evolvewp-core'); ?></span>
                        </div>
                        <div class="signal-status-count">28</div>
                        <div class="signal-status-description"><?php esc_html_e('Watchlist items', 'evolvewp-core'); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php
    // Add interactive demo script — variable prefixed with evolvewp_core_ to satisfy global variable naming standards.
    $evolvewp_core_status_script = "
        jQuery(document).ready(function($) {
            // Simulate real-time updates for connection status
            function updateConnectionStatus() {
                $('.connection-status-dot').each(function() {
                    var dot = $(this);
                    var statusClasses = ['connection-status-connected', 'connection-status-warning', 'connection-status-error'];
                    var currentClass = statusClasses.find(cls => dot.hasClass(cls));
                    
                    // Randomly change status occasionally
                    if (Math.random() < 0.1) {
                        var newClass = statusClasses[Math.floor(Math.random() * statusClasses.length)];
                        dot.removeClass(statusClasses.join(' ')).addClass(newClass);
                        
                        // Update status text
                        var statusText = '';
                        switch(newClass) {
                            case 'connection-status-connected':
                                statusText = 'Connected • ' + Math.floor(Math.random() * 50 + 10) + 'ms latency';
                                break;
                            case 'connection-status-warning':
                                statusText = 'Limited • Rate limited';
                                break;
                            case 'connection-status-error':
                                statusText = 'Disconnected • Check credentials';
                                break;
                        }
                        dot.closest('.connection-status-item').find('.connection-status-details small').text(statusText);
                    }
                });
            }
            
            // Simulate performance value changes
            function updatePerformanceValues() {
                $('.performance-value').each(function() {
                    var element = $(this);
                    if (Math.random() < 0.2) {
                        var currentText = element.text();
                        var isPercentage = currentText.includes('%');
                        var isDollar = currentText.includes('$');
                        
                        if (isPercentage && !isDollar) {
                            var value = parseFloat(currentText.replace(/[^-\d.]/g, ''));
                            var change = (Math.random() - 0.5) * 2; // -1 to +1
                            var newValue = value + change;
                            var newText = (newValue >= 0 ? '+' : '') + newValue.toFixed(1) + '%';
                            
                            element.text(newText);
                            element.removeClass('positive negative neutral');
                            if (newValue > 0) {
                                element.addClass('positive');
                            } else if (newValue < 0) {
                                element.addClass('negative');
                            } else {
                                element.addClass('neutral');
                            }
                        }
                    }
                });
            }
            
            // Simulate data freshness updates
            function updateDataFreshness() {
                $('.data-freshness-timestamp').each(function() {
                    var element = $(this);
                    var text = element.text();
                    
                    if (text.includes('seconds ago')) {
                        var seconds = parseInt(text.match(/\\d+/)[0]) + 1;
                        if (seconds >= 60) {
                            element.text('Last updated: 1 minute ago');
                            element.siblings('.data-freshness-header').find('.data-freshness-indicator')
                                .removeClass('fresh').addClass('stale');
                        } else {
                            element.text('Last updated: ' + seconds + ' seconds ago');
                        }
                    } else if (text.includes('minute ago') || text.includes('minutes ago')) {
                        var minutes = parseInt(text.match(/\\d+/)[0]) + 1;
                        element.text('Last updated: ' + minutes + ' minute' + (minutes > 1 ? 's' : '') + ' ago');
                        if (minutes > 10) {
                            element.siblings('.data-freshness-header').find('.data-freshness-indicator')
                                .removeClass('fresh stale').addClass('error');
                            element.text('Update failed - check connection');
                        }
                    }
                });
            }
            
            // Start simulations
            setInterval(updateConnectionStatus, 3000);
            setInterval(updatePerformanceValues, 5000);
            setInterval(updateDataFreshness, 2000);
            
            // Click handlers for status badges
            $('.evolvewp-core-badge').on('click', function() {
                alert('Status: ' + $(this).text().trim());
            });
            
            // Click handlers for health check items
            $('.health-check-item').on('click', function() {
                var label = $(this).find('.health-check-label').text();
                var value = $(this).find('.health-check-value').text();
                alert(label + ': ' + value);
            });
        });
    ";
    
    wp_add_inline_script('jquery', $evolvewp_core_status_script);
    ?>
</div>
