<?php
/**
 * Copyright (c) 2016 Ultra Community (http://www.ultracommunity.com)
 */

namespace  InvisibleReCaptcha\MchLib\Plugin;

use InvisibleReCaptcha\MchLib\Modules\MchBaseAdminModule;
use InvisibleReCaptcha\MchLib\Modules\MchGroupedModules;
use InvisibleReCaptcha\MchLib\Utils\MchHtmlUtils;
use InvisibleReCaptcha\MchLib\Utils\MchUtils;
use InvisibleReCaptcha\MchLib\Utils\MchValidator;
use InvisibleReCaptcha\MchLib\Utils\MchWpUtils;

abstract class MchBaseAdminPage
{
	CONST ACTION_BEFORE_SETTINGS_FORM               = 'mch-before-settings-form';
	CONST ACTION_SETTINGS_FORM_BEFORE_FIELDS        = 'mch-settings-form-before-fields';
	CONST ACTION_BEFORE_SETTINGS_FORM_SUBMIT_BUTTON = 'mch-before-settings-form-submit-button';
	CONST ACTION_AFTER_SETTINGS_FORM_SUBMIT_BUTTON  = 'mch-after-settings-form-submit-button';
	CONST ACTION_AFTER_SETTINGS_FORM                = 'mch-after-settings-form';

	CONST ACTION_BEFORE_RENDER_SUBTABS = 'mch-before-render-subtabs';

	CONST FILTER_MODULE_SUBTAB_NAME = 'mch-admin-module-subtab-name';

	private $pageBrowserTitle     = null;
	private $pageMenuTitle        = null;
	private $pluginSlug           = null;
	private $adminScreenId        = null;
	private $groupModulesList     = null;
	private $renderModulesInSubTabs = null;

	private $arrActiveAdminModules = null;

	public function __construct($pageMenuTitle, /*$pageBrowserTitle,*/ $pluginSlug, $renderModulesInSubTabs = false)
	{
		$this->renderModulesInSubTabs = !!$renderModulesInSubTabs;
		//$this->pageBrowserTitle       = $pageBrowserTitle;
		$this->pageMenuTitle          = $pageMenuTitle;
		$this->pluginSlug             = $pluginSlug;
		$this->groupModulesList       = array();
		$this->arrActiveAdminModules     = array();


		add_action('current_screen', array($this, 'registerModulesSettingsSections'), 10);

		add_action('current_screen', array($this, 'saveModulesNetworkSettingsOptions'), 11);

		add_action('admin_notices',  array($this, 'displayAdminNotices'));
	}

	public function shouldRenderModulesInSubTabs()
	{
		return $this->renderModulesInSubTabs;
	}

	public function getActiveAdminModules()
	{
		return $this->arrActiveAdminModules;
	}

	public function displayAdminNotices()
	{
		global $wp_settings_errors;
		if(empty($wp_settings_errors))
			return;

		if(!$this->isActive())
			return;

		$wp_settings_errors = array_unique((array)$wp_settings_errors, SORT_REGULAR);

		foreach($this->groupModulesList as $groupIndex => $groupedModules)
		{
			foreach ( ((array)$groupedModules->getGroupedModules()) as $moduleIndex => $adminModuleInstance )
			{
				if ( ! ( $adminModuleInstance instanceof MchBaseAdminModule ) )
					continue;

				settings_errors( $adminModuleInstance->getSettingKey(), false, false );
			}
		}
	}

	protected function displayGroupModulesMessages($groupIndex)
	{
		static $arrMessages = array();
		if(isset($arrMessages[$groupIndex]))
			return;
		foreach($this->groupModulesList as $registeredGroupIndex => $groupedModules)
		{
			if($registeredGroupIndex != $groupIndex)
				continue;

			foreach ( ((array)$groupedModules->getGroupedModules()) as $moduleIndex => $adminModuleInstance )
			{
				if ( ! ( $adminModuleInstance instanceof MchBaseAdminModule ) )
					continue;

				$message = $adminModuleInstance->getFormattedMessagesForDisplay();
				if(empty($message))
					continue;

				$arrMessages[$groupIndex] = true;
				// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- outputs html
				echo $message;
				break;
			}
		}


	}

	public function registerGroupedModules(array $groupedModulesList)
	{
		foreach((array) $groupedModulesList as $groupedModules) {
			if (($groupedModules instanceof MchGroupedModules) && $groupedModules->hasModules())
				$this->groupModulesList[] = $groupedModules;
		}

		return  (false !== end($this->groupModulesList)) ? key($this->groupModulesList) : -1;
	}

	public function getGroupedModules()
	{
		return $this->groupModulesList;
	}

	public function hasRegisteredModules()
	{
		return isset($this->groupModulesList[0]);
	}


