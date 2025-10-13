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

namespace GoogleMapsReviews\Integrations;

use GoogleMapsReviews\Engine\Base;

/**
 * Load custom template files
 */
class Template extends Base {

	/**
	 * Initialize the class.
	 *
	 * @return void|bool
	 */
	public function initialize() {
		parent::initialize();

		// Override the template hierarchy for load /templates/content-demo.php
		\add_filter( 'template_include', array( self::class, 'load_content_demo' ) );
	}

	/**
	 * Example for override the template system on the frontend
	 *
	 * @param string $original_template The original templace HTML.
	 * @since 1.0.0
	 * @return string
	 */
	public static function load_content_demo( string $original_template ) {
		if ( \is_singular( 'demo' ) && \in_the_loop() ) {
			return \wpbp_get_template_part( G_TEXTDOMAIN, 'content', 'demo', false, array() ); // The last parameter is for arguments to pass to the template but is not mandatory
		}

		return $original_template;
	}

}
