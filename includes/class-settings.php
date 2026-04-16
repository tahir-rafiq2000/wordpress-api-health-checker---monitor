<?php

namespace APIHealthChecker;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Settings Class
 */
class Settings {

	public function init() {
		add_action( 'admin_menu', [ $this, 'add_menu_page' ] );
		add_action( 'admin_init', [ $this, 'register_settings' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_admin_scripts' ] );
	}

	public function enqueue_admin_scripts( $hook ) {
		if ( 'settings_page_api-health-checker' !== $hook ) {
			return;
		}
		wp_enqueue_script( 'ahc-admin-settings', AHC_URL . 'assets/js/admin-settings.js', [], AHC_VERSION, true );
	}

	public function add_menu_page() {
		add_options_page(
			'API Health Checker',
			'API Health',
			'manage_options',
			'api-health-checker',
			[ $this, 'render_settings_page' ]
		);
	}

	public function register_settings() {
		register_setting( 'ahc_settings', 'ahc_endpoints', [
			'sanitize_callback' => [ $this, 'sanitize_endpoints' ],
		] );
	}

	public function sanitize_endpoints( $input ) {
		$sanitized = [];
		if ( is_array( $input ) ) {
			// Remove the 'new' placeholder if it's empty.
			if ( isset( $input['new'] ) ) {
				unset( $input['new'] );
			}

			foreach ( $input as $endpoint ) {
				if ( ! empty( $endpoint['url'] ) ) {
					$sanitized[] = [
						'name' => sanitize_text_field( $endpoint['name'] ),
						'url'  => esc_url_raw( $endpoint['url'] ),
					];
				}
			}
		}
		return array_values( $sanitized );
	}

	public function render_settings_page() {
		$endpoints = get_option( 'ahc_endpoints', [] );
		?>
		<div class="wrap">
			<h1>API Health Checker Settings</h1>
			<p>Monitor the status of your external API endpoints directly on the dashboard.</p>
			
			<form method="post" action="options.php">
				<?php settings_fields( 'ahc_settings' ); ?>
				
				<table class="form-table" id="ahc-endpoints-table">
					<thead>
						<tr>
							<th>API Name</th>
							<th>Endpoint URL</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						<?php if ( ! empty( $endpoints ) ) : ?>
							<?php foreach ( $endpoints as $index => $endpoint ) : ?>
								<tr>
									<td><input type="text" name="ahc_endpoints[<?php echo $index; ?>][name]" value="<?php echo esc_attr( $endpoint['name'] ); ?>" class="regular-text" placeholder="e.g. CRM API" /></td>
									<td><input type="url" name="ahc_endpoints[<?php echo $index; ?>][url]" value="<?php echo esc_attr( $endpoint['url'] ); ?>" class="large-text" placeholder="https://..." /></td>
									<td><button type="button" class="button ahc-remove-row">Remove</button></td>
								</tr>
							<?php endforeach; ?>
						<?php endif; ?>
						
						<tr class="ahc-placeholder-row">
							<td><input type="text" name="ahc_endpoints[new][name]" class="regular-text" placeholder="New API Name" /></td>
							<td><input type="url" name="ahc_endpoints[new][url]" class="large-text" placeholder="New API URL" /></td>
							<td><button type="button" class="button ahc-add-row button-primary">Add API</button></td>
						</tr>
					</tbody>
				</table>
				
				<?php submit_button( 'Save All API Endpoints' ); ?>
			</form>
		</div>
		<style>
			#ahc-endpoints-table th { text-align: left; background: #f0f0f1; padding: 10px; }
			.ahc-placeholder-row { background: #f6f7f7; border-top: 2px solid #ccd0d4; }
			.ahc-placeholder-row td { padding: 15px 10px; }
		</style>
		<?php
	}
}
