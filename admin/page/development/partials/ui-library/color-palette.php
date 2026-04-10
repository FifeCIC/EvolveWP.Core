<?php
/**
 * UI Library Color Palette Partial
 *
 * @package evolvewp-core/Admin/Views/Partials
 * @version 1.0.0
 */

defined('ABSPATH') || exit;
?>
<div class="evolvewp-core-ui-section">
    <h3><?php esc_html_e('Color Palette', 'evolvewp-core'); ?></h3>
    <p><?php esc_html_e('The evolvewp-core color system uses CSS custom properties for consistent theming.', 'evolvewp-core'); ?></p>

    <!-- Primary Colors -->
    <div class="evolvewp-core-color-group">
        <h4><?php esc_html_e('Primary Colors', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-color-grid">
            <div class="evolvewp-core-color-item" onclick=evolvewp-coreUILibrary.showColorInfo(this, 'Primary', '#2271b1', '--evolvewp-core-color-primary')">
                <div class="evolvewp-core-color-swatch evolvewp-core-color-primary"></div>
                <div class="evolvewp-core-color-info">
                    <span class="evolvewp-core-color-name">Primary</span>
                    <span class="evolvewp-core-color-value">#2271b1</span>
                </div>
            </div>
            <div class="evolvewp-core-color-item" onclick=evolvewp-coreUILibrary.showColorInfo(this, 'Primary Dark', '#135e96', '--evolvewp-core-color-primary-dark')">
                <div class="evolvewp-core-color-swatch evolvewp-core-color-primary-dark"></div>
                <div class="evolvewp-core-color-info">
                    <span class="evolvewp-core-color-name">Primary Dark</span>
                    <span class="evolvewp-core-color-value">#135e96</span>
                </div>
            </div>
            <div class="evolvewp-core-color-item" onclick=evolvewp-coreUILibrary.showColorInfo(this, 'Primary Light', '#72aee6', '--evolvewp-core-color-primary-light')">
                <div class="evolvewp-core-color-swatch evolvewp-core-color-primary-light"></div>
                <div class="evolvewp-core-color-info">
                    <span class="evolvewp-core-color-name">Primary Light</span>
                    <span class="evolvewp-core-color-value">#72aee6</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Colors -->
    <div class="evolvewp-core-color-group">
        <h4><?php esc_html_e('Status Colors', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-color-grid">
            <div class="evolvewp-core-color-item" onclick=evolvewp-coreUILibrary.showColorInfo(this, 'Success', '#00a32a', '--evolvewp-core-color-success')">
                <div class="evolvewp-core-color-swatch evolvewp-core-color-success"></div>
                <div class="evolvewp-core-color-info">
                    <span class="evolvewp-core-color-name">Success</span>
                    <span class="evolvewp-core-color-value">#00a32a</span>
                </div>
            </div>
            <div class="evolvewp-core-color-item" onclick=evolvewp-coreUILibrary.showColorInfo(this, 'Warning', '#dba617', '--evolvewp-core-color-warning')">
                <div class="evolvewp-core-color-swatch evolvewp-core-color-warning"></div>
                <div class="evolvewp-core-color-info">
                    <span class="evolvewp-core-color-name">Warning</span>
                    <span class="evolvewp-core-color-value">#dba617</span>
                </div>
            </div>
            <div class="evolvewp-core-color-item" onclick=evolvewp-coreUILibrary.showColorInfo(this, 'Error', '#d63638', '--evolvewp-core-color-error')">
                <div class="evolvewp-core-color-swatch evolvewp-core-color-error"></div>
                <div class="evolvewp-core-color-info">
                    <span class="evolvewp-core-color-name">Error</span>
                    <span class="evolvewp-core-color-value">#d63638</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Neutral Colors -->
    <div class="evolvewp-core-color-group">
        <h4><?php esc_html_e('Neutral Colors', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-color-grid">
            <div class="evolvewp-core-color-item" onclick=evolvewp-coreUILibrary.showColorInfo(this, 'White', '#ffffff', '--evolvewp-core-color-white')">
                <div class="evolvewp-core-color-swatch evolvewp-core-color-white"></div>
                <div class="evolvewp-core-color-info">
                    <span class="evolvewp-core-color-name">White</span>
                    <span class="evolvewp-core-color-value">#ffffff</span>
                </div>
            </div>
            <div class="evolvewp-core-color-item" onclick=evolvewp-coreUILibrary.showColorInfo(this, 'Gray 100', '#f0f0f1', '--evolvewp-core-color-gray-100')">
                <div class="evolvewp-core-color-swatch evolvewp-core-color-gray-100"></div>
                <div class="evolvewp-core-color-info">
                    <span class="evolvewp-core-color-name">Gray 100</span>
                    <span class="evolvewp-core-color-value">#f0f0f1</span>
                </div>
            </div>
            <div class="evolvewp-core-color-item" onclick=evolvewp-coreUILibrary.showColorInfo(this, 'Gray 300', '#dcdcde', '--evolvewp-core-color-gray-300')">
                <div class="evolvewp-core-color-swatch evolvewp-core-color-gray-300"></div>
                <div class="evolvewp-core-color-info">
                    <span class="evolvewp-core-color-name">Gray 300</span>
                    <span class="evolvewp-core-color-value">#dcdcde</span>
                </div>
            </div>
            <div class="evolvewp-core-color-item" onclick=evolvewp-coreUILibrary.showColorInfo(this, 'Gray 500', '#a7aaad', '--evolvewp-core-color-gray-500')">
                <div class="evolvewp-core-color-swatch evolvewp-core-color-gray-500"></div>
                <div class="evolvewp-core-color-info">
                    <span class="evolvewp-core-color-name">Gray 500</span>
                    <span class="evolvewp-core-color-value">#a7aaad</span>
                </div>
            </div>
            <div class="evolvewp-core-color-item" onclick=evolvewp-coreUILibrary.showColorInfo(this, 'Gray 700', '#646970', '--evolvewp-core-color-gray-700')">
                <div class="evolvewp-core-color-swatch evolvewp-core-color-gray-700"></div>
                <div class="evolvewp-core-color-info">
                    <span class="evolvewp-core-color-name">Gray 700</span>
                    <span class="evolvewp-core-color-value">#646970</span>
                </div>
            </div>
            <div class="evolvewp-core-color-item" onclick=evolvewp-coreUILibrary.showColorInfo(this, 'Gray 900', '#1d2327', '--evolvewp-core-color-gray-900')">
                <div class="evolvewp-core-color-swatch evolvewp-core-color-gray-900"></div>
                <div class="evolvewp-core-color-info">
                    <span class="evolvewp-core-color-name">Gray 900</span>
                    <span class="evolvewp-core-color-value">#1d2327</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Color Information Display -->
    <div id="evolvewp-core-color-info-display" class="evolvewp-core-color-info-panel" style="display: none;">
        <h4><?php esc_html_e('Color Information', 'evolvewp-core'); ?></h4>
        <div id="evolvewp-core-color-details"></div>
    </div>
</div>
