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

namespace GoogleMapsReviews\Internals;

use GoogleMapsReviews\Engine\Base;
use \stdClass; // phpcs:ignore

/**
 * Transient used by the plugin
 */
class Transient extends Base
{

	/**
	 * Initialize the class.
	 *
	 * @return void|bool
	 */
	public function initialize()
	{
		parent::initialize();
	}

	/**
	 * This method contain an example of caching a transient with an external request.
	 *
	 * @since 1.0.0
	 * @return mixed
	 */
	public function transient_caching_example()
	{ // phpcs:ignore
		$key = 'placeholder_json_transient';

		// Use wp-cache-remember package to retrive or save in transient
		return \remember_transient(
			$key,
			static function () {
				// If there's no cached version we ask
				$response = \wp_remote_get('https://jsonplaceholder.typicode.com/todos/');

				if (\is_wp_error($response)) {
					// In case API is down we return an empty object
					return new \stdClass; // phpcs:ignore
				}

				// If everything's okay, parse the body and json_decode it
				return \json_decode(\wp_remote_retrieve_body($response));
			},
			DAY_IN_SECONDS
		);
	}

	/**
	 * Print the transient content
	 *
	 * @since 1.0.0
	 * @return string
	 */
	public function print_transient_output()
	{
		$transient = $this->transient_caching_example();

		if (!\is_iterable($transient)) {
			return '';
		}

		echo '<div class="siteapi-bridge-container">';

		foreach ($transient as $value) { // phpcs:ignore
			echo '<div class="siteapi-bridge-single">';
			// $transient is an object so use -> to call children
			echo '</div>';
		}

		echo '</div>';

		return '';
	}


	/**
	 * This method caching reviews
	 *
	 * @since 1.0.0
	 * @return mixed
	 */
	public function transient_caching_reviews($api_key, $place_id)
	{ // phpcs:ignore
		$update_hours = cmb2_get_option(G_TEXTDOMAIN . '-settings', 'update_hours_select', '24');
		$expiration = intval($update_hours) * HOUR_IN_SECONDS;
		$key = 'reviews_json_transient';

		// Use wp-cache-remember package to retrive or save in transient
		return \remember_transient(
			$key,
			static function () use ($api_key, $place_id) {
				// If there's no cached version we ask
				$response = \wp_remote_get("https://serpapi.com/search.json?place_id={$place_id}&engine=google_maps_reviews&hl=en&sort_by=newestFirst&api_key={$api_key}");

				if (\is_wp_error($response)) {
					// In case API is down we return an empty object
					return new \stdClass; // phpcs:ignore
				}

				// If everything's okay, parse the body and json_decode it
				return \json_decode(\wp_remote_retrieve_body($response));
			},
			$expiration
		);
	}

	/**
	 * This method update reviews
	 *
	 * @since 1.0.0
	 * @return mixed
	 */
	public function transient_caching_update_reviews($api_key, $place_id)
	{ // phpcs:ignore
		$update_hours = cmb2_get_option(G_TEXTDOMAIN . '-settings', 'update_hours_select', '24');
		$expiration = intval($update_hours) * HOUR_IN_SECONDS;
		$key = 'reviews_json_transient';

		\delete_transient($key);

		// Borra object cache si existe
		wp_cache_delete($key, 'transient');

		// Use wp-cache-remember package to retrive or save in transient
		return \remember_transient(
			$key,
			static function () use ($api_key, $place_id) {
				// If there's no cached version we ask
				$response = \wp_remote_get("https://serpapi.com/search.json?place_id={$place_id}&engine=google_maps_reviews&hl=en&sort_by=newestFirst&api_key={$api_key}");

				if (\is_wp_error($response)) {
					// In case API is down we return an empty object
					return new \stdClass; // phpcs:ignore
				}

				// If everything's okay, parse the body and json_decode it
				return \json_decode(\wp_remote_retrieve_body($response));
			},
			$expiration
		);
	}
}