	public function saveModulesNetworkSettingsOptions()
	{
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- nonce checked below; just doing a string comparison
		if( empty($_REQUEST['action']) || strcasecmp($_REQUEST['action'], 'update') !== 0 || empty($_REQUEST['_wpnonce'])  || empty($_REQUEST['option_page']))
			return;

		if( ! MchWpUtils::isAdminInNetworkDashboard() || !$this->isActive() )
			return;

		foreach($this->groupModulesList as $groupIndex => $groupedModules)
		{
			$settingsGroup = $this->getSettingGroupId($groupIndex);
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended, WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- nonce checked below; just doing a string comparison
			if(0 !== strcmp($settingsGroup, $_REQUEST['option_page']))
				continue;

			if( ! wp_verify_nonce(sanitize_text_field(wp_unslash($_REQUEST['_wpnonce'])), "$settingsGroup-options") )
				continue;

			foreach( ((array)$groupedModules->getGroupedModules()) as $moduleIndex => $adminModuleInstance )
			{
				if(empty($_POST['mch-module-key']) || $_POST['mch-module-key'] !== $adminModuleInstance->getSettingKey()) {
					continue;
				}

				// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- an array of options; each value is sanitized in validateModuleSettingsFields()
				$moduleNetworkOptions = isset($_REQUEST[$adminModuleInstance->getSettingKey()]) ? (array) wp_unslash($_REQUEST[$adminModuleInstance->getSettingKey()]) : array();
				$adminModuleInstance->saveNetworkSettingOptions($moduleNetworkOptions);
			}

		}

	}


	public function getSubTabModuleKey($groupModuleIndex = 0)
	{
		if(!$this->shouldRenderModulesInSubTabs())
			return null;

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- just checking current key
		$subTabModuleKey = isset( $_GET['modulekey'] ) ? sanitize_text_field(wp_unslash($_GET['modulekey'])) : null;
		$firstModuleKey  = null;
		$keyFound        = false;

		foreach ( $this->groupModulesList as $index => $groupedModules )
		{
			if($index != $groupModuleIndex)
				continue;

			foreach ( (array)$groupedModules->getGroupedModules() as $moduleIndex => $adminModuleInstance )
			{
				if ( ! ( $adminModuleInstance instanceof MchBaseAdminModule ) ) {
					continue;
				}

				!empty($firstModuleKey) ?: $firstModuleKey = $adminModuleInstance->getSettingKey();

				if($keyFound = ($subTabModuleKey === $adminModuleInstance->getSettingKey()))
					break;

			}
			if(!empty($keyFound))
				break;
		}

//		echo "Key -> " . ( $keyFound ? $subTabModuleKey : $firstModuleKey ) . "<br>";


		return $keyFound ? $subTabModuleKey : $firstModuleKey;

	}

	public function registerModulesSettingsSections()
	{

		foreach($this->groupModulesList as $groupIndex => $groupedModules)
		{
			$settingsGroup = $this->getSettingGroupId($groupIndex);
			$subTabModuleKey = $this->getSubTabModuleKey($groupIndex);

			foreach(((array)$groupedModules->getGroupedModules()) as $moduleIndex => $adminModuleInstance)
			{

				if(! ( $adminModuleInstance instanceof MchBaseAdminModule) )
					continue;
				
				// phpcs:ignore WordPress.Security.NonceVerification.Missing -- just checking whether we have POST-ed data
				if(empty($_POST) && $this->shouldRenderModulesInSubTabs() && $subTabModuleKey !== $adminModuleInstance->getSettingKey())
					continue;

				// phpcs:ignore WordPress.Security.NonceVerification.Missing -- just checking whether we have POST-ed data
				if(!empty($_POST))
				{
					// phpcs:ignore WordPress.Security.NonceVerification.Missing -- just checking current key
					if(empty($_POST['mch-module-key']) || $_POST['mch-module-key'] !== $adminModuleInstance->getSettingKey()) {
						continue;
					}
				}

				if(MchBasePlugin::isNetworkActivated())
				{
					if(null === get_site_option($adminModuleInstance->getSettingKey(), null)){
						update_site_option($adminModuleInstance->getSettingKey(), array());
					}
				}
				else
				{
					if(null === get_option($adminModuleInstance->getSettingKey(), null)){
						update_option($adminModuleInstance->getSettingKey(), array());
					}
				}


				register_setting($settingsGroup, $adminModuleInstance->getSettingKey(), ['sanitize_callback' => array( $adminModuleInstance, 'validateModuleSettingsFields' )]);

				//$sectionTitle = !empty($this->arrGroupSectionTitle[$groupIndex]) ? (string)$this->arrGroupSectionTitle[$groupIndex] : '';

				add_settings_section($adminModuleInstance->getSettingKey(), null,
									array($adminModuleInstance, 'renderModuleSettingsSectionHeader'), $settingsGroup );

				foreach((array)$adminModuleInstance->getDefaultOptions() as $optionName => $arrOptionInfo)
				{
					if(empty($arrOptionInfo['LabelText']) || empty($arrOptionInfo['InputType']))
						continue;

					add_settings_field($optionName,
						empty($arrOptionInfo['LabelText']) ? '' : esc_html($arrOptionInfo['LabelText']),
						array($adminModuleInstance, 'renderModuleSettingsField'),
						$settingsGroup,
						$adminModuleInstance->getSettingKey(),
						array($optionName => $arrOptionInfo)
					);

				}

				add_action('shutdown', array($adminModuleInstance, 'saveRegisteredAdminMessages'));

			}

		}

	}

