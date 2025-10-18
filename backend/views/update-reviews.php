<div id="tabs-2" class="wrap">
	<div class="d-flex justify-content-between">
		<div class="card-update">
			<div class="card-update__syncs" id="updateNowTotal">236</div>
			<p class="card-update__description">Syncs available</p>

			<h2 class="card-update__title">Sync Google Reviews</h2>

			<p class="card-update__description">
				Fetch the latest reviews from Google. Each sync uses one credit.
			</p>

			<button
				id="updateReviewsButton"
				class="card-update__button"
				data-api-url="<?php echo esc_url(rest_url('wp/v2/account')); ?>"
				data-api-url-update-reviews="<?php echo esc_url(rest_url('wp/v2/update-reviews')); ?>">
				Run Sync
			</button>

			<div class="card-update__error"></div>
		</div>
		<?php require plugin_dir_path(__FILE__) . 'right-column.php'; ?>
	</div>
</div>