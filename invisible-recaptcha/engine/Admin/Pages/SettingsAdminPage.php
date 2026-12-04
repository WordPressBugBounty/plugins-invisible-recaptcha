<?php

namespace InvisibleReCaptcha\Admin\Pages;


use InvisibleReCaptcha\Controllers\ModulesController;
use InvisibleReCaptcha\MchLib\Modules\MchGroupedModules;
use InvisibleReCaptcha\MchLib\Utils\MchWpUtils;
use InvisibleReCaptcha\Modules\Settings\SettingsAdminModule;

class SettingsAdminPage extends BaseAdminPage
{
	public function __construct($pageMenuTitle)
	{
		parent::__construct($pageMenuTitle);

		$arrGroupedModules   = array();

		$arrGroupedModules[] = ModulesController::getAdminModuleInstance(ModulesController::MODULE_SETTINGS);
		$arrGroupedModules[] = ModulesController::getAdminModuleInstance(ModulesController::MODULE_WORDPRESS);
		$arrGroupedModules[] = ModulesController::getAdminModuleInstance(ModulesController::MODULE_WOOCOMMERCE);
		$arrGroupedModules[] = ModulesController::getAdminModuleInstance(ModulesController::MODULE_ULTRACOMMUNITY);
		$arrGroupedModules[] = ModulesController::getAdminModuleInstance(ModulesController::MODULE_BUDDYPRESS);


		$arrGroupedModules[] = ModulesController::getAdminModuleInstance(ModulesController::MODULE_CONTACT_FORMS);


		$this->registerGroupedModules(array(new MchGroupedModules(__('Invisible reCaptcha Settings', 'invisible-recaptcha'), $arrGroupedModules)));


		MchWpUtils::addActionHook(self::ACTION_SETTINGS_FORM_BEFORE_FIELDS, function($adminPage, $adminModuleInstance){
			if(!$adminModuleInstance instanceof SettingsAdminModule)
				return;

			// v2 only: the settings page script shows it only while v2 is selected
			$isV2Selected = SettingsAdminModule::RECAPTCHA_VERSION_V3 !== $adminModuleInstance->getOption(SettingsAdminModule::OPTION_RECAPTCHA_VERSION);

			echo '<div class="berrypress-notice berrypress-notice-info" data-google-invre-version="' . esc_attr(SettingsAdminModule::RECAPTCHA_VERSION_V2) . '"' . ($isV2Selected ? '' : ' style="display:none"') . '>
					<div>
						<p>' . esc_html__('Make sure your API keys are whitelisted by Google for the new Invisible reCaptcha!', 'invisible-recaptcha') . '</p>
						<p>' . esc_html__('For a while, it is possible that Google will show the captcha challenge when the form is submitted. This will slowly go away!', 'invisible-recaptcha') . '</p>
					</div>
				</div>';
		}, 10, 2);


	}



}