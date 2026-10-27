<?php

namespace InvisibleReCaptcha;

defined('ABSPATH') || exit;

use InvisibleReCaptcha\Controllers\ModulesController;
use InvisibleReCaptcha\MchLib\Utils\MchHttpRequest;
use InvisibleReCaptcha\MchLib\Utils\MchWpUtils;
use InvisibleReCaptcha\Modules\Settings\SettingsAdminModule;
use InvisibleReCaptcha\Modules\Settings\SettingsPublicModule;

class RequestHandler
{
	private static $lastFailureReason = '';

	public static function getLastFailureReason()
	{
		return self::$lastFailureReason;
	}

	public static function handleRequest()
	{
		

		MchWpUtils::addActionHook('init', function(){
			
			ModulesController::initializeAvailableModules();
			
			switch(true)
			{
				case MchWpUtils::isUserInDashboard() : AdminEngine::getInstance();   break;
				default                              : PublicEngine::getInstance();  break;
			}
			
		}, 0);

	}


	public static function isInvisibleReCaptchaTokenValid()
	{
		if (defined('INVISIBLE_RECAPTCHA_OVERRIDE') && is_bool(INVISIBLE_RECAPTCHA_OVERRIDE)) {
			if(!INVISIBLE_RECAPTCHA_OVERRIDE)
				self::$lastFailureReason = __('Validation forced to fail by the INVISIBLE_RECAPTCHA_OVERRIDE constant.', 'invisible-recaptcha');
			return INVISIBLE_RECAPTCHA_OVERRIDE;
		}

		static $requestIsValid = -1;
		if(-1 !== $requestIsValid)
			return $requestIsValid;

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- just checking field presence
		if(empty($_POST['g-recaptcha-response'])){
			self::$lastFailureReason = __('Missing g-recaptcha-response token (reCAPTCHA script not loaded or blocked, or form submitted without a browser).', 'invisible-recaptcha');
			return false;
		}

		$remoteResponse = wp_remote_get( add_query_arg( array(
			'secret'   => SettingsPublicModule::getInstance()->getOption(SettingsAdminModule::OPTION_SECRET_KEY),
			// phpcs:ignore WordPress.Security.NonceVerification.Missing -- validating captcha; non-persistent
			'response' => sanitize_text_field(wp_unslash($_POST['g-recaptcha-response'])),
			'remoteip' => MchHttpRequest::getClientIp()
		), 'https://www.google.com/recaptcha/api/siteverify' ) );

		if(is_wp_error($remoteResponse)){
			self::$lastFailureReason = sprintf(
				// translators: %s = error message
				__('Could not reach Google siteverify: %s', 'invisible-recaptcha'),
				$remoteResponse->get_error_message()
			);
			return $requestIsValid = false;
		}

		$responseCode = wp_remote_retrieve_response_code($remoteResponse);
		if($responseCode < 200 || $responseCode >= 300){
			self::$lastFailureReason = sprintf(
				// translators: %d = HTTP code
				__('Google siteverify returned HTTP %d.', 'invisible-recaptcha'),
				$responseCode
			);
			return $requestIsValid = false;
		}

		$response = wp_remote_retrieve_body($remoteResponse);

		if(empty($response) || !( $json = @json_decode( $response ) ) || !isset($json->success)){
			self::$lastFailureReason = sprintf(
				// translators: %d = HTTP code
				__('Empty or invalid response from Google siteverify (HTTP %d).', 'invisible-recaptcha'),
				$responseCode
			);
			return $requestIsValid = false;
		}

		if(empty($json->success)){
			$errorCodes = !empty($json->{'error-codes'}) ? implode(', ', array_map('sanitize_text_field', (array)$json->{'error-codes'})) : 'none';
			self::$lastFailureReason = sprintf(
				// translators: %s = error-codes response field
				__('Google rejected the token. error-codes: %s', 'invisible-recaptcha'),
				$errorCodes
			);
			return $requestIsValid = false;
		}

		return $requestIsValid = true;
	}

}



spl_autoload_register(function($className){

	static $arrClassMap = array(

		'InvisibleReCaptcha\PublicEngine' => 'PublicEngine.php',
		'InvisibleReCaptcha\AdminEngine'  => 'AdminEngine.php',

		'InvisibleReCaptcha\Admin\Pages\BaseAdminPage'            => 'Admin/Pages/BaseAdminPage.php',
		'InvisibleReCaptcha\Admin\Pages\SettingsAdminPage'        => 'Admin/Pages/SettingsAdminPage.php',
		'InvisibleReCaptcha\Admin\Pages\BerryPressAdminPage'      => 'Admin/Pages/BerryPressAdminPage.php',
		'InvisibleReCaptcha\Admin\Pages\LoginBerryPromoAdminPage' => 'Admin/Pages/LoginBerryPromoAdminPage.php',

		'InvisibleReCaptcha\Controllers\ModulesController'  => 'Controllers/ModulesController.php',
	);

	if (!isset($arrClassMap[$className]))
		return null;

	$filePath = __DIR__ . DIRECTORY_SEPARATOR . $arrClassMap[$className];
	unset($arrClassMap[$className]);

	return file_exists($filePath) ? include $filePath : null;



});
