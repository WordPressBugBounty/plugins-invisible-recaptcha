<?php

namespace InvisibleReCaptcha\Modules\WooCommerce;

use InvisibleReCaptcha\MchLib\Utils\MchWpUtils;
use InvisibleReCaptcha\Modules\BasePublicModule;
use InvisibleReCaptcha\Modules\WordPress\WordPressAdminModule;
use InvisibleReCaptcha\Modules\WordPress\WordPressPublicModule;

class WooCommercePublicModule extends BasePublicModule
{
	CONST LOGIN_FLAG    = 'google_invre_woo_login';
	CONST REGISTER_FLAG = 'google_invre_woo_register';
	
	private $checkRegistrationHookId = null;

	public function __construct()
	{
		
		parent::__construct();
		
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- just checking flag presence
		empty($_POST[self::LOGIN_FLAG])        ?: $_POST['login']    = 'login';
		
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- just checking flag presence
		empty($_POST[self::REGISTER_FLAG])     ?: $_POST['register'] = 'register';
		
		
		if($this->getOption(WooCommerceAdminModule::OPTION_LOGIN_FORM_PROTECTION_ENABLED)){
			$this->activateLoginHooks();
		}

		if($this->getOption(WooCommerceAdminModule::OPTION_REGISTRATION_FORM_PROTECTION_ENABLED)){
			$this->activateRegistrationHooks();
		}

		if($this->getOption(WooCommerceAdminModule::OPTION_LOST_PASSWORD_FORM_PROTECTION_ENABLED)){
			$this->activateLostPasswordHooks();
		}

		if($this->getOption(WooCommerceAdminModule::OPTION_RESET_PASSWORD_FORM_PROTECTION_ENABLED)){
			$this->activateResetPasswordHooks();
		}

		if($this->getOption(WooCommerceAdminModule::OPTION_PRODUCT_REVIEW_FORM_PROTECTION_ENABLED)){
			$this->activateProductReviewHooks();
		}
		
	}

	public function activateLoginHooks()
	{
		
		MchWpUtils::addActionHook('woocommerce_login_form_end', function(){
			WooCommercePublicModule::getInstance()->renderReCaptchaHolderHtmlCode();
			echo '<input type = "hidden" name = "' . esc_attr(WooCommercePublicModule::LOGIN_FLAG) . '" value = "1" />';
		}, PHP_INT_MAX);

		MchWpUtils::addFilterHook('woocommerce_process_login_errors', function($wpError){
			
			if(!BasePublicModule::isRecaptchaValid()) {
				if (!is_wp_error($wpError)) {
					$wpError = new \WP_Error();
				}
				$wpError->add(\InvisibleReCaptcha::PLUGIN_SLUG, __('Your entry appears to be spam!', 'invisible-recaptcha'));
			}

			return $wpError;

		});

	}

	public function activateRegistrationHooks()
	{
		$this->addActionHook('woocommerce_register_form_end', array($this, 'renderTokenFieldIntoRegistrationForm'), 999);
		
		$this->addActionHook('woocommerce_before_checkout_process', array($this, 'removeRegistrationHookOnCheckout'));
		$this->addActionHook('woocommerce_checkout_process', array($this, 'removeRegistrationHookOnCheckout'));

		$this->checkRegistrationHookId = $this->addFilterHook('woocommerce_process_registration_errors', array($this, 'validateRegistrationRequest'), 10, 4);

	}
	
	public function renderTokenFieldIntoRegistrationForm()
	{
		if(WordPressPublicModule::getInstance()->getOption(WordPressAdminModule::OPTION_REGISTRATION_FORM_PROTECTION_ENABLED)){
			WordPressPublicModule::getInstance()->removeRegistrationHooks();
		}
		
		echo '<input type = "hidden" name = "' . esc_attr(WooCommercePublicModule::REGISTER_FLAG) . '" value = "1" />';
		$this->renderReCaptchaHolderHtmlCode();

	}

	public function removeRegistrationHookOnCheckout()
	{
		if( (! defined( 'WOOCOMMERCE_CHECKOUT' )) || (! WOOCOMMERCE_CHECKOUT) )
			return;
		
		if(!$this->getOption(WooCommerceAdminModule::OPTION_CHECKOUT_FORM_PROTECTION_ENABLED)) {
			$this->removeHookByIndex($this->checkRegistrationHookId);
		}
	}