	/**
	 * @return MchBaseAdminModule[]
	 */
	public function getGroupAdminModules($groupIndex = 0)
	{
		if(empty($this->groupModulesList[$groupIndex]))
			return array();

		$arrAdminModules = array();
		foreach ( (array)$this->groupModulesList[$groupIndex]->getGroupedModules() as $adminModuleInstance )
		{
			if ( $adminModuleInstance instanceof MchBaseAdminModule ) {
				$arrAdminModules[] = $adminModuleInstance;
			}
		}

		return $arrAdminModules;
	}

	public function getModuleSettingsUrl(MchBaseAdminModule $adminModuleInstance)
	{
		return add_query_arg( array(
				'modulekey' => rawurlencode($adminModuleInstance->getSettingKey()),
		), $this->getAdminUrl() );
	}

	public function renderGroupModulesSettings($groupIndex = 0)
	{
		if(empty($this->groupModulesList[$groupIndex]))
			return;


		$this->displayGroupModulesMessages($groupIndex);

		$subTabModuleKey = $this->getSubTabModuleKey($groupIndex);
		$activeAdminModuleInstance = null;

		foreach ( $this->getGroupAdminModules($groupIndex) as $adminModuleInstance )
		{
			if ( $subTabModuleKey === $adminModuleInstance->getSettingKey() ) {
				$activeAdminModuleInstance = $adminModuleInstance;
				break;
			}
		}

		if ( ! ( $activeAdminModuleInstance instanceof MchBaseAdminModule ) ) {
			return;
		}

		$this->arrActiveAdminModules[] = $activeAdminModuleInstance;

		$arrClasses = array('mch-module-settings-form', $subTabModuleKey);

		$this->shouldRenderModulesInSubTabs() ? $arrClasses[] = 'tabbed' : null;

		$classAttribute = implode(' ', $arrClasses );

		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound
		do_action(self::ACTION_BEFORE_SETTINGS_FORM);

		echo '<form class = "'.esc_attr($classAttribute).'" method="post" action="' . (MchWpUtils::isAdminInNetworkDashboard() ? '' : 'options.php') . '">';

		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound
		do_action(self::ACTION_SETTINGS_FORM_BEFORE_FIELDS, $this, $activeAdminModuleInstance);

		echo '<input type="hidden" name="mch-module-key" value="' . esc_attr($activeAdminModuleInstance->getSettingKey()) . '">';



		settings_fields( $this->getSettingGroupId($groupIndex) );

		$this->do_settings_sections( $this->getSettingGroupId($groupIndex) );
		//do_settings_sections( $this->getSettingGroupId($groupIndex) );

		echo $this->shouldRenderModulesInSubTabs() ? '' : '<hr />';


		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound
		do_action(self::ACTION_BEFORE_SETTINGS_FORM_SUBMIT_BUTTON, $this, $activeAdminModuleInstance);

		echo '<p class="submit"><button type="submit" class="berrypress-btn berrypress-btn-primary">' . esc_html__('Save Changes', 'invisible-recaptcha') . '</button></p>';

		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound
		do_action(self::ACTION_AFTER_SETTINGS_FORM_SUBMIT_BUTTON, $this, $activeAdminModuleInstance);

		echo $this->shouldRenderModulesInSubTabs() ? '' : '<hr />';

		echo  '</form>';


		//do_action(self::ACTION_AFTER_SETTINGS_FORM, $this, $subTabModuleKey);

	}

	public function renderPageContent()
	{
		foreach(array_keys($this->groupModulesList) as $groupIndex)
		{
			$this->renderGroupModulesSettings($groupIndex);
		}
	}

	protected function getSettingGroupId($moduleListGroupIndex)
	{
		return $this->getAdminScreenId() . "-group-{$moduleListGroupIndex}";
	}

	public function setAdminScreenId($adminScreenId)
	{
		$this->adminScreenId = $adminScreenId;
	}

	public function getAdminScreenId()
	{
		return $this->adminScreenId;
	}

