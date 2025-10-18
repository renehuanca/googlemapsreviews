<?php
/*
 * Retrieve these settings on front end in either of these ways:
 *   $my_setting = cmb2_get_option( G_TEXTDOMAIN . '-settings', 'some_setting', 'default' );
 *   $my_settings = get_option( G_TEXTDOMAIN . '-settings', 'default too' );
 * CMB2 Snippet: https://github.com/CMB2/CMB2-Snippet-Library/blob/master/options-and-settings-pages/theme-options-cmb.php
 */
?>
<div id="tabs-1" class="wrap">
	<div class="d-flex justify-content-between">
		<?php
		$cmb = new_cmb2_box(
			array(
				'id'         => G_TEXTDOMAIN . '_options',
				'hookup'     => false,
				'show_on'    => array('key' => 'options-page', 'value' => array(G_TEXTDOMAIN)),
				'show_names' => true,
			)
		);
		$cmb->add_field(
			array(
				'name'    => __('API KEY', G_TEXTDOMAIN),
				'desc'    => __('Enter your API Key. It will be used to authenticate requests to the external service.', G_TEXTDOMAIN),
				'id'      => 'api_key',
				'type'    => 'text',
				'default' => '',
				'attributes' => array(
					'type' => 'password', // 👈 Forzamos manualmente el tipo
				),
			)
		);
		$cmb->add_field(
			array(
				'name'    => __('ID', G_TEXTDOMAIN),
				'desc'    => __('Enter your place ID. It will be used to the external service.', G_TEXTDOMAIN),
				'id'      => 'place_id',
				'type'    => 'text',
				'default' => '',
			)
		);
		$cmb->add_field(
			array(
				'name'             => __('Update reviews', G_TEXTDOMAIN),
				'desc'             => __('Select every how many hours the update will be performed', G_TEXTDOMAIN),
				'id'               => 'update_hours_select',
				'type'             => 'select',
				'options'          => array(
					'6' => __('Every 6 hours', G_TEXTDOMAIN),
					'12'   => __('Every 12 hours', G_TEXTDOMAIN),
					'24'     => __('Every day', G_TEXTDOMAIN),
					'48'     => __('Every two days', G_TEXTDOMAIN),
				),
				'default' => '24',
			)
		);


		cmb2_metabox_form(G_TEXTDOMAIN . '_options', G_TEXTDOMAIN . '-settings');
		?>
		<?php require plugin_dir_path(__FILE__) . 'right-column.php'; ?>
	</div>
</div>