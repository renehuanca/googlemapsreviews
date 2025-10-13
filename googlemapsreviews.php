<?php

/**
 * @package   GoogleMapsReviews
 * @author    René Huanca <info@bo.openfs.us>
 * @copyright 2025 Openfs
 * @license   GPL 2.0+
 * @link      https://digitalmarketingnewjersey.us/
 *
 * Plugin Name:     Google Maps Reviews
 * Plugin URI:      https://github.com/renehuanca/googlemapsreviews
 * Description:     A WordPress plugin that allows you to integrate and display Google Maps reviews directly on your website, making it easier to showcase customer feedback.
 * Version:         1.0.0
 * Author:          Openfs - LLM
 * Author URI:      https://digitalmarketingnewjersey.us/
 * Text Domain:     googlemapsreviews
 * License:         GPL 2.0+
 * License URI:     http://www.gnu.org/licenses/gpl-3.0.txt
 * Domain Path:     /languages
 * Requires PHP:    7.4
 * WordPress-Plugin-Boilerplate-Powered: v3.3.0
 */

// If this file is called directly, abort.
if (!defined('ABSPATH')) {
	die('We\'re sorry, but you can not directly access this file.');
}

define('G_VERSION', '1.0.0');
define('G_TEXTDOMAIN', 'googlemapsreviews');
define('G_NAME', 'Google Reviews');
define('G_PLUGIN_ROOT', plugin_dir_path(__FILE__));
define('G_PLUGIN_ABSOLUTE', __FILE__);
define('G_MIN_PHP_VERSION', '7.4');
define('G_WP_VERSION', '5.3');

add_action(
	'init',
	static function () {
		load_plugin_textdomain(G_TEXTDOMAIN, false, dirname(plugin_basename(__FILE__)) . '/languages');
	}
);


$googlemapsreviews_libraries = require G_PLUGIN_ROOT . 'vendor/autoload.php'; //phpcs:ignore

require_once G_PLUGIN_ROOT . 'functions/functions.php';

// Add your new plugin on the wiki: https://github.com/WPBP/WordPress-Plugin-Boilerplate-Powered/wiki/Plugin-made-with-this-Boilerplate




if (! wp_installing()) {
	register_activation_hook(G_TEXTDOMAIN . '/' . G_TEXTDOMAIN . '.php', array(new \GoogleMapsReviews\Backend\ActDeact, 'activate'));
	register_deactivation_hook(G_TEXTDOMAIN . '/' . G_TEXTDOMAIN . '.php', array(new \GoogleMapsReviews\Backend\ActDeact, 'deactivate'));
	add_action(
		'plugins_loaded',
		static function () use ($googlemapsreviews_libraries) {
			new \GoogleMapsReviews\Engine\Initialize($googlemapsreviews_libraries);
		}
	);
}
