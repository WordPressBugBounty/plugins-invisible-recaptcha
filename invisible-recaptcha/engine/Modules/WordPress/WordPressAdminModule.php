<?php

namespace InvisibleReCaptcha\Modules\WordPress;


use InvisibleReCaptcha\MchLib\Utils\MchHtmlUtils;
use InvisibleReCaptcha\Modules\BaseAdminModule;

class WordPressAdminModule extends BaseAdminModule
{
	CONST OPTION_COMMENTS_FORM_PROTECTION_ENABLED = 'CF';
	CONST OPTION_LOGIN_FORM_PROTECTION_ENABLED = 'LF';
	CONST OPTION_REGISTRATION_FORM_PROTECTION_ENABLED = 'RF';
	CONST OPTION_FORGOT_PASSWD_FORM_PROTECTION_ENABLED = 'FPF';

	public function __construct()
	{
		parent::__construct();
	}

	public function getDefaultOptions() {
		static $arrDefaultSettingOptions = null;
		if(null !== $arrDefaultSettingOptions)
			return $arrDefaultSettingOptions;

		$arrDefaultSettingOptions = array(

			self::OPTION_LOGIN_FORM_PROTECTION_ENABLED  => array(
				'Value'      => null,
				'LabelText'  => __('Login form', 'invisible-recaptcha'),
				'InputType'  => MchHtmlUtils::FORM_ELEMENT_INPUT_CHECKBOX
			),

			self::OPTION_REGISTRATION_FORM_PROTECTION_ENABLED  => array(
				'Value'      => null,
				'LabelText'  => __('Registration form', 'invisible-recaptcha'),
				'InputType'  => MchHtmlUtils::FORM_ELEMENT_INPUT_CHECKBOX
			),

			self::OPTION_COMMENTS_FORM_PROTECTION_ENABLED  => array(
				'Value'      => null,
				'LabelText'  => __('Comments form', 'invisible-recaptcha'),
				'InputType'  => MchHtmlUtils::FORM_ELEMENT_INPUT_CHECKBOX
			),

			self::OPTION_FORGOT_PASSWD_FORM_PROTECTION_ENABLED  => array(
				'Value'      => null,
				'LabelText'  => __('Forgot password form', 'invisible-recaptcha'),
				'InputType'  => MchHtmlUtils::FORM_ELEMENT_INPUT_CHECKBOX
			),

		);

		return $arrDefaultSettingOptions;

	}



	public function validateModuleSettingsFields( $arrOptions ) {

		$arrOptions =$this->sanitizeModuleSettings($arrOptions);

		$this->registerSuccessMessage(__('Your changes were successfully saved!', 'invisible-recaptcha'));

		return $arrOptions;
	}
}