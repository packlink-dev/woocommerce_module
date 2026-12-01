<?php
/**
 * Packlink PRO Shipping WooCommerce Integration.
 *
 * @package Packlink
 */

use Packlink\WooCommerce\Components\Utility\Carrier_Logo_Url;
use Packlink\WooCommerce\Components\Utility\Database;

// This section will be triggered when upgrading to 4.4.9 or later version of plugin.

// Repair carrier logo URLs damaged by repeated runs of upgrade-2.3.0.php (CS-8706). That script
// rewrote /resources/ to /resources/packlink/ on every run, and it runs again whenever the
// PACKLINK_VERSION option is missing, so stored URLs ended up as /resources/packlink/packlink/...
// and every carrier logo returned 404 in the admin and at checkout. The weekly
// UpdateShippingServicesBusinessTask rewrites the URL only when it reaches the Packlink API, so the
// repair cannot rely on it.
//
// Idempotent: a URL that already resolves to an existing file is left unchanged. Only the logoUrl
// field is written, so pricing policies and every other setting stay as they are.

global $wpdb;

$packlink_table = $wpdb->prefix . Database::BASE_TABLE;

// phpcs:ignore WordPress.DB.DirectDatabaseQuery
$packlink_rows = $wpdb->get_results( "SELECT id, data FROM {$packlink_table} WHERE type = 'ShippingService'", ARRAY_A );

foreach ( (array) $packlink_rows as $packlink_row ) {
	$packlink_data = json_decode( $packlink_row['data'], true );
	if ( ! is_array( $packlink_data ) || empty( $packlink_data['logoUrl'] ) ) {
		continue;
	}

	$packlink_repaired = Carrier_Logo_Url::repair( $packlink_data['logoUrl'] );
	if ( $packlink_repaired === $packlink_data['logoUrl'] ) {
		continue;
	}

	$packlink_data['logoUrl'] = $packlink_repaired;
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery
	$wpdb->update( $packlink_table, array( 'data' => wp_json_encode( $packlink_data ) ), array( 'id' => $packlink_row['id'] ) );
}
