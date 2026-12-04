=== Invisible reCaptcha v3 & v2 – for WordPress, WooCommerce & Contact Forms ===
Contributors: berrypressjonhall, berrypress
Tags: recaptcha, recaptcha v3, woocommerce recaptcha, contact form 7 recaptcha, captcha
Requires at least: 4.5
Requires PHP: 7.1
Tested up to: 7.1
Stable tag: 1.4.0
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Invisible reCAPTCHA v3 and reCAPTCHA v2 by Google to stop spam on login, registration, comments, WooCommerce, Contact Form 7 and Gravity Forms.

== Description ==

Invisible reCaptcha for WordPress integrates [reCAPTCHA](https://developers.google.com/recaptcha) with your WordPress site. Choose the version that suits you:

* **reCAPTCHA v2 Invisible** - no checkbox; suspicious visitors may be shown a challenge when they submit a form.
* **reCAPTCHA v3** - never shows a challenge. Each submission gets a score from 0.0 (very likely a bot) to 1.0 (very likely a human), and submissions scoring below the minimum score you set are rejected.

Full documentation: [https://berrypress.com/docs/invisible-recaptcha/](https://berrypress.com/docs/invisible-recaptcha/)

**Notice:** As of version 1.3.0, this plugin is now maintained by [@berrypress](https://profiles.wordpress.org/berrypress/).

= External service disclosure =

This plugin is designed to integrate [reCAPTCHA by Google](https://cloud.google.com/security/products/recaptcha) into your site, which is an external third-party service used to implement security and fraud prevention measures. The plugin may communicate with the reCAPTCHA service via API and/or by loading assets on your site's frontend, resulting in data transfer with the reCAPTCHA service when the site frontend is accessed and/or when reCAPTCHA validation is triggered by to user actions. In addition to authentication and operational data such as API keys and reCAPTCHA identifiers, the service may receive information from your and your users' browser and network, such as their IP address, user agent, etc.

Use of the reCAPTCHA service is subject to the [Google Cloud Terms of Service](https://cloud.google.com/terms), [Service Specific Terms](https://cloud.google.com/terms/service-term), [Google Privacy Policy](https://policies.google.com/privacy), and the [Cloud Data Processing Addendum](https://cloud.google.com/terms/data-processing-addendum).

This plugin is not affiliated with or endorsed by Google.

= Summary of features =

**WordPress reCaptcha**

	- Login form protection - annihilates Brute Force attacks
	- Registration form protection
	- Comments form protection
	- Forgot Password form protection

**WooCommerce reCaptcha**

	- Login form protection
	- Checkout form protection (coming soon!)
	- Registration form protection
	- Product Review form protection
	- Lost Password form protection
	- Reset Password form protection

**Contact Form 7 reCaptcha**
	- Protect your Contact Form 7 forms with Invisible reCaptcha

**Gravity Forms reCaptcha**
	- Protect your Gravity Forms with Invisible reCaptcha
	- Exclude specific forms from protection with the "Excluded Gravity Forms IDs" setting (a comma-separated list of form IDs)
	- Entries that fail reCAPTCHA are marked as spam and get an entry note with the reason (for example a missing token, a Google error or a rejected token)

**[Ultra Community](https://wordpress.org/plugins/ultra-community/) Invisible reCaptcha**
	- Login form protection
	- Registration form protection

**BuddyPress reCaptcha**
	- Protect your BuddyPress registration form with Invisible reCaptcha

= Compatibility =
On a **WP Multisite** you can either activate the plugin network wide or on a single site.

= How-To =

See the full setup guide in the [documentation](https://berrypress.com/docs/invisible-recaptcha/).

1. Create a reCAPTCHA site in the Google reCAPTCHA admin console: [https://www.google.com/recaptcha/admin/create](https://www.google.com/recaptcha/admin/create). Choose either reCAPTCHA v2 with the "Invisible reCAPTCHA badge" option ([v2 Invisible guide](https://developers.google.com/recaptcha/docs/invisible)) or reCAPTCHA v3 ([v3 guide](https://developers.google.com/recaptcha/docs/v3)), and add your site's domain.
2. Copy the Site Key and Secret Key.
3. In WordPress, go to BerrySecure > Invisible reCaptcha.
4. Select the reCAPTCHA Version that matches your keys, then enter the Site Key and Secret Key for that version. v2 and v3 keys are stored separately, so you can switch versions without losing either pair.
5. For reCAPTCHA v3, optionally adjust the Minimum Score (default 0.5).
6. Save the settings. The settings are not saved if the keys for the selected version are missing.
7. In the settings tabs, choose which forms should be protected by reCAPTCHA.
8. Visit a page containing a protected form and verify that the reCAPTCHA badge is displayed and that form submissions are working correctly.

**Other settings**

* **When reCAPTCHA Cannot Be Verified** - what to do when the Google reCAPTCHA service cannot be reached, times out or returns an invalid response: block the submission (default) or let it through.
* **Disable reCAPTCHA** - temporarily turns off reCAPTCHA on all protected forms, for example while debugging, without losing your settings.

= Extending Invisible reCaptcha =
Developers can add reCAPTCHA to any custom form and change how the plugin works with the hooks below. Examples are in the developer documentation: [Custom Forms](https://berrypress.com/docs/invisible-recaptcha/developers/custom-forms) and [Filters](https://berrypress.com/docs/invisible-recaptcha/developers/filters).

**Actions**

* `google_invre_render_widget_action` - renders the reCAPTCHA widget; call it inside your form, before the closing tag

**Filters**

* `google_invre_is_valid_request_filter` - whether Google approved the request; call it with `false` as the default value (always true while "Disable reCAPTCHA" is checked)
* `google_invre_widget_output_html_filter` - returns the reCAPTCHA widget HTML as a string, for forms built as a string (call it with an empty string)
* `google_invre_language_code_filter` - changes the badge/challenge language code
* `google_invre_badge_position_filter` - changes the badge position (`bottomright`, `bottomleft` or `inline`)
* `google_invre_min_score_filter` - changes the reCAPTCHA v3 minimum score (float from 0 to 1)
* `google_invre_ajax_submit_classnames` - changes the CSS class names of submit buttons that trigger reCAPTCHA on AJAX forms (default: `wpcf7-submit`, `invisible-recaptcha-do-submit`)
* `google_invre_is_gf_excluded` - excludes a Gravity Forms form from protection (receives bool `$is_excluded` and int `$form_id`)

**Constants** (wp-config.php)

* `INVISIBLE_RECAPTCHA_OVERRIDE` - define as true to treat every request as valid (e.g. automated tests, staging) or as false to treat every request as invalid. Leave undefined for normal behavior.


> **Note: This plugin requires PHP 7.1 or higher to be activated.**

== Important Upgrade Notice ==

View full changelog below.

= 1.4.0 =
* Adds reCAPTCHA v3 support. If you switch to v3, enter a v3 Site Key and Secret Key in the new v3 fields; your existing v2 keys are kept for v2. Settings can no longer be saved when the keys for the selected version are missing and reCAPTCHA is enabled.

= 1.3.2 =
* Requires PHP 7.1 or newer. Fixes the conflict with two-factor authentication plugins, adds support for wp_login_form(), and fixes several issues with Contact Form 7, Gravity Forms and WooCommerce.

= 1.3.1 =
* Maintenance release requiring PHP 7.0 or newer, updating WordPress compatibility metadata, external service disclosure, and setup documentation while removing inactive code.

= 1.3.0 =
* In accordance with current best practices, the custom CSS feature is no longer supported in this plugin. Before updating to v1.3.0+, make a copy of any custom CSS you have defined in Invisible Recaptcha settings, and use a different method to load it on the frontend of your site.

== Changelog ==

= 1.4.0 =
* Added reCAPTCHA v3 support: a reCAPTCHA Version setting (v2 Invisible or v3) and a Minimum Score setting for v3. Submissions with a score below the minimum, or with a token for a different action, are rejected.
* Added separate Site Key and Secret Key fields for reCAPTCHA v3.
* Added the "When reCAPTCHA Cannot Be Verified" setting to block (default) or allow submissions when the Google reCAPTCHA service cannot be reached, returns an HTTP error or an invalid response.
* Added a "Disable reCAPTCHA" setting to temporarily turn off reCAPTCHA on all protected forms, for example while debugging.
* The settings are no longer saved when reCAPTCHA is enabled and the Site Key or Secret Key of the selected version is missing, which previously could block every protected form, including the login form.
* Fixed an issue on the WordPress login form: the login error "shake" animation is no longer added when the reCAPTCHA widget is rendered.
* Multisite: fixed the settings not being saved in the Network Admin when the plugin is network activated.
* Multisite: the site step of the network signup form (wp-signup.php) is now protected by reCAPTCHA as well, and a signup blocked by reCAPTCHA now shows an error message.
* Multisite: when the plugin is network activated, the BerrySecure menu with the settings is now in the Network Admin, and individual sites no longer show a BerrySecure menu without the settings.
* Fixed the old Settings > Invisible reCaptcha address showing "The requested page does not exist" on WordPress 7.2 instead of redirecting to the settings page.
* WooCommerce: the lost password check no longer runs on the wp-login.php form, which could reject every request there when only the WooCommerce lost password protection was enabled. A reset password request blocked by reCAPTCHA now shows an error message instead of redirecting to the homepage.

= 1.3.4 =
* Gravity Forms: when an entry is marked as spam because reCAPTCHA failed, an entry note now records the reason (for example a missing token, a Google error or a rejected token).
* Redesigned admin screens using the BerryPress admin framework: the settings now live under the BerrySecure menu with tabs, plus a LoginBerry page.
* Hardened the Google response handling: the HTTP status code is checked, invalid JSON no longer triggers warnings, and the returned error codes are sanitized.
* Added a dismissable Black Friday promotion notice to the plugin's admin pages.

= 1.3.3 =
* Fixed forms being marked as spam with a missing reCAPTCHA token on the second submit: the widget is now rendered again when a form is replaced or added after the page loads (Gravity Forms AJAX validation errors, multi-page forms and confirmations, popups and page builders).
* A failure while rendering one form no longer disables reCAPTCHA for the other forms on the page.

= 1.3.2 =
* Fixed conflict with two-factor authentication plugins (Wordfence, Two Factor and others): the second step of the login no longer requires a new reCAPTCHA token. A short-lived hash tied to the user is issued once reCAPTCHA has passed.
* Added support for `wp_login_form()` via the `login_form_bottom` filter.
* Added the `INVISIBLE_RECAPTCHA_OVERRIDE` constant to force the validation result from wp-config.php.
* Added the `google_invre_ajax_submit_classnames` filter to customize the submit button class names used for AJAX forms.
* Contact Form 7 and Gravity Forms: reCAPTCHA is now placed at the bottom of the form, and an existing spam verdict is no longer overridden by a valid token.
* WooCommerce: earlier validation errors on login, registration and password reset are no longer overridden.
* Fixed the reCAPTCHA widget being rendered for the wrong form when forms are nested.
* Fixed a fatal error (infinite recursion) when Contact Form 7 protection was enabled.
* Fixed `Undefined property: WP_Error::$ID` warnings when a login was rejected.
* PHP 8.x: removed the `spl_autoload_register()` deprecation notices and the dynamic property deprecations.
* Fixed a possible TypeError on the settings page when no page object is available.
* Minimum supported PHP version is now 7.1.
* Updated "Tested up to" to WordPress 7.1.

= 1.3.1 =
* Removed inactive WooCommerce checkout protection code ([commit details](https://github.com/BerryPress/invisible-recaptcha/commit/0e520ef3b74d7a413a44ee69f45c14532209b622)).
* Removed unused licensing and external module-loading infrastructure.
* Declared PHP 7.0 as the minimum supported PHP version.
* Updated WordPress compatibility metadata.
* Added a link to the Google Privacy Policy to the external service disclosure.
* Corrected the setup documentation to specify Invisible reCAPTCHA v2.

= 1.3.0 =
* PHP 8 compatibility
* Removed the custom CSS feature

= 1.2.3 =
* Fixed class not found issue [Problem with AJAX after update](https://wordpress.org/support/topic/problem-with-ajax-after-update/)

= 1.2.2 =
* Fixed the compatibility with  WPML 4.x - the multilingual WordPress plugin

= 1.2.1 =
* Fixed bug [Users with Author roles cannot reply to comments from backend](https://wordpress.org/support/topic/users-with-author-roles-cannot-reply-to-comments-from-backend/)

= 1.2 =
* Fixed Contact Form 7 issue [Cannot contact reCAPTCHA. Check your connection and try again](https://wordpress.org/support/topic/contact-form-7-error-message-everytime/)
* Improved Gravity Forms protection

= 1.1 =
* Fixed PHP wrong Namespace issue
* Fixed PHP warning when contact forms settings were saved for the first time
* Moved Plugin Menu to Settings
* Fixed PHP warning when contact forms settings were saved for the first time
* Moved Plugin Menu to Settings

= 1.0.8 =
* Added integration with [Ultra Community](https://wordpress.org/plugins/ultra-community/) Membership plugin
* Fixed Reset Password redirect [issue](https://wordpress.org/support/topic/breaks-password-reset-link/)
* Fixed [Badge CSS not working for Login/Register page](https://wordpress.org/support/topic/badge-css-not-working/)


= 1.0.6 =
* Fixed WooCommerce login and registration issue
* Added Invisible reCaptcha for BuddyPress

= 1.0.5 =
* Fixed Contact Form 7 issue reported by [@silvercode](https://wordpress.org/support/topic/spam-error-showing-before-page-reloads-and-message-sends-successfully)
* Added Invisible reCaptcha for Gravity Forms

= 1.0.4 =
* Multisite compatible
* Network interface ready
* Fixed PHP7 warning

= 1.0.3 =
* Added WordPress hooks for custom forms/plugins integrations

= 1.0.2 =
* Added Badge Position option
* Added Badge Custom CSS option
* Added Language option

= 1.0.1 =
* Fixed the Strict Standards Warning on PHP 5.4+

= 1.0 =
* Initial release
