<?php

namespace APIHealthChecker;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Monitor Class
 * Handles API checking logic and WP-Cron.
 */
class Monitor {

	private $cron_hook = 'ahc_check_api_health_event';

	public function init() {
		add_action( 'init', [ $this, 'schedule_cron' ] );
		add_action( $this->cron_hook, [ $this, 'check_all_apis' ] );
	}

	/**
	 * Schedule the cron job.
	 */
	public function schedule_cron() {
		if ( ! wp_next_scheduled( $this->cron_hook ) ) {
			wp_schedule_event( time(), 'hourly', $this->cron_hook );
		}
	}

	/**
	 * Check health for all registered APIs.
	 */
	public function check_all_apis() {
		$endpoints = get_option( 'ahc_endpoints', [] );
		if ( empty( $endpoints ) ) {
			return;
		}

		foreach ( $endpoints as $index => $endpoint ) {
			$this->check_api( $endpoint, $index );
		}
	}

	/**
	 * Check a single API.
	 */
	public function check_api( $endpoint, $index ) {
		$url = isset( $endpoint['url'] ) ? $endpoint['url'] : '';
		if ( ! $url ) {
			return;
		}

		$response = wp_remote_get( $url, [ 'timeout' => 15 ] );
		$code     = wp_remote_retrieve_response_code( $response );
		
		if ( is_wp_error( $response ) ) {
			$code = 0; // Connection failed.
		}

		// Store response in log (max 10).
		$logs = get_option( "ahc_logs_{$index}", [] );
		array_unshift( $logs, [
			'code' => $code,
			'time' => current_time( 'mysql' ),
		] );
		$logs = array_slice( $logs, 0, 10 );
		update_option( "ahc_logs_{$index}", $logs );

		// Update transient for current status (caching results for dashboard).
		set_transient( "ahc_status_{$index}", $code, HOUR_IN_SECONDS );

		// Check for 500 error and notify.
		if ( $code >= 500 || $code === 0 ) {
			$this->send_alert_email( $endpoint, $code );
		}
	}

	/**
	 * Send alert email.
	 */
	private function send_alert_email( $endpoint, $code ) {
		$to      = get_option( 'admin_email' );
		$subject = sprintf( '[Alert] API Down: %s', $endpoint['name'] );
		$message = sprintf(
			"The following API endpoint is returning an error:\n\nName: %s\nURL: %s\nResponse Code: %s\nTime: %s\n\nPlease check the dashboard for details.",
			$endpoint['name'],
			$endpoint['url'],
			$code ? $code : 'Connection Failed',
			current_time( 'mysql' )
		);

		// Avoid spamming - use a transient to rate limit alerts.
		$alert_key = 'ahc_alert_sent_' . md5( $endpoint['url'] );
		if ( ! get_transient( $alert_key ) ) {
			wp_mail( $to, $subject, $message );
			set_transient( $alert_key, true, 4 * HOUR_IN_SECONDS );
		}
	}
}
