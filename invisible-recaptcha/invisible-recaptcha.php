<?php
/**
 *
 * @package   Invisible reCaptcha
 * @author    BerryPress (previously: Mihai Chelaru)
 *
 * @wordpress-plugin
 * Plugin Name: Invisible reCaptcha v3 & v2 – for WordPress, WooCommerce & Contact Forms
 * Description: Protect WordPress, WooCommerce and contact forms with reCAPTCHA v2 Invisible or reCAPTCHA v3 by Google.
 * Version: 1.4.0
 * Requires PHP: 7.1
 * Author: BerryPress (previously: Mihai Chelaru)
 * Author URI: https://berrypress.com/?utm_source=invisible-recaptcha&utm_medium=link&utm_campaign=wp-plugin-author-uri
 * License: GPLv3+
 * Text Domain: invisible-recaptcha
 * GitHub Plugin URI: BerryPress/invisible-recaptcha
 */

defined('ABSPATH') || exit;

final class InvisibleReCaptcha
{
	CONST PLUGIN_VERSION    = '1.4.0';
	CONST PLUGIN_ABBR       = 'ic';
	CONST PLUGIN_SLUG       = 'invisible-recaptcha';
	CONST PLUGIN_NAME       = 'Invisible reCaptcha';

	CONST PLUGIN_MAIN_FILE  = __FILE__;

	private function __construct()
	{}

	public static function init()
	{
		\InvisibleReCaptcha\MchLib\Plugin\MchBasePlugin::setPluginInfo(array(
				'PLUGIN_MAIN_FILE'   => self::PLUGIN_MAIN_FILE,
				'PLUGIN_VERSION'     => self::PLUGIN_VERSION,
				'PLUGIN_SLUG'        => self::PLUGIN_SLUG,
				'PLUGIN_ABBR'        => self::PLUGIN_ABBR,
				'PLUGIN_NAME'        => self::PLUGIN_NAME,
		));

		InvisibleReCaptcha\RequestHandler::handleRequest();

	}

}

include __DIR__ . '/includes/MchLibAutoloader.php';
include __DIR__ . '/engine/RequestHandler.php';

InvisibleReCaptcha::init();
