<?php
/**
 * Packlink PRO registration link (MFA): the register modal opens Packlink PRO with the woocommerce onboarding product.
 *
 * @package Packlink_Pro_Shipping
 */

use Logeecom\Infrastructure\Configuration\Configuration;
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
	 * @inheritDoc
	 */
	public function tearDown() {
		Configuration::setUICountryCode( null );

		parent::tearDown();
	}

	/**
	 * The plugin registers on Packlink PRO as woocommerce, without a referer subproduct.
	 */
	public function test_onboarding_product_is_woocommerce_without_subproduct() {
		$config = ServiceRegister::getService( Config_Service::CLASS_NAME );

		$this->assertSame( 'woocommerce', $config->getOnboardingProduct() );
		$this->assertNull( $config->getOnboardingSubproduct() );
	}

	/**
	 * The domain follows the selected country and the page locale follows the admin language.
	 */
	public function test_locale_follows_the_admin_language() {
		Configuration::setUICountryCode( 'de' );
		$urls = $this->get_registration_urls();

		$this->assertSame( 'https://pro.packlink.es/authentication/de-DE/woocommerce/register', $urls['ES'] );
		$this->assertSame( 'https://pro.packlink.com/authentication/de-DE/woocommerce/register', $urls['NL'] );
	}

	/**
	 * An admin language Packlink PRO does not offer keeps the locale of the country's domain.
	 */
	public function test_unsupported_admin_language_uses_the_domain_locale() {
		Configuration::setUICountryCode( 'sr' );
		$urls = $this->get_registration_urls();

		$this->assertSame( 'https://pro.packlink.es/authentication/es-ES/woocommerce/register', $urls['ES'] );
		$this->assertSame( 'https://pro.packlink.it/authentication/it-IT/woocommerce/register', $urls['IT'] );
		$this->assertSame( 'https://pro.packlink.fr/authentication/fr-FR/woocommerce/register', $urls['FR'] );
		$this->assertSame( 'https://pro.packlink.de/authentication/de-DE/woocommerce/register', $urls['DE'] );
		$this->assertSame( 'https://pro.packlink.com/authentication/en-GB/woocommerce/register', $urls['NL'] );
	}

	/**
	 * Returns the registration URL of every country in the register modal, keyed by country code.
	 *
	 * @return array
	 */
	private function get_registration_urls() {
		$urls = array();
		foreach ( ( new RegistrationLinkController() )->getRegistrationLinks() as $country ) {
			$urls[ $country['code'] ] = $country['registrationUrl'];
		}

		return $urls;
	}
}
