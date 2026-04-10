<?php
/**
 * UI Library Button Components Partial
 *
 * @package evolvewp-core/Admin/Views/Partials
 * @version 1.0.7
 */

defined('ABSPATH') || exit;
?>
<div class="evolvewp-core-ui-section">
    <h3><?php esc_html_e('Button Components', 'evolvewp-core'); ?></h3>
    <p><?php esc_html_e('Standard button variations for consistent UI interactions.', 'evolvewp-core'); ?></p>

    <!-- Primary Buttons -->
    <div class="evolvewp-core-component-group">
        <h4><?php esc_html_e('Primary Buttons', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-component-showcase">
            <button class="button button-primary"><?php esc_html_e('Primary Button', 'evolvewp-core'); ?></button>
            <button class="button button-primary" disabled><?php esc_html_e('Disabled Primary', 'evolvewp-core'); ?></button>
            <button class="button button-primary button-large"><?php esc_html_e('Large Primary', 'evolvewp-core'); ?></button>
            <button class="button button-primary button-small"><?php esc_html_e('Small Primary', 'evolvewp-core'); ?></button>
        </div>
    </div>

    <!-- Secondary Buttons -->
    <div class="evolvewp-core-component-group">
        <h4><?php esc_html_e('Secondary Buttons', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-component-showcase">
            <button class="button button-secondary"><?php esc_html_e('Secondary Button', 'evolvewp-core'); ?></button>
            <button class="button button-secondary" disabled><?php esc_html_e('Disabled Secondary', 'evolvewp-core'); ?></button>
            <button class="button button-secondary button-large"><?php esc_html_e('Large Secondary', 'evolvewp-core'); ?></button>
            <button class="button button-secondary button-small"><?php esc_html_e('Small Secondary', 'evolvewp-core'); ?></button>
        </div>
    </div>

    <!-- Icon Buttons -->
    <div class="evolvewp-core-component-group">
        <h4><?php esc_html_e('Icon Buttons', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-component-showcase">
            <button class="button button-primary">
                <span class="dashicons dashicons-plus-alt"></span>
                <?php esc_html_e('Add New', 'evolvewp-core'); ?>
            </button>
            <button class="button button-secondary">
                <span class="dashicons dashicons-edit"></span>
                <?php esc_html_e('Edit', 'evolvewp-core'); ?>
            </button>
            <button class="button button-secondary">
                <span class="dashicons dashicons-trash"></span>
                <?php esc_html_e('Delete', 'evolvewp-core'); ?>
            </button>
            <button class="button button-secondary">
                <span class="dashicons dashicons-download"></span>
                <?php esc_html_e('Download', 'evolvewp-core'); ?>
            </button>
        </div>
    </div>

    <!-- Link Buttons -->
    <div class="evolvewp-core-component-group">
        <h4><?php esc_html_e('Link Buttons', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-component-showcase">
            <button class="button-link"><?php esc_html_e('Link Button', 'evolvewp-core'); ?></button>
            <button class="button-link-delete"><?php esc_html_e('Delete Link', 'evolvewp-core'); ?></button>
            <button class="button-link" disabled><?php esc_html_e('Disabled Link', 'evolvewp-core'); ?></button>
        </div>
    </div>

    <!-- Button Groups -->
    <div class="evolvewp-core-component-group">
        <h4><?php esc_html_e('Button Groups', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-component-showcase">
            <div class="button-group">
                <button class="button button-secondary"><?php esc_html_e('Left', 'evolvewp-core'); ?></button>
                <button class="button button-secondary"><?php esc_html_e('Center', 'evolvewp-core'); ?></button>
                <button class="button button-secondary"><?php esc_html_e('Right', 'evolvewp-core'); ?></button>
            </div>
        </div>
    </div>

    <!-- API Status Buttons -->
    <div class="evolvewp-core-component-group">
        <h4><?php esc_html_e('API Status Buttons', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-component-showcase">
            <button class="button"><?php esc_html_e('Call Test', 'evolvewp-core'); ?></button>
            <button class="button"><?php esc_html_e('Query Test', 'evolvewp-core'); ?></button>
            <button class="button"><?php esc_html_e('Status Details', 'evolvewp-core'); ?></button>
            <button class="button"><?php esc_html_e('Switch to Paper', 'evolvewp-core'); ?></button>
            <button class="button"><?php esc_html_e('Switch to Live', 'evolvewp-core'); ?></button>
            <button class="button"><?php esc_html_e('Enable', 'evolvewp-core'); ?></button>
            <button class="button"><?php esc_html_e('Disable', 'evolvewp-core'); ?></button>
        </div>
    </div>

    <!-- Status Badge Buttons -->
    <div class="evolvewp-core-component-group">
        <h4><?php esc_html_e('Status Badge Buttons', 'evolvewp-core'); ?></h4>
        <div class="evolvewp-core-component-showcase">
            <span class="status-badge status-active"><?php esc_html_e('Operational', 'evolvewp-core'); ?></span>
            <span class="status-badge status-inactive"><?php esc_html_e('Disabled', 'evolvewp-core'); ?></span>
            <span class="type-badge type-data"><?php esc_html_e('Data Only', 'evolvewp-core'); ?></span>
            <span class="type-badge type-trading"><?php esc_html_e('Trading', 'evolvewp-core'); ?></span>
            <span class="mode-badge mode-live"><?php esc_html_e('Live', 'evolvewp-core'); ?></span>
            <span class="mode-badge mode-paper"><?php esc_html_e('Paper', 'evolvewp-core'); ?></span>
            <span class="rate-limit-badge rate-normal"><?php esc_html_e('Normal', 'evolvewp-core'); ?></span>
        </div>
    </div>
</div>
