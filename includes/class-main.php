<?php

namespace APIHealthChecker;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Main Class
 */
class Main {

	/**
	 * Initialize the plugin.
	 */
	public function init() {
		// Initialize Monitor first to setup cron.
		$monitor = new Monitor();
		$monitor->init();

		// Initialize Settings.
		$settings = new Settings();
		$settings->init();

		// Initialize Dashboard Widget.
		if ( is_admin() ) {
			$dashboard = new Dashboard_Widget();
			$dashboard->init();
		}
	}
}
