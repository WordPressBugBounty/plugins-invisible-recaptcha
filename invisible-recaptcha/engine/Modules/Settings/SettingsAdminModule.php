<?php


namespace InvisibleReCaptcha\Modules\Settings;


use InvisibleReCaptcha\MchLib\Utils\MchHtmlUtils;
use InvisibleReCaptcha\MchLib\Utils\MchWpUtils;
use InvisibleReCaptcha\Modules\BaseAdminModule;

class SettingsAdminModule extends BaseAdminModule
{
	CONST OPTION_SITE_KEY   = 'SiteKey';
	CONST OPTION_SITE_KEY_RECAPTCHAV3 = 'SiteKey_ReCaptchaV3';
	CONST OPTION_SECRET_KEY = 'SecretKey';
	CONST OPTION_SECRET_KEY_RECAPTCHAV3 = 'SecretKey_ReCaptchaV3';
	CONST OPTION_LANGUAGE   = 'Language';

	CONST OPTION_BADGE_POSITION   = 'BadgePosition';

	CONST OPTION_RECAPTCHA_VERSION = 'ReCaptchaVersion';
	CONST OPTION_MIN_SCORE         = 'MinScore';

	CONST OPTION_API_ERROR_BEHAVIOR = 'ApiErrorBehavior';

	CONST OPTION_PROTECTION_DISABLED = 'ProtectionDisabled';

	CONST API_ERROR_FAIL = 'fail';
	CONST API_ERROR_PASS = 'pass';

	CONST RECAPTCHA_VERSION_V2 = 'v2';
	CONST RECAPTCHA_VERSION_V3 = 'v3';

	CONST DEFAULT_MIN_SCORE = 0.5;

	public function __construct()
	{
		parent::__construct();
	}

