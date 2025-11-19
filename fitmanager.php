<?php
/*
Plugin Name: FitManager
Plugin URI: https://example.com/fitmanager
Description: A complete fitness program management plugin for WordPress.
Version: 1.0.0
Author: Jules
Author URI: https://example.com
License: GPLv2 or later
Text Domain: fitmanager
Domain Path: /languages
*/

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
    die;
}

// Define plugin constants
define( 'FITMANAGER_VERSION', '1.0.0' );
define( 'FITMANAGER_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'FITMANAGER_PLUGIN_URL', plugin_dir_url( __FILE__ ) );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-fitmanager-activator.php
 */
function activate_fitmanager() {
    require_once plugin_dir_path( __FILE__ ) . 'includes/class-fitmanager-activator.php';
    FitManager_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-fitmanager-deactivator.php
 */
function deactivate_fitmanager() {
    require_once plugin_dir_path( __FILE__ ) . 'includes/class-fitmanager-deactivator.php';
    FitManager_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_fitmanager' );
register_deactivation_hook( __FILE__, 'deactivate_fitmanager' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require FITMANAGER_PLUGIN_DIR . 'includes/class-fitmanager.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_fitmanager() {

    $plugin = new FitManager();
    $plugin->run();

}
run_fitmanager();
