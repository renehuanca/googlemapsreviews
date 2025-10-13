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

namespace GoogleMapsReviews\Backend;

use I18n_Notice_WordPressOrg;
use GoogleMapsReviews\Engine\Base;

/**
 * Everything that involves notification on the WordPress dashboard
 */
class Notices extends Base
{

	/**
	 * Initialize the class
	 *
	 * @return void|bool
	 */
	public function initialize()
	{
		if (!parent::initialize()) {
			return;
		}

		// \wpdesk_wp_notice(\__('Updated Messages', G_TEXTDOMAIN), 'updated');

		/*
		 * Alert after few days to suggest to contribute to the localization if it is incomplete
		 * on translate.wordpress.org, the filter enables to remove globally.
		 */
		if (\apply_filters('googlemapsreviews_alert_localization', true)) {
			new I18n_Notice_WordPressOrg(
				array(
					'textdomain'  => G_TEXTDOMAIN,
					'googlemapsreviews' => G_NAME,
					'hook'        => 'admin_notices',
				),
				true
			);
		}
	}
}
