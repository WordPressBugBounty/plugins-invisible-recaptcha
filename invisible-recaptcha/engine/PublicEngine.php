<?php
/**
 * Copyright (c) 2016 Ultra Community (http://www.ultracommunity.com)
 */

namespace InvisibleReCaptcha;
defined('ABSPATH') || exit;

use InvisibleReCaptcha\Controllers\ModulesController;
use InvisibleReCaptcha\MchLib\Modules\MchBaseModule;
use InvisibleReCaptcha\MchLib\Plugin\MchBasePublicPlugin;
use InvisibleReCaptcha\MchLib\Utils\MchWpUtils;
use InvisibleReCaptcha\Modules\BasePublicModule;
use InvisibleReCaptcha\Modules\Settings\SettingsAdminModule;
use InvisibleReCaptcha\Modules\Settings\SettingsPublicModule;
use InvisibleReCaptcha\Modules\WordPress\WordPressPublicModule;

class PublicEngine extends MchBasePublicPlugin
{
	private $arrRegisteredAssets = null;

	protected function __construct()
	{
		parent::__construct();

		// "Disable reCAPTCHA" setting: no widget, no script and no token validation anywhere.
		// Third-party code using the public filters is told every request is valid.
		if(self::isProtectionDisabled()){
			add_filter('google_invre_is_valid_request_filter', '__return_true');
			add_filter('google_invre_widget_output_html_filter', '__return_empty_string');
			return;
		}

		foreach(array_keys((array)ModulesController::getRegisteredModules()) as $moduleName){
			if(null !== ($moduleInstance = ModulesController::getPublicModuleInstance($moduleName)))
				$moduleInstance->registerAttachedHooks();
		}

		add_action('google_invre_render_widget_action', array(WordPressPublicModule::getInstance(), 'renderReCaptchaHolderHtmlCode'));
		add_filter('google_invre_is_valid_request_filter', function ($isRequestValid){return RequestHandler::isInvisibleReCaptchaTokenValid();});
		add_filter('google_invre_widget_output_html_filter', function ($outputHtml){ return WordPressPublicModule::getInstance()->getReCaptchaHolderHtmlCode();});

	}


	public static function isProtectionDisabled()
	{
		// Through ModulesController, which loads the module classes (they are not loaded yet in the constructor)
		$settingsModule = ModulesController::getPublicModuleInstance(ModulesController::MODULE_SETTINGS);

		return null !== $settingsModule && !empty($settingsModule->getOption(SettingsAdminModule::OPTION_PROTECTION_DISABLED));
	}

