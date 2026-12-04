<?php
/**
 * Copyright (c) 2016 Ultra Community (http://www.ultracommunity.com)
 */

namespace InvisibleReCaptcha\MchLib\Modules;

use InvisibleReCaptcha\MchLib\Plugin\MchBasePlugin;

abstract class MchBaseAdminModule extends MchBaseModule
{
	private $arrDefaultOptionsValues = array();
	private $arrRegisteredMessages   = array();

	public abstract function getDefaultOptions();
	public abstract function validateModuleSettingsFields($arrOptions);

	protected function __construct()
	{
		parent::__construct();
	}

	public function getFormOptionFieldName($optionName)
	{
		return $this->getSettingKey() . '[' . $optionName . ']';
	}

	public function getDefaultOptionsValues()
	{
		if(empty($this->arrDefaultOptionsValues))
		{
			foreach((array)$this->getDefaultOptions() as $optionName => $arrOptionInfo)
			{
				$this->arrDefaultOptionsValues[$optionName] = isset($arrOptionInfo['Value']) ? $arrOptionInfo['Value'] : null;
			}
		}

		return $this->arrDefaultOptionsValues;
	}

	public function getDefaultOptionValue($optionName)
	{
		!empty($this->arrDefaultOptionsValues) ?: $this->getDefaultOptionsValues();

		return isset($this->arrDefaultOptionsValues[$optionName]) ? $this->arrDefaultOptionsValues[$optionName] : null;
	}

	public function saveNetworkSettingOptions(array $arrSettingOptions)
	{
		$this->isUsedNetworkWide = true;

		$arrSettingOptions = $this->validateModuleSettingsFields($arrSettingOptions);

		remove_filter('sanitize_option_' . $this->getSettingKey(), array($this, 'validateModuleSettingsFields'));

		update_site_option($this->getSettingKey(), $arrSettingOptions);

		wp_safe_redirect(add_query_arg('updated', '1'));
		exit; // The shutdown hook still runs and stores the save message for the next page load
	}

	public function saveOption($optionName, $optionValue, $forceBlogOption = true)
	{
		$arrSavedOptions = $this->getAllSavedOptions($forceBlogOption);

		$arrSavedOptions[$optionName] = $optionValue;

		return ((!$forceBlogOption) && MchBasePlugin::isNetworkActivated()) ? update_site_option($this->getSettingKey(), $arrSavedOptions) : update_option($this->getSettingKey(), $arrSavedOptions);
	}

	public function deleteOption($optionName, $forceBlogOption = true)
	{
		$arrSavedOptions = $this->getAllSavedOptions();

		unset($arrSavedOptions[$optionName]);

		return ((!$forceBlogOption) && MchBasePlugin::isNetworkActivated()) ? update_site_option($this->getSettingKey(), $arrSavedOptions) : update_option($this->getSettingKey(), $arrSavedOptions);

	}

	public function deleteAllSettingOptions($forceBlogOption = true)
	{
		return ((!$forceBlogOption) && MchBasePlugin::isNetworkActivated()) ? delete_site_option($this->getSettingKey()) : delete_option($this->getSettingKey());
	}

	protected function registerErrorMessage($messageToDisplay)
	{
		$this->registerAdminMessage('ErrorMessage', $messageToDisplay);
		//add_settings_error($this->getSettingKey(), $this->getSettingKey(), $messageToDisplay, 'error');
	}

	protected function registerSuccessMessage($messageToDisplay)
	{
		$this->registerAdminMessage('SuccessMessage', $messageToDisplay);

		//add_settings_error($this->getSettingKey(), $this->getSettingKey(), $messageToDisplay, 'updated');
	}

	protected function registerWarningMessage($messageToDisplay)
	{
		$this->registerAdminMessage('WarningMessage', $messageToDisplay);
	}

	private function registerAdminMessage($messageType, $message)
	{
		$this->arrRegisteredMessages[$messageType] = $message;
	}

	public function getFormattedMessagesForDisplay()
	{
		$arrSavedOptions = $this->getAllSavedOptions();


		// Classes come from the BerryPress framework notices (components/notices)
		$arrMessageType = array(
			'ErrorMessage'   => 'berrypress-notice-error',
			'SuccessMessage' => 'berrypress-notice-success',
			'WarningMessage' => 'berrypress-notice-warning',
		);

		foreach($arrMessageType as $messageType => $noticeClass)
		{
			if(empty($arrSavedOptions[$messageType]))
				continue;

			return '<div class="berrypress-notice ' . esc_attr($noticeClass) . ' mch-settings-message" role="'.($messageType == 'ErrorMessage' ? 'alert' : 'status').'"><p>' . wp_filter_kses($arrSavedOptions[$messageType]) . '</p></div>';
		}

		return null;

	}

	public function saveRegisteredAdminMessages($forceBlogOption = true)
	{

		$arrSavedOptions = $this->getAllSavedOptions();
		$shouldUpdateOptions = !empty($this->arrRegisteredMessages);

		foreach(array('ErrorMessage', 'SuccessMessage', 'WarningMessage') as $messageType)
		{
			$shouldUpdateOptions = (true === $shouldUpdateOptions) ? true : isset($arrSavedOptions[$messageType]);
			unset($arrSavedOptions[$messageType]);
		}

		if(!$shouldUpdateOptions)
			return;

		foreach($this->arrRegisteredMessages as $messageType => $message)
		{
			$arrSavedOptions[$messageType] = $message;
		}

		remove_filter('sanitize_option_' . $this->getSettingKey(), array($this, 'validateModuleSettingsFields'));

		((!$forceBlogOption) && MchBasePlugin::isNetworkActivated()) ? update_site_option($this->getSettingKey(), $arrSavedOptions) : update_option($this->getSettingKey(), $arrSavedOptions);
	}

}
