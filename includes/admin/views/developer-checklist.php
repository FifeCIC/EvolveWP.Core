<?php
/**
 * Developer Checklist View
 *
 * @package EvolveWP Core/Admin/Views
 */

if (!defined('ABSPATH')) exit;

// Only show in dev environment
if (!EvolveWP_Core_Developer_Mode::is_dev_environment()) {
    wp_die('Access denied');
}

$evolvewp_core_checklist_file = plugin_dir_path(EVOLVEWP_CORE_PLUGIN_FILE) . 'docs/DEVELOPER-CHECKLIST.md';
$checklist = file_exists($evolvewp_core_checklist_file) ? file_get_contents($evolvewp_core_checklist_file) : '';
?>

<div class="wrap evolvewp-core-developer-checklist">
    <h1><?php esc_html_e('Developer Checklist', 'evolvewp-core'); ?></h1>
    
    <div class="evolvewp-core-checklist-content">
        <?php if ($checklist): ?>
            <div class="markdown-content">
                <?php echo wp_kses_post(wpautop($checklist)); ?>
            </div>
        <?php else: ?>
            <p><?php esc_html_e('Checklist file not found.', 'evolvewp-core'); ?></p>
        <?php endif; ?>
    </div>
</div>


