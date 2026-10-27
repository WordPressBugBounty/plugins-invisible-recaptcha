<?php


namespace InvisibleReCaptcha\Modules\ContactForms;


use InvisibleReCaptcha\MchLib\Utils\MchHtmlUtils;
use InvisibleReCaptcha\MchLib\Utils\MchUtils;
use InvisibleReCaptcha\MchLib\Utils\MchValidator;
use InvisibleReCaptcha\MchLib\Utils\MchWpUtils;
use InvisibleReCaptcha\Modules\BaseAdminModule;

class ContactFormsAdminModule extends BaseAdminModule
{
	CONST OPTION_CF7_PROTECTION_ENABLED = 'CF7';
	CONST OPTION_GF_PROTECTION_ENABLED  = 'GF';
	CONST OPTION_GF_EXCLUDED_FORM_IDS   = 'GFE';
	
	public function getDefaultOptions()
	{
		static $arrDefaultSettingOptions = null;
		if(null !== $arrDefaultSettingOptions)
			return $arrDefaultSettingOptions;

		$arrDefaultSettingOptions = array(

			self::OPTION_CF7_PROTECTION_ENABLED  => array(
				'Value'      => null,
				'LabelText'  => __('Contact Form 7', 'invisible-recaptcha'),
				'InputType'  => MchHtmlUtils::FORM_ELEMENT_INPUT_CHECKBOX,
			),
			
			self::OPTION_GF_PROTECTION_ENABLED  => array(
				'Value'      => null,
				'LabelText'  => __('Gravity Forms', 'invisible-recaptcha'),
				'InputType'  => MchHtmlUtils::FORM_ELEMENT_INPUT_CHECKBOX,
			),
			
			self::OPTION_GF_EXCLUDED_FORM_IDS  => array(
				'Value'      => null,
				'LabelText'  => __('Excluded Gravity Forms IDs', 'invisible-recaptcha'),
				'InputType'  => MchHtmlUtils::FORM_ELEMENT_INPUT_TEXT,
				'Tooltip'     => __('A list of comma separated Gravity Forms IDs which should not be protected by Invisible reCaptcha', 'invisible-recaptcha'),
			),
		
		);

		return $arrDefaultSettingOptions;

	}

	public function validateModuleSettingsFields($arrOptions)
	{
		$arrOptions = $this->sanitizeModuleSettings($arrOptions);
		
		if(!empty($arrOptions[self::OPTION_GF_EXCLUDED_FORM_IDS]))
		{
			$arrOptions[self::OPTION_GF_EXCLUDED_FORM_IDS] = explode(',', $arrOptions[self::OPTION_GF_EXCLUDED_FORM_IDS]);
			$arrOptions[self::OPTION_GF_EXCLUDED_FORM_IDS] = array_map('trim', $arrOptions[self::OPTION_GF_EXCLUDED_FORM_IDS]);
			foreach ($arrOptions[self::OPTION_GF_EXCLUDED_FORM_IDS] as $index => $excludedFormId)
			{
				if(MchValidator::isInteger($excludedFormId))
					continue;
				unset($arrOptions[self::OPTION_GF_EXCLUDED_FORM_IDS][$index]);
			}
			
			$arrOptions[self::OPTION_GF_EXCLUDED_FORM_IDS] = array_values($arrOptions[self::OPTION_GF_EXCLUDED_FORM_IDS]);
		}
		
		return $arrOptions;
	}


	
	public function renderModuleSettingsField(array $arrSettingsField)
	{
		
		$fieldKey   = key( $arrSettingsField );
		$fieldValue = $this->getOption( $fieldKey );
		
		
		
		MchWpUtils::addFilterHook($this->getFieldAttributesFilterName($fieldKey), function( $arrFieldAttributes ) use ($fieldKey, $fieldValue){
			
			if($fieldKey === ContactFormsAdminModule::OPTION_GF_EXCLUDED_FORM_IDS)
			{
				$arrFieldAttributes['style'] = 'width:370px';
				$arrFieldAttributes['value'] = implode(', ', (array)$fieldValue);
			}
			
			
			return $arrFieldAttributes;
		});
		
		return parent::renderModuleSettingsField($arrSettingsField);
	}

	public function renderModuleSettingsSectionFooter( array $arrSectionInfo ) {
		echo '<p class="description berrypress-section-footer">' . sprintf(
			/* translators: 1: link to the Contact Form 7 plugin, 2: link to the Gravity Forms plugin */
			esc_html__('Protects the forms added by %1$s and %2$s.', 'invisible-recaptcha'),
			'<a href="https://wordpress.org/plugins/contact-form-7/" target="_blank" rel="noopener">Contact Form 7</a>',
			'<a href="https://www.gravityforms.com/" target="_blank" rel="noopener">Gravity Forms</a>'
		) . '</p>';
	}

}
