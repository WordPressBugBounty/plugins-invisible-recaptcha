<?php
namespace BerryPressInvisibleReCaptcha\Admin;

defined( 'ABSPATH' ) || exit;

abstract class Page {
	
	protected $showExternalLinks = true;
	
	/**
	 * @param string $menuHook 'admin_menu', or 'network_admin_menu' for a plugin activated network wide
	 */
	public static function maybeRegisterBerryPressAdminMenu($menuHook = 'admin_menu') {
		add_action($menuHook, function() use ($menuHook) {
			if (empty($GLOBALS['_registered_pages']['toplevel_page_berrysecure'])) {
				$bpLabel = __('BerrySecure', 'invisible-recaptcha');
				
				add_menu_page(
				   $bpLabel,
					__('BerrySecure', 'invisible-recaptcha'),
					'manage_options',
					'berrysecure',
					'',
					'data:image/svg+xml;base64,PD94bWwgdmVyc2lvbj0iMS4wIiBlbmNvZGluZz0iVVRGLTgiPz48c3ZnIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgdmVyc2lvbj0iMS4xIiB2aWV3Qm94PSIwIDAgMTYuMDAwMDAwNiAyMCI+PGRlZnM+PHN0eWxlPi5zdDAge2ZpbGw6ICNmZmY7fTwvc3R5bGU+PC9kZWZzPjxwYXRoIGNsYXNzPSJzdDAiIGQ9Ik04LjAwMDAwMDMsMEguMDAwMDAwM3YxMC4wMDYwNDI1cy0uMDE2OTY3OCw2LjY3NDE5NDMsNy45OTkzODk2LDkuOTkzOTU3NWwuMDAwNjEwNC0uMDAwMzA1Mi4wMDA2MTA0LjAwMDMwNTJjOC4wMTYzNTc0LTMuMzE5NzYzMiw3Ljk5OTM4OTYtOS45OTM5NTc1LDcuOTk5Mzg5Ni05Ljk5Mzk1NzVWMGgtOFpNNS4zMzQ0NzMsOS40ODA0MDc3bC40NjI1ODU0LjY2MDI3ODNjLjE5OTE1NzcuMzA1ODQ3Mi4zMDI0MjkyLjY2NDEyMzUuMjk2NzUyOSwxLjAyOTA1Mjd2MS4xODk2OTczYy0uMDAwODU0NS40MTkxMjg0LjA5NDQyMTQuODMyODg1Ny4yNzg1MDM0LDEuMjA5NDExNmgtLjg3MDcyNzVjLS40NjcxNjMxLS4wMDAxODMxLS44NDU4MjUyLS4zNzg3MjMxLS44NDYxMzA0LS44NDU4MjUydi0xLjI0ODY1NzJjLS4wMDAxMjIxLS4zMTM5MDM4LS4wOTY4MDE4LS42MjAyMzkzLS4yNzcwOTk2LS44NzcxOTczbC0xLjMwNzI1MS0xLjg2NTg0NDcsMS4zMDc1NTYyLTEuODY1NzgzN2MuMTgwMjM2OC0uMjU3MDE5LjI3Njk3NzUtLjU2MzI5MzUuMjc3MDM4Ni0uODc3MTk3M3YtMS4yNDg2NTcyYy4wMDAzNjYyLS40NjY5OC4zNzg4NDUyLS44NDU1Mi44NDU4ODYyLS44NDU4MjUyaC44NzA3Mjc1Yy0uMTg1MjQxNy4zNzYxNTk3LS4yODA5NDQ4Ljc5MDEwMDEtLjI3OTcyNDEsMS4yMDkzNTA2djEuMTg5NzU4M2MuMDA1NzM3My4zNjQ4NjgyLS4wOTc1OTUyLjcyMzIwNTYtLjI5NjY5MTksMS4wMjkwNTI3bC0uNDYxNDI1OC42NjAyMTczLS41MjMwNzEzLjc0OTA4NDUuNTIzMDcxMy43NDkwODQ1Wk05LjY4NDA4MjMsMTMuNTY4ODQ3N2gtMS4zMzYzMDM3Yy0uNTIxNjA2NCwwLS45NDQ5NDYzLS41NDExOTg3LS45NDQ5NDYzLTEuMjA5NDExNnYtMS4xODk2OTczYy4wMDY1MzA4LS42MzI5MzQ2LS4xNzkwNzcxLTEuMjUyOTkwNy0uNTMyNDA5Ny0xLjc3ODEzNzJsLS40NjE0ODY4LS42NjAyNzgzLjQ2MTQ4NjgtLjY2MDIxNzNjLjM1MzIxMDQtLjUyNTIwNzUuNTM4NzU3My0xLjE0NTI2MzcuNTMyMTA0NS0xLjc3ODEzNzJ2LTEuMTg5NzU4M2MwLS42NjgxNTE5LjQyMzY0NS0xLjIwOTM1MDYuOTQ1MjUxNS0xLjIwOTM1MDZoLjk0NDAzMDhjMS41NDU4OTg0LS4wMjg2MjU1LDIuODIzNzkxNSwxLjE5ODM2NDMsMi44NTc5MTAyLDIuNzQ0MTQwNi0uMDAyMzE5My43MzE4MTE1LS4zMDM2NDk5LDEuNDMwODQ3Mi0uODM0MTA2NCwxLjkzNDk5NzYuNzYwMTMxOC40OTc4MDI3LDEuMjIwNTIsMS4zNDMwNzg2LDEuMjI2Mzc5NCwyLjI1MTY0NzktLjAzNDExODcsMS41NDU3NzY0LTEuMzEyMDExNywyLjc3MjgyNzEtMi44NTc5MTAyLDIuNzQ0MjAxN1oiLz48L3N2Zz4=',
					59
				);
				
				
				add_action($menuHook, function() {
					remove_submenu_page('berrysecure', 'berrysecure');
					if ( apply_filters( 'google_invre_admin_menu_external_links', true ) ) {
						$docsLabel = __('Documentation', 'invisible-recaptcha');
						add_submenu_page(
							'berrysecure',
							$docsLabel,
							$docsLabel,
							'manage_options',
							'https://berrypress.com/docs/',
							''
						);
					}
				}, 999);
				
				add_action('admin_footer', function() {
					echo('<script>(function(l) {l && (l.target=\'_blank\');})(document.querySelector(\'#toplevel_page_berrysecure > ul a[href^="https://berrypress.com/"]\'));</script>');
				});
			}
		}, 1);
	}
	