	public function getDefaultOptions() {
		static $arrDefaultSettingOptions = null;
		if(null !== $arrDefaultSettingOptions)
			return $arrDefaultSettingOptions;

		$arrDefaultSettingOptions = array(

			self::OPTION_PROTECTION_DISABLED  => array(
				'Value'      => null,
				'LabelText'  => __('Disable reCAPTCHA', 'invisible-recaptcha'),
				'InputType'  => MchHtmlUtils::FORM_ELEMENT_INPUT_CHECKBOX,
				'Group'      => __('Status', 'invisible-recaptcha'),
				'Tooltip'    => __('Temporarily turns off reCAPTCHA on all protected forms, for example while debugging. Forms are not verified while this is checked. Your settings are kept.', 'invisible-recaptcha')
			),

			self::OPTION_RECAPTCHA_VERSION  => array(
				'Value'      => self::RECAPTCHA_VERSION_V2,
				'LabelText'  => __('reCAPTCHA Version', 'invisible-recaptcha'),
				'InputType'  => MchHtmlUtils::FORM_ELEMENT_SELECT,
				'Tooltip'    => __('The type of keys you generated. v2 Invisible may show a challenge to suspicious visitors; v3 never shows a challenge and blocks requests scoring below the minimum score.', 'invisible-recaptcha')
			),

			self::OPTION_SITE_KEY  => array(
				'Value'      => null,
				'LabelText'  => __('Site Key (reCAPTCHA v2)', 'invisible-recaptcha'),
				'InputType'  => MchHtmlUtils::FORM_ELEMENT_INPUT_TEXT,
				'Tooltip'    => __('Generate the keys in the Google reCAPTCHA admin console. Choose reCAPTCHA v2 Invisible.', 'invisible-recaptcha')
			),

			self::OPTION_SITE_KEY_RECAPTCHAV3  => array(
				'Value'      => null,
				'LabelText'  => __('Site Key (reCAPTCHA v3)', 'invisible-recaptcha'),
				'InputType'  => MchHtmlUtils::FORM_ELEMENT_INPUT_TEXT,
				'Tooltip'    => __('Generate the keys in the Google reCAPTCHA admin console. Choose reCAPTCHA v3.', 'invisible-recaptcha')
			),

			self::OPTION_SECRET_KEY  => array(
				'Value'      => true,
				'LabelText'  => __('Secret Key (reCAPTCHA v2)', 'invisible-recaptcha'),
				'InputType'  => MchHtmlUtils::FORM_ELEMENT_INPUT_TEXT,
				'Tooltip'    => __('The secret key from the same Google reCAPTCHA key pair. Keep it private.', 'invisible-recaptcha')
			),

			self::OPTION_SECRET_KEY_RECAPTCHAV3  => array(
				'Value'      => true,
				'LabelText'  => __('Secret Key (reCAPTCHA v3)', 'invisible-recaptcha'),
				'InputType'  => MchHtmlUtils::FORM_ELEMENT_INPUT_TEXT,
				'Tooltip'    => __('The secret key from the same Google reCAPTCHA key pair. Keep it private.', 'invisible-recaptcha')
			),

			self::OPTION_LANGUAGE  => array(
					'Value'      => null,
					'LabelText'  => __('Language', 'invisible-recaptcha'),
					'InputType'  => MchHtmlUtils::FORM_ELEMENT_SELECT,
					'Tooltip'     => __('The language to be used by reCAPTCHA for Badge and Challenge (if shown).', 'invisible-recaptcha')
			),

			self::OPTION_BADGE_POSITION  => array(
					'Value'      => 'bottomright',
					'LabelText'  => __('Badge Position', 'invisible-recaptcha'),
					'InputType'  => MchHtmlUtils::FORM_ELEMENT_SELECT,
					'Tooltip'     => __('Reposition the reCaptcha badge.', 'invisible-recaptcha')
			),

			self::OPTION_MIN_SCORE  => array(
					'Value'      => self::DEFAULT_MIN_SCORE,
					'LabelText'  => __('Minimum Score (v3)', 'invisible-recaptcha'),
					'InputType'  => 'number',
					'Tooltip'     => __('reCAPTCHA v3 only. reCAPTCHA scores each request from 0.0 (very likely a bot) to 1.0 (very likely a human). Requests scoring below this value are rejected.', 'invisible-recaptcha')
			),

			self::OPTION_API_ERROR_BEHAVIOR  => array(
					'Value'      => self::API_ERROR_FAIL,
					'LabelText'  => __('When reCAPTCHA Cannot Be Verified', 'invisible-recaptcha'),
					'InputType'  => MchHtmlUtils::FORM_ELEMENT_SELECT,
					'Tooltip'     => __('What to do when the request to the Google reCAPTCHA service fails, for example if the service is unreachable, times out or returns an invalid response. Letting such submissions pass keeps your forms working during an outage, but lets spam through while it lasts.', 'invisible-recaptcha')
			),

		);

		return $arrDefaultSettingOptions;

	}


