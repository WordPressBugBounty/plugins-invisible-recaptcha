<?php
namespace InvisibleReCaptcha\Admin\Pages;

use BerryPressInvisibleReCaptcha\Admin\Page as BerryPressPage;
use InvisibleReCaptcha\MchLib\Plugin\MchBasePlugin;

defined('ABSPATH') || exit;

/**
 * Promotes the LoginBerry plugin under the BerryPress menu when LoginBerry is not installed
 */
class LoginBerryPromoAdminPage extends BerryPressPage
{
	CONST PAGE_SLUG = 'loginberry';

	public static function getUrl()
	{
		return self_admin_url('admin.php?page=' . self::PAGE_SLUG);
	}

	public function getNav()
	{
		return array(
			array(
				'link'   => self::getUrl(),
				'icon'   => 'berrypress-icon-settings',
				'title'  => __('LoginBerry', 'invisible-recaptcha'),
				'active' => true,
			),
		);
	}

	public function getLogoUrl()
	{
		return MchBasePlugin::getPluginBaseUrl() . '/assets/admin/images/loginberry-logo.png';
	}

	public function getProductUrl()
	{
		return 'https://wordpress.org/plugins/loginberry/';
	}

	public function getHeaderText()
	{
		return __('LoginBerry', 'invisible-recaptcha');
	}

	public function getAboveHeaderHtml()
	{
		return self::get_black_friday_notice();
	}

