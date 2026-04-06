<?php

/**
 * The plugin bootstrap file
 *
 * This file is read by WordPress to generate the plugin information in the plugin
 * admin area. This file also includes all of the dependencies used by the plugin,
 * registers the activation and deactivation functions, and defines a function
 * that starts the plugin.
 *
 * @link              https://kimfranch.me/web
 * @since             1.0.0
 * @package           Emg_Events
 *
 * @wordpress-plugin
 * Plugin Name:       EMG Events
 * Plugin URI:        https://euclidmediagroup.com
 * Description:       Custom module for EMG event sites.
 * Version:           1.0.0
 * Author:            K.Franch
 * Author URI:        https://kimfranch.me/web
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       emg-events
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

// Used for referring to the plugin file or basename
if ( ! defined( 'EMG_EVENTS_FILE' ) ) {
	define( 'EMG_EVENTS_FILE', plugin_basename( __FILE__ ) );
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
define( 'EMG_EVENTS_VERSION', '1.0.0' );


/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-emg-events-activator.php
 */
function activate_emg_events() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-emg-events-activator.php';
	Emg_Events_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-emg-events-deactivator.php
 */
function deactivate_emg_events() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-emg-events-deactivator.php';
	Emg_Events_Deactivator::deactivate();
}

register_activation_hook( __FILE__, 'activate_emg_events' );
register_deactivation_hook( __FILE__, 'deactivate_emg_events' );

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-emg-events.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_emg_events() {

	$plugin = new Emg_Events();
	$plugin->run();

}
run_emg_events();