	public function validateModuleSettingsFields( $arrOptions )
	{
		$arrOptions = $this->sanitizeModuleSettings($arrOptions);

		if(empty($arrOptions[self::OPTION_LANGUAGE])){
			unset($arrOptions[self::OPTION_LANGUAGE]);
		}

		if(isset($arrOptions[self::OPTION_RECAPTCHA_VERSION]) && !in_array($arrOptions[self::OPTION_RECAPTCHA_VERSION], array(self::RECAPTCHA_VERSION_V2, self::RECAPTCHA_VERSION_V3), true)){
			$arrOptions[self::OPTION_RECAPTCHA_VERSION] = self::RECAPTCHA_VERSION_V2;
		}

		if(isset($arrOptions[self::OPTION_API_ERROR_BEHAVIOR]) && !in_array($arrOptions[self::OPTION_API_ERROR_BEHAVIOR], array(self::API_ERROR_FAIL, self::API_ERROR_PASS), true)){
			$arrOptions[self::OPTION_API_ERROR_BEHAVIOR] = self::API_ERROR_FAIL;
		}

		if(isset($arrOptions[self::OPTION_MIN_SCORE])){
			$arrOptions[self::OPTION_MIN_SCORE] = self::sanitizeMinScore($arrOptions[self::OPTION_MIN_SCORE]);
		}

		// An enabled plugin without the keys of the selected version would block every protected form, including the login form
		if(empty($arrOptions[self::OPTION_PROTECTION_DISABLED])){
			$isV3 = isset($arrOptions[self::OPTION_RECAPTCHA_VERSION]) && self::RECAPTCHA_VERSION_V3 === $arrOptions[self::OPTION_RECAPTCHA_VERSION];
			$siteKey   = $arrOptions[$isV3 ? self::OPTION_SITE_KEY_RECAPTCHAV3 : self::OPTION_SITE_KEY] ?? '';
			$secretKey = $arrOptions[$isV3 ? self::OPTION_SECRET_KEY_RECAPTCHAV3 : self::OPTION_SECRET_KEY] ?? '';

			if('' === trim((string)$siteKey) || '' === trim((string)$secretKey)){
				$this->registerErrorMessage(
					sprintf(
						// translators: %s is the reCAPTCHA integration, e.g. reCAPTCHA v3
						__('Settings not saved. Enter both the Site Key and the Secret Key for %s, or check “Disable reCAPTCHA”.', 'invisible-recaptcha'),
						$isV3 ? __('reCAPTCHA v3', 'invisible-recaptcha') : __('reCAPTCHA v2', 'invisible-recaptcha')
					)
				);

				return $this->getAllSavedOptions();
			}
		}

		$this->registerSuccessMessage(__('Your changes were successfully saved!', 'invisible-recaptcha'));

		return $arrOptions;
	}

	public function renderModuleSettingsField(array $arrSettingsField)
	{
		$fieldKey   = key( $arrSettingsField );
		$fieldValue = $this->getOption( $fieldKey );

		MchWpUtils::addFilterHook($this->getFieldAttributesFilterName($fieldKey), function( $arrFieldAttributes ) use ( $fieldValue, $fieldKey) {

			if($fieldKey === SettingsAdminModule::OPTION_LANGUAGE){
				$arrFieldAttributes['options'] = wp_parse_args(SettingsAdminModule::getAvailableLanguages(), array('0' => __('Automatically detect', 'invisible-recaptcha')));
			}

			// Read by the settings page script, which shows only the fields of the selected version
			if($fieldKey === SettingsAdminModule::OPTION_SITE_KEY || $fieldKey === SettingsAdminModule::OPTION_SECRET_KEY){
				$arrFieldAttributes['data-google-invre-version'] = SettingsAdminModule::RECAPTCHA_VERSION_V2;
			} else if($fieldKey === SettingsAdminModule::OPTION_SITE_KEY_RECAPTCHAV3 || $fieldKey === SettingsAdminModule::OPTION_SECRET_KEY_RECAPTCHAV3 || $fieldKey === SettingsAdminModule::OPTION_MIN_SCORE){
				$arrFieldAttributes['data-google-invre-version'] = SettingsAdminModule::RECAPTCHA_VERSION_V3;
			}

			if($fieldKey === SettingsAdminModule::OPTION_RECAPTCHA_VERSION){
				$arrFieldAttributes['class'] = ['google-invre-version-select'];
				$arrFieldAttributes['options'] = array(
					SettingsAdminModule::RECAPTCHA_VERSION_V2 => __('reCAPTCHA v2 Invisible', 'invisible-recaptcha'),
					SettingsAdminModule::RECAPTCHA_VERSION_V3 => __('reCAPTCHA v3', 'invisible-recaptcha'),
				);
			}

			if($fieldKey === SettingsAdminModule::OPTION_API_ERROR_BEHAVIOR){
				$arrFieldAttributes['options'] = array(
					SettingsAdminModule::API_ERROR_FAIL => __('Fail (block the submission)', 'invisible-recaptcha'),
					SettingsAdminModule::API_ERROR_PASS => __('Pass (allow the submission)', 'invisible-recaptcha'),
				);
			}

			if($fieldKey === SettingsAdminModule::OPTION_MIN_SCORE){
				$arrFieldAttributes['min']  = '0';
				$arrFieldAttributes['max']  = '1';
				$arrFieldAttributes['step'] = '0.01';
			}

			if($fieldKey === SettingsAdminModule::OPTION_BADGE_POSITION){
				$arrFieldAttributes['options'] = array(
					'bottomright' => __('Bottom Right', 'invisible-recaptcha'),
					'bottomleft'  => __('Bottom Left' , 'invisible-recaptcha'),
					'inline'      => __('Inline'      , 'invisible-recaptcha'),
				);
			}

			return $arrFieldAttributes;

		});

		return parent::renderModuleSettingsField($arrSettingsField);

	}