	public static function should_show_friday_notice() {
		$current_date = current_time('Y-m-d');
		$black_friday_start = '2026-11-19'; // Black Friday start date
		$black_friday_end = '2026-11-30';   // End date
		return $current_date >= $black_friday_start && $current_date <= $black_friday_end;
	}

	/**
	 * Check if we're in Black Friday promotional period and return appropriate notice
	 *
	 * @param string $product_url URL to the product page
	 * @param string $product_name Name of the product (optional)
	 * @return string HTML for the promotional notice or empty string
	 */
	public static function get_black_friday_notice() {
		if ( self::should_show_friday_notice() ) {
			return sprintf(
				'<div class="berrypress-top-bar berrypress-top-bar-promo"><h2><span class="berrypress-fw-bold">%1$s</span> %2$s <a target="_blank" class="berrypress-btn berrypress-btn-secondary" href="%3$s">%4$s<i class="berrypress-icon-filled berrypress-icon-keyboard_double_arrow_right"></i></a></h2></div>',
				esc_html__( 'Our Black Friday sale is live!', 'invisible-recaptcha' ),
				esc_html__( 'Get discounts on all BerryPress products!', 'invisible-recaptcha' ),
				'https://berrypress.com/shop/',
				esc_html__( 'Shop Now', 'invisible-recaptcha' )
			);
		}

		
		return '';
	}
	
	function render() {
		$this->header();
		if (!apply_filters('berrypress_admin_page_replace_body', false, $this)) {
			$this->body();
		}
		$this->footer();
	}

	abstract function getNav();

	abstract function getLogoUrl();

	abstract function getProductUrl();

	abstract function getHeaderText();

