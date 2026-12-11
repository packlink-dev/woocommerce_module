<?php
/**
 * Packlink PRO registration link (MFA): the register modal opens Packlink PRO with the woocommerce onboarding product.
 *
 * @package Packlink_Pro_Shipping
 */

use Logeecom\Infrastructure\ServiceRegister;
use Packlink\BusinessLogic\Controllers\RegistrationLinkController;
use Packlink\WooCommerce\Components\Services\Config_Service;

/**
 * Class Registration_Link_Test
 *
 * @package Packlink_Pro_Shipping
 */
class Registration_Link_Test extends WP_UnitTestCase {

	/**
	 * The plugin registers on Packlink PRO as woocommerce, without a referer subproduct.
	 */
	public function test_onboarding_product_is_woocommerce_without_subproduct() {
		$config =ServiceRegister::getService( Config_Service::CLASS_NAME );

		$this->assertSame( 'woocommerce', $config->getOnboardingProduct() );
		$this->assertNull( $config->getOnboardingSubproduct() );
	}

	/**
	 * ES, IT, FR and DE open their own tenant; every other country opens pro.packlink.com in en-GB.
	 */
	public function test_registration_links_use_the_woocommerce_product() {
		$urls = array();
		foreach ( ( new RegistrationLinkController() )->getRegistrationLinks() as $country ) {
			$urls[ $country['code'] ] = $country['registrationUrl'];
		}

		$this->assertSame( 'https://pro.packlink.es/authentication/es-ES/woocommerce/register', $urls['ES'] );
		$this->assertSame( 'https://pro.packlink.it/authentication/it-IT/woocommerce/register', $urls['IT'] );
		$this->assertSame( 'https://pro.packlink.fr/authentication/fr-FR/woocommerce/register', $urls['FR'] );
		$this->assertSame( 'https://pro.packlink.de/authentication/de-DE/woocommerce/register', $urls['DE'] );
		$this->assertSame( 'https://pro.packlink.com/authentication/en-GB/woocommerce/register', $urls['NL'] );
	}
}