	public function enqueuePublicScriptsAndStyles()
	{
		if(self::isProtectionDisabled())
			return;

		$jsonSafetyFlags = JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES;
		$holderClassName = 	 wp_json_encode('.' . BasePublicModule::RECAPTCHA_HOLDER_CLASS_NAME, $jsonSafetyFlags);
		$badgePosition   = SettingsPublicModule::getInstance()->getOption(SettingsAdminModule::OPTION_BADGE_POSITION);
		$languageCode    = SettingsPublicModule::getInstance()->getOption(SettingsAdminModule::OPTION_LANGUAGE);
		$isV3            = SettingsAdminModule::RECAPTCHA_VERSION_V3 === SettingsPublicModule::getInstance()->getOption(SettingsAdminModule::OPTION_RECAPTCHA_VERSION);
		$siteKey         = wp_json_encode(SettingsPublicModule::getInstance()->getOption($isV3 ? SettingsAdminModule::OPTION_SITE_KEY_RECAPTCHAV3 : SettingsAdminModule::OPTION_SITE_KEY), $jsonSafetyFlags);

		!has_filter('google_invre_language_code_filter')  ?: $languageCode  = apply_filters('google_invre_language_code_filter', $languageCode);
		!has_filter('google_invre_badge_position_filter') ?: $badgePosition = apply_filters('google_invre_badge_position_filter', $badgePosition);


		if(empty($badgePosition) || !in_array($badgePosition, array('bottomright', 'bottomleft', 'inline'))){
			$badgePosition = 'bottomright';
		}
		$badgePosition = wp_json_encode($badgePosition, $jsonSafetyFlags);

		if(!empty($languageCode)){
			$arrLanguages = SettingsAdminModule::getAvailableLanguages();
			isset($arrLanguages[$languageCode]) ?: $languageCode = null;
			unset($arrLanguages);
		}
		
		// $submitButtonSelector must be HTML safe. sanitize_html_class achieves this.
		$submitButtonSelector = '.'.implode(', .', array_filter(array_map('sanitize_html_class', apply_filters('google_invre_ajax_submit_classnames', ['wpcf7-submit', 'invisible-recaptcha-do-submit'])), 'strlen'));


		$inlineScript = "

var renderInvisibleReCaptcha = function() {

    if (typeof grecaptcha === 'undefined' || typeof grecaptcha.render !== 'function') return;

    for (var i = 0; i < document.forms.length; ++i) {
        var form = document.forms[i];
        var holder = form.querySelector({$holderClassName});

        if (null === holder || holder.closest('form') !== form || holder.getAttribute('data-invre-rendered')) continue;
        holder.innerHTML = '';

        try {
            (function(frm, holderElm){
                var cf7SubmitElm = frm.querySelector('{$submitButtonSelector}');
                var holderId = grecaptcha.render(holderElm,{
                    'sitekey': {$siteKey}, 'size': 'invisible', 'badge' : {$badgePosition},
                    'callback' : function (recaptchaToken) {
                        if((null !== cf7SubmitElm) && (typeof jQuery != 'undefined')){jQuery(frm).submit();grecaptcha.reset(holderId);return;}
                        HTMLFormElement.prototype.submit.call(frm);
                    },
                    'expired-callback' : function(){grecaptcha.reset(holderId);}
                });
                holderElm.setAttribute('data-invre-rendered', '1');

                if(null !== cf7SubmitElm && (typeof jQuery != 'undefined') ){
                    jQuery(cf7SubmitElm).off('click').on('click', function(clickEvt){
                        clickEvt.preventDefault();
                        grecaptcha.execute(".($isV3 ? 'holderId, {action: \'submit\'}' : 'holderId').");
                    });
                }
                else
                {
                    frm.onsubmit = function (evt){evt.preventDefault();grecaptcha.execute(".($isV3 ? 'holderId, {action: \'submit\'}' : 'holderId').");};
                }
            })(form, holder);
        } catch (err) {
            if (window.console && console.error) console.error('Invisible reCAPTCHA:', err);
        }
    }
};

(function(){
    var scheduled = false;
    var scheduleRender = function() {
        if (scheduled) return;
        scheduled = true;
        setTimeout(function(){ scheduled = false; renderInvisibleReCaptcha(); }, 50);
    };

    // Forms re-rendered by Gravity Forms (AJAX validation errors, multi-page, confirmation).
    var bindJqueryEvents = function() {
        if (typeof jQuery == 'undefined' || bindJqueryEvents.done) return;
        bindJqueryEvents.done = true;
        jQuery(document).on('gform_post_render gform_page_loaded', scheduleRender);
    };
    bindJqueryEvents();
    document.addEventListener('DOMContentLoaded', bindJqueryEvents);
    window.addEventListener('load', bindJqueryEvents);

    // Any other form inserted after page load (popups, builders, AJAX-loaded content).
    if (window.MutationObserver) {
        new MutationObserver(function(mutations){
            for (var m = 0; m < mutations.length; ++m) {
                for (var n = 0; n < mutations[m].addedNodes.length; ++n) {
                    var node = mutations[m].addedNodes[n];
                    if (1 === node.nodeType && ('FORM' === node.tagName || (node.querySelector && node.querySelector({$holderClassName})))) {
                        scheduleRender();
                        return;
                    }
                }
            }
        }).observe(document.documentElement, {childList: true, subtree: true});
    }
})();";

		$googleApiUrl = 'https://www.google.com/recaptcha/api.js?onload=renderInvisibleReCaptcha&render=explicit';
		empty($languageCode) ?: $googleApiUrl .= "&hl=$languageCode";
		
		// phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		wp_enqueue_script('google-invisible-recaptcha', $googleApiUrl , array(), null, true);

		wp_add_inline_script('google-invisible-recaptcha', $inlineScript, 'before');

		MchWpUtils::addFilterHook('script_loader_tag', function ($tag, $handle){
			if('google-invisible-recaptcha' !== $handle)
				return $tag;

			return str_replace( ' src', ' async defer src', $tag );
		}, 99, 2);

	}


	public function registerInitHooks()
	{
		add_action('login_enqueue_scripts', array($this, 'enqueuePublicScriptsAndStyles'));

	}
}
