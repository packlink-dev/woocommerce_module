<?php
/**
 * Packlink PRO Shipping WooCommerce Integration.
 *
 * @package Packlink
 */

namespace Packlink\WooCommerce\Controllers;

use Packlink\BusinessLogic\Controllers\RegistrationLinkController;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

/**
 * Class Packlink_Regions_Controller
 *
 * @package Packlink\WooCommerce\Controllers
 */
class Packlink_Regions_Controller extends Packlink_Base_Controller {
	/**
	 * Registration link controller.
	 *
	 * @var RegistrationLinkController
	 */
	private $controller;

	/**
	 * Packlink_Regions_Controller constructor.
	 */
	public function __construct() {
		$this->controller = new RegistrationLinkController();
	}

	/**
	 * Retrieves available registration regions, each with its Packlink PRO registration URL.
	 */
	public function get_registration_links() {
		$this->return_json( $this->controller->getRegistrationLinks() );
	}
}
