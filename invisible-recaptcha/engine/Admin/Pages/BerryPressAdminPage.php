<?php
namespace InvisibleReCaptcha\Admin\Pages;

use BerryPressInvisibleReCaptcha\Admin\Page as BerryPressPage;
use InvisibleReCaptcha\MchLib\Modules\MchBaseAdminModule;
use InvisibleReCaptcha\MchLib\Modules\MchModulesController;
use InvisibleReCaptcha\MchLib\Plugin\MchBaseAdminPage;
use InvisibleReCaptcha\MchLib\Plugin\MchBasePlugin;

defined('ABSPATH') || exit;

/**
 * Renders an admin page's module settings inside the BerryPress admin framework layout
 */
class BerryPressAdminPage extends BerryPressPage
{
	private $adminPage = null;

	public function __construct(MchBaseAdminPage $adminPage)
	{
		$this->adminPage = $adminPage;
	}

	private static function isAddonsPage()
	{
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- just checking which page we're on
		return isset($_GET['addons']);
	}

	private function getModuleTitle(MchBaseAdminModule $adminModuleInstance)
	{
		// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.DynamicHooknameFound
		return apply_filters(MchBaseAdminPage::FILTER_MODULE_SUBTAB_NAME, MchModulesController::getModuleDisplayNameByInstance($adminModuleInstance), $adminModuleInstance, $this->adminPage);
	}

	/**
	 * @return MchBaseAdminModule|null
	 */
	private function getActiveModule()
	{
		$activeModuleKey = $this->adminPage->getSubTabModuleKey();

		foreach($this->adminPage->getGroupAdminModules() as $adminModuleInstance)
		{
			if($activeModuleKey === $adminModuleInstance->getSettingKey())
				return $adminModuleInstance;
		}

		return null;
	}

	public function getNav()
	{
		return array(
			array(
				'link'   => $this->adminPage->getAdminUrl(),
				'icon'   => 'berrypress-icon-settings',
				'title'  => __('Settings', 'invisible-recaptcha'),
				'active' => !self::isAddonsPage(),
			),
			array(
				'link'   => add_query_arg(array('addons' => 1), $this->adminPage->getAdminUrl()),
				'icon'   => 'berrypress-icon-external-link',
				'title'  => __('Addons', 'invisible-recaptcha'),
				'active' => self::isAddonsPage(),
			),
		);
	}

	public function getLogoUrl()
	{
		return MchBasePlugin::getPluginBaseUrl() . '/assets/admin/images/invisible-recaptcha-icon.svg';
	}

	public function getProductUrl()
	{
		return 'https://wordpress.org/plugins/invisible-recaptcha/';
	}

	public function getHeaderText()
	{
		return __('Invisible reCaptcha', 'invisible-recaptcha');
	}

	public function getAboveHeaderHtml()
	{
		return self::get_black_friday_notice();
	}

	public function body()
	{
		if(self::isAddonsPage())
		{
			include MchBasePlugin::getPluginDirectoryPath() . '/includes/berrypress-admin-framework/addons-page.php';
			return;
		}

		$activeModule = $this->getActiveModule();
		?>
		<div class="wrap">
			<h2></h2>
			<h1 class="invisible-recaptcha-settings-h1"><?php esc_html_e('Invisible reCaptcha Settings', 'invisible-recaptcha'); ?></h1>

			<nav class="nav-tab-wrapper berrypress-nav-tab-wrapper" aria-label="<?php esc_attr_e('Settings sections', 'invisible-recaptcha'); ?>">
				<?php foreach($this->adminPage->getGroupAdminModules() as $adminModuleInstance) { ?>
					<a href="<?php echo esc_url($this->adminPage->getModuleSettingsUrl($adminModuleInstance)); ?>" class="nav-tab<?php echo $activeModule === $adminModuleInstance ? ' nav-tab-active' : ''; ?>"><?php echo esc_html($this->getModuleTitle($adminModuleInstance)); ?></a>
				<?php } ?>
			</nav>

			<div class="berrypress-nav-tab-content">
				<?php $this->adminPage->renderPageContent(); ?>
			</div>
		</div>
		<?php
	}

	public function footer()
	{
		?>
		<p class="invisible-recaptcha-disclaimer"><?php esc_html_e('This plugin is not affiliated with or endorsed by Google.', 'invisible-recaptcha'); ?></p>
		<?php
		parent::footer();
	}

}
