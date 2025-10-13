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

namespace GoogleMapsReviews\Ajax;

use GoogleMapsReviews\Engine\Base;

/**
 * AJAX in the public
 */
class Ajax extends Base {

	/**
	 * Initialize the class.
	 *
	 * @return void|bool
	 */
	public function initialize() {
		if ( !\apply_filters( 'googlemapsreviews_g_ajax_initialize', true ) ) {
			return;
		}

		// For not logged user
		\add_action( 'wp_ajax_nopriv_your_method', array( $this, 'your_method' ) );
	}

	/**
	 * The method to run on ajax
	 *
	 * @since 1.0.0
	 * @return void
	 */
	public function your_method() {
		$return = array(
			'message' => 'Saved',
			'ID'      => 1,
		);

		\wp_send_json_success( $return );
		// wp_send_json_error( $return );
	}

}
