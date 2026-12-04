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

	/**
	 * A failure to get a verdict from Google (as opposed to Google rejecting the token) is resolved by the
	 * "When reCAPTCHA Cannot Be Verified" setting. The default is to fail, which is the safe choice.
	 *
	 * @return bool whether the request should be considered valid
	 */
	private static function resolveServiceError($failureReason)
	{
		$errorBehavior = SettingsPublicModule::getInstance()->getOption(SettingsAdminModule::OPTION_API_ERROR_BEHAVIOR);

		if(SettingsAdminModule::API_ERROR_PASS === $errorBehavior){
			self::$lastFailureReason = '';
			return true;
		}

		self::$lastFailureReason = $failureReason;
		return false;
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
		
		$isV3 = SettingsAdminModule::RECAPTCHA_VERSION_V3 === SettingsPublicModule::getInstance()->getOption(SettingsAdminModule::OPTION_RECAPTCHA_VERSION);

		static $requestIsValid = -1;
		if(-1 !== $requestIsValid)
			return $requestIsValid;

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- just checking field presence
		if(empty($_POST['g-recaptcha-response'])){
			self::$lastFailureReason = __('Missing g-recaptcha-response token (reCAPTCHA script not loaded or blocked, or form submitted without a browser).', 'invisible-recaptcha');
			return false;
		}

		$remoteResponse = wp_remote_get( add_query_arg( array(
			'secret'   => SettingsPublicModule::getInstance()->getOption($isV3 ? SettingsAdminModule::OPTION_SECRET_KEY_RECAPTCHAV3 : SettingsAdminModule::OPTION_SECRET_KEY),
			// phpcs:ignore WordPress.Security.NonceVerification.Missing -- validating captcha; non-persistent
			'response' => sanitize_text_field(wp_unslash($_POST['g-recaptcha-response'])),
			'remoteip' => MchHttpRequest::getClientIp()
		), 'https://www.google.com/recaptcha/api/siteverify' ) );

		if(is_wp_error($remoteResponse)){
			return $requestIsValid = self::resolveServiceError(sprintf(
				// translators: %s = error message
				__('Could not reach Google siteverify: %s', 'invisible-recaptcha'),
				$remoteResponse->get_error_message()
			));
		}

		$responseCode = wp_remote_retrieve_response_code($remoteResponse);
		if($responseCode < 200 || $responseCode >= 300){
			return $requestIsValid = self::resolveServiceError(sprintf(
				// translators: %d = HTTP code
				__('Google siteverify returned HTTP %d.', 'invisible-recaptcha'),
				$responseCode
			));
		}

		$response = wp_remote_retrieve_body($remoteResponse);

		if(empty($response) || !( $json = @json_decode( $response ) ) || !isset($json->success)){
			return $requestIsValid = self::resolveServiceError(sprintf(
				// translators: %d = HTTP code
				__('Empty or invalid response from Google siteverify (HTTP %d).', 'invisible-recaptcha'),
				$responseCode
			));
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

		if($isV3){

			if(!isset($json->score) || !is_numeric($json->score) || ($json->action ?? '') !== 'submit'){
				self::$lastFailureReason = __('Google siteverify returned no score. Make sure the keys were generated for reCAPTCHA v3.', 'invisible-recaptcha');
				return $requestIsValid = false;
			}

			$minScore = SettingsPublicModule::getInstance()->getOption(SettingsAdminModule::OPTION_MIN_SCORE);
			$minScore = SettingsAdminModule::sanitizeMinScore(null === $minScore ? SettingsAdminModule::DEFAULT_MIN_SCORE : $minScore);
			!has_filter('google_invre_min_score_filter') ?: $minScore = SettingsAdminModule::sanitizeMinScore(apply_filters('google_invre_min_score_filter', $minScore));

			if((float)$json->score < $minScore){
				self::$lastFailureReason = sprintf(
					// translators: %1$s = score returned by Google, %2$s = configured minimum score
					__('reCAPTCHA v3 score %1$s is below the minimum score of %2$s.', 'invisible-recaptcha'),
					(float)$json->score,
					$minScore
				);
				return $requestIsValid = false;
			}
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
