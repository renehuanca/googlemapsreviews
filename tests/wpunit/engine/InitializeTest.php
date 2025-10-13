<?php

namespace GoogleMapsReviews\Tests\WPUnit;
use Inpsyde\WpContext;

class InitializeTest extends \Codeception\TestCase\WPTestCase {
	/**
	 * @var string
	 */
	protected $root_dir;

	public function setUp(): void {
		parent::setUp();

		// your set up methods here
		$this->root_dir = dirname( dirname( dirname( __FILE__ ) ) );

		wp_set_current_user(0);
		wp_logout();
		wp_safe_redirect(wp_login_url());
	}

	public function tearDown(): void {
		parent::tearDown();
	}

	/**
	 * @test
	 * it should be front
	 */
	public function it_should_be_front() {
		do_action('plugins_loaded');

		$classes   = array();
		$classes[] = 'GoogleMapsReviews\Internals\PostTypes';
		$classes[] = 'GoogleMapsReviews\Internals\Shortcode';
		$classes[] = 'GoogleMapsReviews\Internals\Transient';
		$classes[] = 'GoogleMapsReviews\Integrations\CMB';
		$classes[] = 'GoogleMapsReviews\Integrations\Cron';
		$classes[] = 'GoogleMapsReviews\Integrations\Template';
		$classes[] = 'GoogleMapsReviews\Integrations\Widgets\My_Recent_Posts_Widget';
		$classes[] = 'GoogleMapsReviews\Frontend\Enqueue';
		$classes[] = 'GoogleMapsReviews\Frontend\Extras\Body_Class';

		$all_classes = get_declared_classes();
		foreach( $classes as $class ) {
			$this->assertTrue( in_array( $class, $all_classes ) );
		}
	}

	/**
	 * @test
	 * it should be ajax
	 */
	public function it_should_be_ajax() {
		add_filter( 'wp_doing_ajax', '__return_true' );
		do_action('plugins_loaded');

		$classes   = array();
		$classes[] = 'GoogleMapsReviews\Ajax\Ajax';
		$classes[] = 'GoogleMapsReviews\Ajax\Ajax_Admin';

		$all_classes = get_declared_classes();
		foreach( $classes as $class ) {
			$this->assertTrue( in_array( $class, $all_classes ) );
		}
	}
}