	public function getAdminUrl()
	{
		if ( ! MchWpUtils::isUserInNetworkDashboard() )
			return menu_page_url($this->getPageMenuSlug(), false);

		global $_parent_pages;
		$url = null;
		if ( isset( $_parent_pages[$this->getPageMenuSlug()] ) ) {
			$parent_slug = $_parent_pages[ $this->getPageMenuSlug() ];
			if ( $parent_slug && ! isset( $_parent_pages[ $parent_slug ] ) ) {
				$url = self_admin_url( add_query_arg( 'page', $this->getPageMenuSlug(), $parent_slug ) );
			} else {
				$url = self_admin_url( 'admin.php?page=' . $this->getPageMenuSlug() );
			}
		}

		return null === $url ? '' : esc_url($url);
	}

	public function isActive()
	{
		$currentScreen = get_current_screen();
		return (!empty($currentScreen->id) && $this->adminScreenId === str_replace('-network', '', $currentScreen->id));
	}

	public function getPageBrowserTitle()
	{
		return $this->pageBrowserTitle ?? $this->pageMenuTitle;
	}

	public function getPageMenuTitle()
	{
		return $this->pageMenuTitle;
	}

	public function getPageMenuSlug()
	{
		return MchUtils::replaceNonAlphaNumericCharacters(strtolower($this->pluginSlug . '-' . $this->pageMenuTitle), '-');
	}

	private function do_settings_sections( $page )
	{
		global $wp_settings_sections, $wp_settings_fields;
		if ( ! isset( $wp_settings_sections[$page] ) )
			return;

		foreach ( (array) $wp_settings_sections[$page] as $section )
		{
			if ( $section['title'] )
				echo '<h2>'.esc_html($section['title']).'</h2>'."\n";

			if ( $section['callback'] )
				call_user_func( $section['callback'], $section );

			if ( ! isset( $wp_settings_fields ) || !isset( $wp_settings_fields[$page] ) || !isset( $wp_settings_fields[$page][$section['id']] ) )
				continue;

			echo '<table class="form-table">';

			$this->do_settings_fields( $page, $section['id'] );

			echo '</table>';

			if ( is_array( $section['callback'] ) && is_callable( array( $section['callback'][0], 'renderModuleSettingsSectionFooter' ) ) ) {
				$section['callback'][0]->renderModuleSettingsSectionFooter( $section );
			}
		}
	}

	private function outputTooltipHtml(array $fieldInfo)
	{
		if ( empty( $fieldInfo['Tooltip'] ) ) {
			return '';
		}

		echo ' <span class="berrypress-doc-note" data-bp-tooltip="' . esc_attr($fieldInfo['Tooltip']) . '" aria-label="' . esc_attr($fieldInfo['Tooltip']) . '" role="note" tabindex="0"><i class="berrypress-icon-info"></i></span>';
	}

	private function do_settings_fields($page, $section)
	{
		global $wp_settings_fields;
		if ( ! isset( $wp_settings_fields[$page][$section] ) )
			return;

		$isCheckboxRowOpen = false;

		foreach ( (array) $wp_settings_fields[$page][$section] as $field )
		{
			$fieldInfo  = (array) reset( $field['args'] );
			$isCheckbox = isset( $fieldInfo['InputType'] ) && 'checkbox' === $fieldInfo['InputType'];

			// Consecutive checkboxes share one row: group name in the header cell, one field per checkbox
			if ( $isCheckbox && $isCheckboxRowOpen ) {
				call_user_func($field['callback'], $field['args']);
				continue;
			}

			if ( $isCheckboxRowOpen ) {
				echo '</td></tr>';
				$isCheckboxRowOpen = false;
			}

			echo '<tr';
			if ( ! empty( $field['args']['class'] ) ) {
				echo ' class="' . esc_attr( $field['args']['class'] ) . '"';
			}
			echo '>';
			if ( $isCheckbox ) {
				$groupTitle = ! empty( $fieldInfo['Group'] ) ? $fieldInfo['Group'] : __('Protected forms', 'invisible-recaptcha');
				echo '<th scope="row">' . esc_html($groupTitle);
				$this->outputTooltipHtml($fieldInfo);
				echo '</th>';
			} else {
				// Same id as the input rendered by BaseAdminModule::renderModuleSettingsField()
				$inputId = ! empty( $field['args']['label_for'] ) ? $field['args']['label_for'] : $section . '-' . key( $field['args'] );
				echo '<th scope="row"><label for="' . esc_attr( $inputId ) . '">' . esc_html($field['title']) . '</label>';
				$this->outputTooltipHtml($fieldInfo);
				echo '</th>';
			}
			echo '<td>';
			call_user_func($field['callback'], $field['args']);

			if ( $isCheckbox ) {
				$isCheckboxRowOpen = true;
				continue;
			}

			echo '</td>';
			echo '</tr>';
		}

		if ( $isCheckboxRowOpen ) {
			echo '</td></tr>';
		}
	}

}