	/**
	 * Shows only the settings fields meant for the currently selected reCAPTCHA version.
	 * Hidden fields are still submitted, so switching versions back and forth loses nothing.
	 */
	public static function getVersionFieldsToggleScript()
	{

		return '(function(){
    var versionSelect = document.querySelector(".google-invre-version-select");
    if (!versionSelect) return;

    var toggleVersionFields = function() {
        var fields = document.querySelectorAll("[data-google-invre-version]");
        for (var i = 0; i < fields.length; ++i) {
            var row = fields[i].closest("tr") || fields[i];
            if (row) row.style.display = (fields[i].getAttribute("data-google-invre-version") === versionSelect.value) ? "" : "none";
        }
    };

    versionSelect.addEventListener("change", toggleVersionFields);
    toggleVersionFields();
})();';
	}

	public static function sanitizeMinScore($minScore)
	{
		if(!is_numeric($minScore))
			return self::DEFAULT_MIN_SCORE;

		return round(min(1.0, max(0.0, (float)$minScore)), 2);
	}

	public static function getAvailableLanguages()
	{
		$arrLanguages = array(
				"ar" => "Arabic",
				"af" => "Afrikaans",
				"am" => "Amharic",
				"hy" => "Armenian",
				"az" => "Azerbaijani",
				"eu" => "Basque",
				"bn" => "Bengali",
				"bg" => "Bulgarian",
				"ca" => "Catalan",
				"zh-HK" => "Chinese (Hong Kong)",
				"zh-CN" => "Chinese (Simplified)",
				"zh-TW" => "Chinese (Traditional)",
				"hr" => "Croatian",
				"cs" => "Czech",
				"da" => "Danish",
				"nl" => "Dutch",
				"en-GB" => "English (UK)",
				"en" => "English (US)",
				"et" => "Estonian",
				"fil" => "Filipino",
				"fi" => "Finnish",
				"fr" => "French",
				"fr-CA" => "French (Canadian)",
				"gl" => "Galician",
				"ka" => "Georgian",
				"de" => "German",
				"de-AT" => "German (Austria)",
				"de-CH" => "German (Switzerland)",
				"el" => "Greek",
				"gu" => "Gujarati",
				"iw" => "Hebrew",
				"hi" => "Hindi",
				"hu" => "Hungarain",
				"is" => "Icelandic",
				"id" => "Indonesian",
				"it" => "Italian",
				"ja" => "Japanese",
				"kn" => "Kannada",
				"ko" => "Korean",
				"lo" => "Laothian",
				"lv" => "Latvian",
				"lt" => "Lithuanian",
				"ms" => "Malay",
				"ml" => "Malayalam",
				"mr" => "Marathi",
				"mn" => "Mongolian",
				"no" => "Norwegian",
				"fa" => "Persian",
				"pl" => "Polish",
				"pt" => "Portuguese",
				"pt-BR" => "Portuguese (Brazil)",
				"pt-PT" => "Portuguese (Portugal)",
				"ro" => "Romanian",
				"ru" => "Russian",
				"sr" => "Serbian",
				"si" => "Sinhalese",
				"sk" => "Slovak",
				"sl" => "Slovenian",
				"es" => "Spanish",
				"es-419" => "Spanish (Latin America)",
				"sw" => "Swahili",
				"sv" => "Swedish",
				"ta" => "Tamil",
				"te" => "Telugu",
				"th" => "Thai",
				"tr" => "Turkish",
				"uk" => "Ukrainian",
				"ur" => "Urdu",
				"vi" => "Vietnamese",
				"zu" => "Zulu",
);

		return $arrLanguages;

	}
}
