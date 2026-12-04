<?php
/**
 * Copyright (c) 2016 Ultra Community (http://www.ultracommunity.com)
 */

namespace InvisibleReCaptcha;



use InvisibleReCaptcha\Admin\Pages\BerryPressAdminPage;
use InvisibleReCaptcha\Admin\Pages\LoginBerryPromoAdminPage;
use InvisibleReCaptcha\Admin\Pages\SettingsAdminPage;
use InvisibleReCaptcha\MchLib\Plugin\MchBaseAdminPlugin;
use InvisibleReCaptcha\Modules\Settings\SettingsAdminModule;

final class AdminEngine extends MchBaseAdminPlugin
{
	CONST TOP_MENU_SLUG = 'berrysecure';

	private $loginBerryPromoScreenId = null;

	protected function __construct()
	{
		require_once self::$PLUGIN_DIRECTORY_PATH . '/includes/berrypress-admin-framework/Page.php';
		// Network activated: the settings live in the Network Admin, so the BerryPress menu goes there and not on each site
		$menuHook = self::isNetworkActivated() ? 'network_admin_menu' : 'admin_menu';

		\BerryPressInvisibleReCaptcha\Admin\Page::maybeRegisterBerryPressAdminMenu($menuHook);

		parent::__construct();

		$this->registerAdminPage(new SettingsAdminPage(__('Settings', 'invisible-recaptcha')));

		add_filter('admin_body_class', array($this, 'addAdminBodyClass'));

		add_filter('plugin_action_links_' . self::getPluginBaseName(), array($this, 'addPluginActionLinks'));
		add_filter('network_admin_plugin_action_links_' . self::getPluginBaseName(), array($this, 'addPluginActionLinks'));
		add_filter('plugin_row_meta', array($this, 'addPluginRowMeta'), 10, 2);

		// Late priority so the LoginBerry plugin, if installed, has already registered its own page
		add_action($menuHook, array($this, 'registerLoginBerryPromoPage'), 99);

		// Depending on how WordPress resolves the old URL, it either denies access or reaches admin_init.
		// Since WordPress 7.2 an unknown page fires wp_admin_page_not_found (404) before the access check.
		add_action('wp_admin_page_not_found', array($this, 'redirectLegacySettingsPage'));
		add_action('admin_page_access_denied', array($this, 'redirectLegacySettingsPage'));
		add_action('admin_init', array($this, 'redirectLegacySettingsPage'));
	}

	public function initializeAdminPlugin()
	{
		// The base implementation enqueues meta box and sub-tab styles, which the BerryPress admin framework replaces
	}


	public function enqueueAdminScriptsAndStyles()
	{
		$min = defined('SCRIPT_DEBUG') && SCRIPT_DEBUG ? '' : '.min';
		$frameworkUrl = self::$PLUGIN_URL . '/includes/berrypress-admin-framework/assets';

		wp_enqueue_style('berrypress-ic-admin-global', $frameworkUrl . '/css/global-admin' . $min . '.css', array(), self::$PLUGIN_VERSION);

		if(!$this->getActivePage() && !$this->isLoginBerryPromoPageActive()){
			return;
		}

		wp_enqueue_style('berrypress-ic-admin-page', $frameworkUrl . '/css/global-admin-page' . $min . '.css', array('berrypress-ic-admin-global'), self::$PLUGIN_VERSION);
		wp_enqueue_script('berrypress-ic-admin-page', $frameworkUrl . '/js/global-admin-page' . $min . '.js', array('jquery'), self::$PLUGIN_VERSION, true);
		wp_localize_script('berrypress-ic-admin-page', 'berrypressIcAdminPage', array(
			'dismissTopBarLabel' => __('Dismiss this notice', 'invisible-recaptcha'),
		));

		wp_add_inline_script('berrypress-ic-admin-page', SettingsAdminModule::getVersionFieldsToggleScript());

		wp_enqueue_script(self::$PLUGIN_SLUG . '-bp-tooltip', self::$PLUGIN_URL . '/assets/admin/js/bp-tooltip' . $min . '.js', array(), self::$PLUGIN_VERSION, true);
		wp_enqueue_style (self::$PLUGIN_SLUG . '-admin-style', self::$PLUGIN_URL . '/assets/admin/styles/invisible-recaptcha' . $min . '.css', array('berrypress-ic-admin-page'), self::$PLUGIN_VERSION);

	}

