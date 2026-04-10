<?php
/**
 * PHPUnit Bootstrap
 *
 * This file is a PHPUnit entry point and runs entirely outside of WordPress.
 * ABSPATH is never defined in this context, so the standard direct-access
 * guard is intentionally omitted — adding it would prevent the test suite
 * from loading.
 *
 * @package EvolveWP Core/Tests
 * @version 1.2.0
 */

// Prefixed with evolvewp_core_ to satisfy WordPress global variable naming standards.
$evolvewp_core_tests_dir = getenv( 'WP_TESTS_DIR' );

if ( ! $evolvewp_core_tests_dir ) {
    $evolvewp_core_tests_dir = rtrim( sys_get_temp_dir(), '/\\' ) . '/wordpress-tests-lib';
}

if ( ! file_exists( $evolvewp_core_tests_dir . '/includes/functions.php' ) ) {
    // Write to STDERR so PHPUnit surfaces the message — error_log() is not
    // appropriate here as this file runs outside WordPress in a CLI context.
    fwrite( STDERR, "Could not find {$evolvewp_core_tests_dir}/includes/functions.php" . PHP_EOL );
    exit( 1 );
}

require_once $evolvewp_core_tests_dir . '/includes/functions.php';

function evolvewp_core_manually_load_plugin() {
    require dirname(dirname(__FILE__)) . '/evolvewp-core.php';
}

tests_add_filter('muplugins_loaded', 'evolvewp_core_manually_load_plugin');

require $evolvewp_core_tests_dir . '/includes/bootstrap.php';
