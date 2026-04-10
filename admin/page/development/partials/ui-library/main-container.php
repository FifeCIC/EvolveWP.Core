<?php
/**
 * EvolveWP Core UI Library Main Container
 *
 * @package EvolveWP Core/Admin/Views/Partials
 */

defined('ABSPATH') || exit;

$evolvewp_core_ui_sections = array(
    'color-palette' => __('Color Palette', 'evolvewp-core'),
    'button-components' => __('Button Components', 'evolvewp-core'),
    'form-components' => __('Form Components', 'evolvewp-core'),
    'notice-components' => __('Notice Components', 'evolvewp-core'),
    'controls-actions' => __('Controls & Actions', 'evolvewp-core'),
    'filters-search' => __('Filters & Search', 'evolvewp-core'),
    'pagination-controls' => __('Pagination Controls', 'evolvewp-core'),
    'progress-indicators' => __('Progress Indicators', 'evolvewp-core'),
    'animation-showcase' => __('Animation Showcase', 'evolvewp-core'),
    'accordion-components' => __('Accordion Components', 'evolvewp-core'),
    'status-indicators' => __('Status Indicators', 'evolvewp-core'),
    'data-analysis-components' => __('Data Analysis Components', 'evolvewp-core'),
    'chart-visualization' => __('Chart Visualization', 'evolvewp-core'),
    'modal-components' => __('Modal Components', 'evolvewp-core'),
    'tooltips' => __('Tooltips', 'evolvewp-core'),
    'pointers' => __('Pointers', 'evolvewp-core')
);
?>

<div class="wrap evolvewp-core-ui-library">
    <h1><?php esc_html_e('EvolveWP Core UI Library', 'evolvewp-core'); ?></h1>
    <p class="description"><?php esc_html_e('Comprehensive showcase of EvolveWP Core UI components, styles, and interactive elements.', 'evolvewp-core'); ?></p>
    
    <!-- Section Visibility Controls -->
    <div class="evolvewp-core-ui-section-controls">
        <div class="evolvewp-core-card">
            <div class="evolvewp-core-card-header">
                <h3><?php esc_html_e('Section Visibility Controls', 'evolvewp-core'); ?></h3>
                <div class="control-actions">
                    <button type="button" class="button button-secondary" id="show-all-sections">
                        <?php esc_html_e('Show All', 'evolvewp-core'); ?>
                    </button>
                    <button type="button" class="button button-secondary" id="hide-all-sections">
                        <?php esc_html_e('Hide All', 'evolvewp-core'); ?>
                    </button>
                </div>
            </div>
            <div class="evolvewp-core-card-body">
                <p class="description">
                    <?php esc_html_e('Use these controls to show/hide specific sections while working on styles.', 'evolvewp-core'); ?>
                </p>
                <div class="section-toggles">
                    <?php foreach ($evolvewp_core_ui_sections as $evolvewp_core_section_id => $evolvewp_core_section_name) : ?>
                        <label class="section-toggle">
                            <input type="checkbox" 
                                   id="toggle-<?php echo esc_attr($evolvewp_core_section_id); ?>" 
                                   class="section-toggle-checkbox" 
                                   data-section="<?php echo esc_attr($evolvewp_core_section_id); ?>" 
                                   checked>
                            <span class="section-toggle-label"><?php echo esc_html($evolvewp_core_section_name); ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
    
    <?php
    $evolvewp_core_sections = array(
        'color-palette.php',
        'button-components.php',
        'form-components.php',
        'notice-components.php',
        'controls-actions.php',
        'filters-search.php',
        'pagination-controls.php',
        'progress-indicators.php',
        'animation-showcase.php',
        'accordion-components.php',
        'status-indicators.php',
        'data-analysis-components.php',
        'chart-visualization.php',
        'modal-components.php',
        'tooltips.php',
        'pointers.php'
    );
    
    $evolvewp_core_partials_dir = EVOLVEWP_CORE_PLUGIN_DIR_PATH . 'admin/page/development/partials/ui-library/';
    
    foreach ($evolvewp_core_sections as $evolvewp_core_section) {
        $evolvewp_core_section_id = str_replace('.php', '', $evolvewp_core_section);
        $evolvewp_core_section_path = $evolvewp_core_partials_dir . $evolvewp_core_section;
        
        echo '<div class="ui-library-section" data-section-id="' . esc_attr($evolvewp_core_section_id) . '" id="section-' . esc_attr($evolvewp_core_section_id) . '">';
        
        if (file_exists($evolvewp_core_section_path)) {
            require_once $evolvewp_core_section_path;
        } else {
            $evolvewp_core_section_name = str_replace(array('-', '.php'), array(' ', ''), $evolvewp_core_section);
            $evolvewp_core_section_name = ucwords($evolvewp_core_section_name);
            echo '<div class="evolvewp-core-ui-section">';
            echo '<h3>' . esc_html($evolvewp_core_section_name) . '</h3>';
            /* translators: %s: Section name */
            echo '<p>' . sprintf(esc_html__('Section "%s" is not yet available.', 'evolvewp-core'), esc_html($evolvewp_core_section_name)) . '</p>';
            echo '</div>';
        }
        
        echo '</div>';
    }
    ?>
</div>

<style>
.evolvewp-core-ui-section-controls { margin: 20px 0; }
.evolvewp-core-card { background: #fff; border: 1px solid #ccd0d4; box-shadow: 0 1px 1px rgba(0,0,0,.04); }
.evolvewp-core-card-header { padding: 15px 20px; border-bottom: 1px solid #ddd; display: flex; justify-content: space-between; align-items: center; }
.evolvewp-core-card-header h3 { margin: 0; }
.evolvewp-core-card-body { padding: 20px; }
.section-toggles { display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 10px; }
.section-toggle { display: flex; align-items: center; gap: 8px; }
.ui-library-section { margin-bottom: 30px; }
.evolvewp-core-ui-section { padding: 20px; background: #fff; border: 1px solid #ccd0d4; }
.evolvewp-core-ui-section h3 { margin-top: 0; border-bottom: 1px solid #ddd; padding-bottom: 10px; }
</style>

<script>
jQuery(document).ready(function($) {
    $('#show-all-sections').on('click', function() {
        $('.section-toggle-checkbox').prop('checked', true).trigger('change');
    });
    
    $('#hide-all-sections').on('click', function() {
        $('.section-toggle-checkbox').prop('checked', false).trigger('change');
    });
    
    $('.section-toggle-checkbox').on('change', function() {
        var sectionId = $(this).data('section');
        var $section = $('#section-' + sectionId);
        
        if ($(this).is(':checked')) {
            $section.show();
        } else {
            $section.hide();
        }
    });
});
</script>
