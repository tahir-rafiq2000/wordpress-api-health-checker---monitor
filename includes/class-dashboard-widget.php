<?php

namespace APIHealthChecker;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Dashboard Widget Class
 */
class Dashboard_Widget {

	public function init() {
		add_action( 'wp_dashboard_setup', [ $this, 'add_dashboard_widget' ] );
		add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_styles' ] );
	}

	public function enqueue_styles( $hook ) {
		if ( 'index.php' !== $hook ) {
			return;
		}
		wp_enqueue_style( 'ahc-admin-style', AHC_URL . 'assets/css/admin-style.css', [], AHC_VERSION );
	}

	public function add_dashboard_widget() {
		wp_add_dashboard_widget(
			'ahc_api_status_widget',
			'API Health Status',
			[ $this, 'render_widget' ]
		);
	}

	public function render_widget() {
		include AHC_PATH . 'templates/dashboard-widget.php';
	}
}