	public function body()
	{
		$installUrl = self_admin_url('plugin-install.php?s=loginberry&tab=search&type=term');
?>
		<div class="berrypress-addons-page berrypress-loginberry-promo">
			<div class="berrypress-card berrypress-card-100 berrypress-loginberry-hero">
				<div class="berrypress-card-content">
					<span class="berrypress-loginberry-hero-logo" aria-hidden="true">
						<img src="<?php echo esc_url($this->getLogoUrl()); ?>" alt="" />
					</span>
					<h2 class="berrypress-loginberry-hero-title"><?php echo esc_html($this->getHeaderText()); ?></h2>
					<p class="berrypress-loginberry-hero-subtitle"><?php printf( /* translators: strong and a tags */ esc_html__('Also part of %1$sBerrySecure%2$s, %3$sLoginBerry%4$s bundles account verification, two-factor authentication (2FA), passwordless login, login logs, and optional last-login tracking. Each feature can be enabled or disabled independently.', 'invisible-recaptcha'), '<strong>', '</strong>', '<a href="https://wordpress.org/plugins/loginberry/">', '</a>'); ?></p>
					<p class="berrypress-loginberry-hero-subtitle"><?php esc_html_e('The plugin works for standard WordPress sites. When WooCommerce is active, additional customer- and order-related options are available (for example 2FA on the My Account login form and optional account activation tied to orders).', 'invisible-recaptcha'); ?></p>
					<a href="<?php echo esc_url($installUrl); ?>" class="berrypress-btn berrypress-btn-primary"><?php esc_html_e('Get LoginBerry!', 'invisible-recaptcha'); ?></a>
					<p class="berrypress-loginberry-hero-note"><?php esc_html_e('To begin using the LoginBerry features below, install the free LoginBerry plugin!', 'invisible-recaptcha'); ?></p>
				</div>
			</div>

			<div class="berrypress-addons-grid">
				<div class="berrypress-addon-item">
					<h3><?php esc_html_e('Account verification', 'invisible-recaptcha'); ?></h3>
					<p><?php esc_html_e('Confirm every new account with a one-time code sent by email, so only people with access to the address they signed up with can log in.', 'invisible-recaptcha'); ?></p>
					<ul class="berrypress-addon-features">
						<li><?php esc_html_e('New accounts receive a six-digit activation code by email.', 'invisible-recaptcha'); ?></li>
						<li><?php esc_html_e('After fifteen failed activation attempts, the account is locked until an administrator intervenes.', 'invisible-recaptcha'); ?></li>
						<li><?php esc_html_e('Administrators can resend codes, activate accounts manually, and unlock accounts from Users → All Users.', 'invisible-recaptcha'); ?></li>
					</ul>
				</div>

				<div class="berrypress-addon-item">
					<h3><?php esc_html_e('Two-factor authentication (2FA)', 'invisible-recaptcha'); ?></h3>
					<p><?php esc_html_e('Add a second step to the login with a one-time code, required or optional depending on the user role.', 'invisible-recaptcha'); ?></p>
					<ul class="berrypress-addon-features">
						<li><?php esc_html_e('Per-role setting: Required, Optional, or Disabled.', 'invisible-recaptcha'); ?></li>
						<li><?php esc_html_e('Optional mode allows users to enable 2FA from the profile when permitted by role.', 'invisible-recaptcha'); ?></li>
						<li><?php esc_html_e('Supported on wp-login.php and on the WooCommerce My Account login form.', 'invisible-recaptcha'); ?></li>
					</ul>
				</div>

				<div class="berrypress-addon-item">
					<h3><?php esc_html_e('Passwordless login', 'invisible-recaptcha'); ?></h3>
					<p><?php esc_html_e('Let users log in without a password – just enter a username or email and receive a one-time login code. Improves user experience while maintaining strong security through email verification.', 'invisible-recaptcha'); ?></p>
					<ul class="berrypress-addon-features">
						<li><?php esc_html_e('Toggle between password and passwordless login on wp-login.php', 'invisible-recaptcha'); ?></li>
						<li><?php esc_html_e('One-time email codes on wp-login.php, controlled per role.', 'invisible-recaptcha'); ?></li>
						<li><?php esc_html_e('When both passwordless login and 2FA are enabled for the same role, the passwordless flow does not require a separate 2FA step (email possession is already verified).', 'invisible-recaptcha'); ?></li>
					</ul>
				</div>

				<div class="berrypress-addon-item">
					<h3><?php esc_html_e('WooCommerce', 'invisible-recaptcha'); ?></h3>
					<p><?php esc_html_e('Extra options for online stores: protect the My Account login with 2FA and tie account activation to orders.', 'invisible-recaptcha'); ?></p>
					<ul class="berrypress-addon-features">
						<li><?php esc_html_e('Optional automatic account activation when a WooCommerce order is created.', 'invisible-recaptcha'); ?></li>
						<li><?php esc_html_e('Optional restriction so that only paid orders trigger activation.', 'invisible-recaptcha'); ?></li>
						<li><?php esc_html_e('Integration points include classic checkout, block checkout (Store API), and paid-order completion hooks, as implemented in the plugin.', 'invisible-recaptcha'); ?></li>
					</ul>
				</div>

				<div class="berrypress-addon-item">
					<h3><?php esc_html_e('Login logs', 'invisible-recaptcha'); ?></h3>
					<p><?php esc_html_e('Monitor all login activity on your site. Essential for detecting suspicious behavior and meeting security compliance requirements for e-commerce stores.', 'invisible-recaptcha'); ?></p>
					<ul class="berrypress-addon-features">
						<li><?php esc_html_e('Records successful and failed login attempts', 'invisible-recaptcha'); ?></li>
						<li><?php esc_html_e('Logs username, email, IP address, and timestamp', 'invisible-recaptcha'); ?></li>
						<li><?php esc_html_e('Stores login history in a dedicated database table for more efficient querying as the log grows', 'invisible-recaptcha'); ?></li>
						<li><?php esc_html_e('View, search, filter, and delete logs from a dedicated admin page', 'invisible-recaptcha'); ?></li>
						<li><?php esc_html_e('Optionally track each user’s most recent successful login and show it under Users → All Users', 'invisible-recaptcha'); ?></li>
						<li><?php esc_html_e('Identify patterns of brute force attacks and suspicious login activity', 'invisible-recaptcha'); ?></li>
						<li><?php esc_html_e('Audit trail for security compliance and fraud investigation', 'invisible-recaptcha'); ?></li>
					</ul>
				</div>
			</div>

		</div>
<?php
	}

}