	public function validateRegistrationRequest($wpError, $userName, $password, $emailAddress)
	{
		if(!BasePublicModule::isRecaptchaValid()) {
			if (!is_wp_error($wpError)) {
				$wpError = new \WP_Error();
			}
			$wpError->add(\InvisibleReCaptcha::PLUGIN_SLUG, __('Your entry appears to be spam!', 'invisible-recaptcha'));
		}

		return $wpError;
	}


	public function activateLostPasswordHooks()
	{
		MchWpUtils::addActionHook('woocommerce_lostpassword_form', function(){WooCommercePublicModule::getInstance()->renderReCaptchaHolderHtmlCode();}, PHP_INT_MAX);

		MchWpUtils::addFilterHook('allow_password_reset', function($shouldAllow){

			if(!$shouldAllow || is_wp_error($shouldAllow))
				return $shouldAllow;

			// allow_password_reset also runs for wp-login.php and other callers of retrieve_password(); only check the WooCommerce form
			// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WooCommerce verifies the nonce, this only checks which form was sent
			if(!isset($_POST['wc_reset_password'], $_POST['user_login']))
				return $shouldAllow;

			return BasePublicModule::isRecaptchaValid();

		}, PHP_INT_MAX);

	}


	public function activateResetPasswordHooks()
	{
		MchWpUtils::addActionHook('woocommerce_resetpassword_form', function(){WooCommercePublicModule::getInstance()->renderReCaptchaHolderHtmlCode();}, PHP_INT_MAX);

		MchWpUtils::addActionHook('validate_password_reset', function($errors){
			
			// Only the WooCommerce reset form; wp-login.php fires the same action without these fields
			// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WooCommerce verifies the nonce, this only checks which form was sent
			if(!isset($_POST['wc_reset_password'], $_POST['password_1']))
				return;
			
			if( BasePublicModule::isRecaptchaValid() )
				return;
			
			$errors->add(\InvisibleReCaptcha::PLUGIN_SLUG, __('Your entry appears to be spam!', 'invisible-recaptcha'));
			
			return $errors;

		}, PHP_INT_MAX);


	}
	
	public function activateProductReviewHooks()
	{
		if( ! WordPressPublicModule::getInstance()->getOption(WordPressAdminModule::OPTION_COMMENTS_FORM_PROTECTION_ENABLED)){
			MchWpUtils::addActionHook('comment_form', function(){WooCommercePublicModule::getInstance()->renderReCaptchaHolderHtmlCode();}, PHP_INT_MAX);
		}

		$this->addFilterHook('preprocess_comment', array($this, 'validateProductReviewRequest'), 1);

	}

	public function validateProductReviewRequest($arrComment)
	{
		WordPressPublicModule::getInstance()->removeHookByIndex(WordPressPublicModule::getInstance()->getCommentValidationHookIndex());

		if(is_admin() && current_user_can( 'moderate_comments' ))
			return $arrComment;


		$arrComment['comment_post_ID'] = (!empty($arrComment['comment_post_ID']) && is_numeric($arrComment['comment_post_ID'])) ? (int)$arrComment['comment_post_ID'] : 0;

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- hooked function, nonce checks assumed to be done by caller
		if(empty($arrComment['comment_post_ID']) || empty($_POST['rating']) || absint($_POST['rating']) < 0 || absint($_POST['rating']) > 5 || 'product' !== strtolower(get_post_type($arrComment['comment_post_ID'])) )
		{
			return $arrComment; // not WooCommerce product review
		}

		$arrWordPressCommentsType = array('pingback' => 1, 'trackback' => 1);

		if( (!empty($arrComment['comment_type']) && isset($arrWordPressCommentsType[strtolower($arrComment['comment_type'])]) ) ) {
			wp_die( '<p>' . esc_html__( 'Link Notifications are disabled!', 'invisible-recaptcha' ) . '</p>', esc_html__( 'Comment Submission Failure', 'invisible-recaptcha' ), array( 'response' => 200 ) );
		}

		if(BasePublicModule::isRecaptchaValid())
			return $arrComment;

		$postPermaLink = get_permalink($arrComment['comment_post_ID']);

		empty($postPermaLink) ? wp_safe_redirect(home_url('/')) : wp_safe_redirect($postPermaLink);

		exit;
	}


}