	abstract function getAboveHeaderHtml();

function header() {

	$nav                  = $this->getNav();
	$logo                 = $this->getLogoUrl();
	$product_url          = $this->getProductUrl();
	$header_text          = $this->getHeaderText();
	$display_above_header = $this->getAboveHeaderHtml();
	// Separate dismissal cookies for the Black Friday bar and the default upgrade bar.
	$top_bar_cookie       = self::should_show_friday_notice() ? 'google_invre_top_bar_dismissed_bf' : 'google_invre_top_bar_dismissed';
	$top_bar_dismissed    = isset( $_COOKIE[ $top_bar_cookie ] )
		&& '1' === sanitize_text_field( wp_unslash( $_COOKIE[ $top_bar_cookie ] ) );

	?>
    <div class="berrypress-settings-container<?php echo $top_bar_dismissed ? ' berrypress-top-bar-dismissed' : ''; ?>">
		<?php echo(wp_kses_post($display_above_header)); ?>

        <header class="berrypress-header">
            <button id="berrypress-toggle-menu-mobile" class="berrypress-btn berrypress-btn-icon" aria-label="Toggle Sidebar"><i class="berrypress-icon-menu" aria-hidden="true"></i></button>
            <a href="<?php echo esc_url( $product_url ); ?>" target="_blank" class="berrypress-header-left berrypress-btn-reset">
                <img src="<?php
                // phpcs:ignore PluginCheck.CodeAnalysis.ImageFunctions.NonEnqueuedImage
                echo esc_url($logo);
                ?>" alt="<?php esc_attr_e("Logo", "invisible-recaptcha"); ?>">
                <span class="berrypress-logo"><?php echo esc_html( $header_text ); ?></span>
            </a>
        </header>

        <!--  Sidebar + Content -->
        <div class="berrypress-main">
            <!-- Sidebar -->
            <?php
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- non-persistent use of page slug for cookie
            $page_slug = isset( $_GET['page'] ) ? sanitize_key( $_GET['page'] ) : '';
            $cookie_name = $page_slug ? 'berrypress_sidebar_collapsed_' . $page_slug : '';
            $sidebar_collapsed = $cookie_name && isset( $_COOKIE[ $cookie_name ] ) && $_COOKIE[ $cookie_name ] === '1';
            ?>
            <aside id="berrypress-sidebar" class="berrypress-sidebar<?php echo $sidebar_collapsed ? ' collapsed' : ''; ?>">
                <div class="berrypress-sidebar-header">
                    <h2><?php esc_html_e( 'Menu', 'invisible-recaptcha' ); ?></h2>
                    <button class="berrypress-toggle-sidebar berrypress-btn berrypress-btn-icon" aria-label="Toggle Sidebar"><i class="berrypress-icon-first_page" aria-hidden="true"></i></button>
                </div>

                <ul class="berrypress-menu">
                    <?php foreach ($nav as $navItem) { ?>
                        <li <?php if ($navItem['active'] ?? false) { ?> class="active"<?php } ?>>
                            <a href="<?php echo(esc_url($navItem['link'])); ?>"
	                            <?php if (!empty($navItem['link_id'])) : ?>  id="<?php echo esc_attr($navItem['link_id']); ?>" <?php endif; ?>>
                                <i class="<?php echo(esc_attr($navItem['icon'])); ?>"></i>
					            <?php echo(esc_html($navItem['title'])); ?>
					            <?php if (!empty($navItem['label'])) : ?>
					            <span class="berrypress-nav-label"><?php echo esc_html($navItem['label']); ?></span>
					            <?php endif; ?>
                            </a></li>
		            <?php } ?>
                </ul>

                <?php if ($this->showExternalLinks) { ?>
				<ul class="berrypress-menu">
                    <li><h3><?php esc_html_e( 'External Links', 'invisible-recaptcha' ); ?></h3></li>

                    <li><a href="https://berrypress.com/" target="_blank"><i class="berrypress-icon-home"></i><?php esc_html_e( 'BerryPress Website', 'invisible-recaptcha' ); ?></a></li>
                    <li><a href="https://wordpress.org/support/plugin/invisible-recaptcha/reviews/" target="_blank"><i class="berrypress-icon-star"></i><?php esc_html_e( 'Leave a Review', 'invisible-recaptcha' ); ?></a></li>
                    <li><a href="https://berrypress.com/docs/invisible-recaptcha/" target="_blank"><i class="berrypress-icon-library_books"></i><?php esc_html_e( 'Documentation', 'invisible-recaptcha' ); ?></a></li>
                    <li><a href="https://wordpress.org/support/plugin/invisible-recaptcha/" target="_blank"><i class="berrypress-icon-help"></i><?php esc_html_e( 'Support', 'invisible-recaptcha' ); ?></a></li>
                </ul>
				<?php } ?>

            </aside>

            <!-- Main -->
            <main id="berrypress-content" class="berrypress-content">
<?php
	}

	function footer() {
?>
            </main>

     </div>
</div>
<?php
	}
	
	abstract function body();
	
}

