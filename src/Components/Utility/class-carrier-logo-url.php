<?php
/**
 * Packlink PRO Shipping WooCommerce Integration.
 *
 * @package Packlink
 */

namespace Packlink\WooCommerce\Components\Utility;

/**
 * Class Carrier_Logo_Url
 *
 * @package Packlink\WooCommerce\Components\Utility
 */
class Carrier_Logo_Url {
	const RESOURCES_MARKER = '/resources/';
	const PACKLINK_SEGMENT = 'packlink/';
	const FALLBACK_IMAGE   = 'images/box.svg';

	/**
	 * Points a stored carrier logo URL at the image file that exists in this plugin.
	 *
	 * Carrier images live in resources/packlink/images/carriers, the generic image in
	 * resources/images. A URL from before 2.3.0 lacks the packlink/ segment, and every extra run
	 * of the 2.3.0 migration added one more (resources/packlink/packlink/...), which returns 404.
	 * The result is the same no matter how many times it is applied.
	 *
	 * @param string $url Stored logo URL.
	 *
	 * @return string Logo URL whose path resolves to an existing plugin file.
	 */
	public static function repair( $url ) {
		if ( ! is_string( $url ) ) {
			return $url;
		}

		// The last occurrence: a site installed under a /resources/ path has the marker earlier in the URL too.
		$position = strrpos( $url, self::RESOURCES_MARKER );
		if ( false === $position ) {
			return $url;
		}

		$prefix   = substr( $url, 0, $position + strlen( self::RESOURCES_MARKER ) );
		$relative = substr( $url, $position + strlen( self::RESOURCES_MARKER ) );
		while ( 0 === strpos( $relative, self::PACKLINK_SEGMENT ) ) {
			$relative = substr( $relative, strlen( self::PACKLINK_SEGMENT ) );
		}

		$resources_dir = dirname( dirname( __DIR__ ) ) . self::RESOURCES_MARKER;
		foreach ( array( self::PACKLINK_SEGMENT . $relative, $relative ) as $candidate ) {
			if ( is_file( $resources_dir . $candidate ) ) {
				return $prefix . $candidate;
			}
		}

		// The same image Shop_Shipping_Method_Service::getCarrierLogoFilePath() uses for a carrier without a logo.
		return $prefix . self::FALLBACK_IMAGE;
	}
}
