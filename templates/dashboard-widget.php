<?php
/**
 * Template for the Dashboard Widget
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$endpoints = get_option( 'ahc_endpoints', [] );

if ( empty( $endpoints ) ) {
	echo '<p>No APIs configured. <a href="' . admin_url( 'options-general.php?page=api-health-checker' ) . '">Configure now</a>.</p>';
	return;
}
?>

<div class="ahc-widget-container">
	<?php foreach ( $endpoints as $index => $endpoint ) : 
		$status_code = get_transient( "ahc_status_{$index}" );
		$logs        = get_option( "ahc_logs_{$index}", [] );
		$is_up       = ( $status_code >= 200 && $status_code < 300 );
		$status_text = $is_up ? 'UP' : ( $status_code ? 'DOWN (' . $status_code . ')' : 'DOWN' );
		$status_class = $is_up ? 'ahc-status-up' : 'ahc-status-down';
	?>
		<div class="ahc-api-item">
			<div class="ahc-api-header">
				<strong><?php echo esc_html( $endpoint['name'] ); ?></strong>
				<span class="ahc-status-badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span>
			</div>
			<div class="ahc-api-logs">
				<small>Last 5 Response Codes:</small>
				<div class="ahc-log-stripe">
					<?php 
					$recent_logs = array_slice( $logs, 0, 5 );
					if ( ! empty( $recent_logs ) ) {
						foreach ( $recent_logs as $log ) {
							$log_class = ( $log['code'] >= 200 && $log['code'] < 300 ) ? 'log-up' : 'log-down';
							echo '<span class="' . $log_class . '" title="' . esc_attr( $log['time'] ) . '">' . ( $log['code'] ?: 'Err' ) . '</span>';
						}
					} else {
						echo '<span>No data available yet.</span>';
					}
					?>
				</div>
			</div>
		</div>
	<?php endforeach; ?>
</div>
<p><small>Next check scheduled hourly via WP-Cron.</small></p>
