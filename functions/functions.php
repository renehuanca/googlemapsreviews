<?php
/**
 * GoogleMapsReviews
 *
 * @package   GoogleMapsReviews
 * @author    René Huanca <info@bo.openfs.us>
 * @copyright 2025 Openfs
 * @license   GPL 2.0+
 * @link      https://digitalmarketingnewjersey.us/
 */

/**
 * Get the settings of the plugin in a filterable way
 *
 * @since 1.0.0
 * @return array
 */
function g_get_settings() {
	return apply_filters( 'g_get_settings', get_option( G_TEXTDOMAIN . '-settings' ) );
}