	public function addPluginActionLinks($links)
	{
		$arrRegisteredPages = $this->getRegisteredAdminPages();
		$adminFirstPage = reset($arrRegisteredPages);
		if(false === $adminFirstPage)
			return $links;

		$settingsUrl = $adminFirstPage->getAdminUrl();
		if(empty($settingsUrl))
			return $links;

		array_unshift($links, '<a href="' . esc_url($settingsUrl) . '">' . esc_html__('Settings', 'invisible-recaptcha') . '</a>');

		return $links;
	}

	public function addPluginRowMeta($links, $file)
	{
		if(self::getPluginBaseName() !== $file)
			return $links;

		$links[] = '<a href="https://wordpress.org/support/plugin/invisible-recaptcha/" target="_blank" rel="noopener">' . esc_html__('Support', 'invisible-recaptcha') . '</a>';

		return $links;
	}

	public function addAdminBodyClass($classes)
	{
		if($this->getActivePage()){
			$classes .= ' berrypress-page invisible-recaptcha-page ';
		}
		elseif($this->isLoginBerryPromoPageActive()){
			$classes .= ' berrypress-page invisible-recaptcha-loginberry-page ';
		}

		return $classes;
	}

	public function renderPluginActiveAdminPage()
	{
		$activeAdminPage = $this->getActivePage();
		if(null === $activeAdminPage)
			return;

		$berryPressPage = new BerryPressAdminPage($activeAdminPage);
		$berryPressPage->render();
	}

	public function registerLoginBerryPromoPage()
	{
		global $_parent_pages;

		// LoginBerry registers its page under the BerryPress menu, so check for the slug under any parent menu
		if(isset($_parent_pages[LoginBerryPromoAdminPage::PAGE_SLUG]))
			return;

		$this->loginBerryPromoScreenId = add_submenu_page(
				self::TOP_MENU_SLUG,
				__('LoginBerry', 'invisible-recaptcha'),
				__('LoginBerry', 'invisible-recaptcha'),
				'manage_options',
				LoginBerryPromoAdminPage::PAGE_SLUG,
				array($this, 'renderLoginBerryPromoPage')
		);
	}

	public function isLoginBerryPromoPageActive()
	{
		$currentScreen = get_current_screen();
		return !empty($this->loginBerryPromoScreenId) && !empty($currentScreen->id) && ($this->loginBerryPromoScreenId === $currentScreen->id || $this->loginBerryPromoScreenId.'-network' === $currentScreen->id);
	}

	public function renderLoginBerryPromoPage()
	{
		$loginBerryPromoPage = new LoginBerryPromoAdminPage();
		$loginBerryPromoPage->render();
	}

	/**
	 * The settings page used to be under Settings > Invisible reCaptcha
	 */
	public function redirectLegacySettingsPage()
	{
		global $pagenow;

		$arrRegisteredPages = $this->getRegisteredAdminPages();
		$adminFirstPage = reset($arrRegisteredPages);

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- just checking which page was requested
		if(self::isNetworkActivated() || false === $adminFirstPage || 'options-general.php' !== $pagenow || !isset($_GET['page']) || $adminFirstPage->getPageMenuSlug() !== $_GET['page'])
			return;

		$redirectUrl = admin_url('admin.php?page=' . $adminFirstPage->getPageMenuSlug());

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- just preserving which module was requested
		if(isset($_GET['modulekey'])) $redirectUrl = add_query_arg('modulekey', sanitize_text_field(wp_unslash($_GET['modulekey'])), $redirectUrl);

		wp_safe_redirect($redirectUrl);
		exit;
	}


	public function buildPluginMenu()
	{
		$arrRegisteredPages = $this->getRegisteredAdminPages();
		$adminFirstPage = reset($arrRegisteredPages);
		if(false === $adminFirstPage)
			return;

		$pageAdminScreenId = add_submenu_page(
				self::TOP_MENU_SLUG,
				$adminFirstPage->getPageBrowserTitle(),
				self::$PLUGIN_NAME,
				'manage_options',
				$adminFirstPage->getPageMenuSlug(),
				array($this, 'renderPluginActiveAdminPage')
		);

		$this->adminPagesList[0]->setAdminScreenId($pageAdminScreenId);

	}



	public function getMenuPosition()
	{
		return '46.1213';
	}

}
