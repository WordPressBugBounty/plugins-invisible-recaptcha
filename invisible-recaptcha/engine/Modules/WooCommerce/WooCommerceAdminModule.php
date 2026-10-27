<?php

namespace InvisibleReCaptcha\Modules\WooCommerce;


use InvisibleReCaptcha\MchLib\Plugin\MchBaseAdminPlugin;
use InvisibleReCaptcha\MchLib\Utils\MchHtmlUtils;
use InvisibleReCaptcha\Modules\BaseAdminModule;

class WooCommerceAdminModule extends BaseAdminModule
{

	CONST OPTION_LOGIN_FORM_PROTECTION_ENABLED          = 'IsLoginEnabled';
	CONST OPTION_REGISTRATION_FORM_PROTECTION_ENABLED   = 'IsRegisterEnabled';
	CONST OPTION_CHECKOUT_FORM_PROTECTION_ENABLED       = 'IsCheckOutEnabled';
	CONST OPTION_LOST_PASSWORD_FORM_PROTECTION_ENABLED  = 'IsLostPwdEnabled';
	CONST OPTION_RESET_PASSWORD_FORM_PROTECTION_ENABLED = 'IsResetPwdEnabled';
	CONST OPTION_PRODUCT_REVIEW_FORM_PROTECTION_ENABLED = 'IsProdRevEnabled';

	public  function __construct()
	{
		parent::__construct();
	}


	public function getDefaultOptions()
	{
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

			self::OPTION_LOST_PASSWORD_FORM_PROTECTION_ENABLED  => array(
				'Value'      => null,
				'LabelText'  => __('Lost password form', 'invisible-recaptcha'),
				'InputType'  => MchHtmlUtils::FORM_ELEMENT_INPUT_CHECKBOX
			),

			self::OPTION_RESET_PASSWORD_FORM_PROTECTION_ENABLED  => array(
				'Value'      => null,
				'LabelText'  => __('Reset password form', 'invisible-recaptcha'),
				'InputType'  => MchHtmlUtils::FORM_ELEMENT_INPUT_CHECKBOX
			),

			self::OPTION_PRODUCT_REVIEW_FORM_PROTECTION_ENABLED  => array(
				'Value'      => null,
				'LabelText'  => __('Product review form', 'invisible-recaptcha'),
				'InputType'  => MchHtmlUtils::FORM_ELEMENT_INPUT_CHECKBOX
			),

		);

		return $arrDefaultSettingOptions;

	}

	public function validateModuleSettingsFields( $arrOptions )
	{
		$arrOptions = $this->sanitizeModuleSettings($arrOptions);
		$this->registerSuccessMessage(__('Your changes were successfully saved!', 'invisible-recaptcha'));

		return $arrOptions;
	}

	public function renderModuleSettingsSectionFooter( array $arrSectionInfo ) {
		echo '<p class="description berrypress-section-footer">' . sprintf(
			/* translators: %s: link to the plugin protected by this module */
			esc_html__('Protects the forms added by %s.', 'invisible-recaptcha'),
			'<a href="https://wordpress.org/plugins/woocommerce/" target="_blank" rel="noopener">WooCommerce</a>'
		) . '</p>';
	}

}
