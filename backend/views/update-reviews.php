		<div id="tabs-2" class="wrap">
			<div class="card-update">
				<div class="card-update__syncs" id="updateNowTotal">236</div>
				<p class="card-update__description">Syncs remaining this month</p>
				<h2 class="card-update__title">Update Google Reviews</h2>
				<p class="card-update__description">
					This button retrieves the most recent reviews for your business from Google. Each update uses one of your available syncs.
				</p>

				<button
					id="updateReviewsButton"
					class="card-update__button"
					data-api-url="<?php echo esc_url(rest_url('wp/v2/account')); ?>"
					data-api-url-update-reviews="<?php echo esc_url(rest_url('wp/v2/update-reviews')); ?>">
					Update Now
				</button>


				<div class="card-update__error"></div>
			</div>
		</div>