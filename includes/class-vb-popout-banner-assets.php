<?php
/**
 * Plugin assets management class.
 *
 * PHP version 7.4
 *
 * Registers and enqueues admin and frontend assets only where they are
 * needed by the VB Popout Banner plugin.
 *
 * @category WordPress_Plugin
 * @package  VB_Popout_Banner
 * @author   VerBaste <contact@verbaste.com>
 * @license  https://www.gnu.org/licenses/gpl-2.0.html GPL-2.0-or-later
 * @link     https://verbaste.com
 * @since    1.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Manages plugin styles and scripts.
 *
 * Enqueues admin assets only on the plugin settings page and frontend
 * assets only when the banner is enabled and has at least one image.
 */
final class VBPopoutBannerAssets {

	/**
	 * Admin style handle.
	 */
	private const ADMIN_STYLE_HANDLE = 'vb-popout-banner-admin';

	/**
	 * Admin script handle.
	 */
	private const ADMIN_SCRIPT_HANDLE = 'vb-popout-banner-admin';

	/**
	 * Frontend style handle.
	 */
	private const FRONT_STYLE_HANDLE = 'vb-popout-banner-front';

	/**
	 * Frontend script handle.
	 */
	private const FRONT_SCRIPT_HANDLE = 'vb-popout-banner-front';

	/**
	 * Initialize asset hooks.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_admin_assets' ) );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_frontend_assets' ) );
	}

	/**
	 * Enqueue admin assets on the plugin settings page.
	 *
	 * @param string $hook_suffix Current admin page hook suffix.
	 * @return void
	 */
	public static function enqueue_admin_assets( string $hook_suffix ): void {
		$expected_hook = 'toplevel_page_' . VBPopoutBannerAdmin::get_page_slug();

		if ( $expected_hook !== $hook_suffix ) {
			return;
		}

		wp_enqueue_media();

		wp_enqueue_style(
			self::ADMIN_STYLE_HANDLE,
			VB_POPOUT_BANNER_PLUGIN_URL . 'assets/css/admin.css',
			array(),
			VB_POPOUT_BANNER_VERSION
		);

		wp_enqueue_script(
			self::ADMIN_SCRIPT_HANDLE,
			VB_POPOUT_BANNER_PLUGIN_URL . 'assets/js/admin.js',
			array(),
			VB_POPOUT_BANNER_VERSION,
			true
		);

		wp_localize_script(
			self::ADMIN_SCRIPT_HANDLE,
			'vbPopoutBannerAdmin',
			array(
				'mediaFrameTitle'  => esc_html__( 'Select banner image', 'vb-popout-banner' ),
				'mediaFrameButton' => esc_html__( 'Use this image', 'vb-popout-banner' ),
			)
		);
	}

	/**
	 * Enqueue frontend assets when the banner can be displayed.
	 *
	 * @return void
	 */
	public static function enqueue_frontend_assets(): void {
		if ( ! self::should_enqueue_frontend_assets() ) {
			return;
		}

		wp_enqueue_style(
			self::FRONT_STYLE_HANDLE,
			VB_POPOUT_BANNER_PLUGIN_URL . 'assets/css/front.css',
			array(),
			VB_POPOUT_BANNER_VERSION
		);

		wp_enqueue_script(
			self::FRONT_SCRIPT_HANDLE,
			VB_POPOUT_BANNER_PLUGIN_URL . 'assets/js/front.js',
			array(),
			VB_POPOUT_BANNER_VERSION,
			true
		);
	}

	/**
	 * Determine whether frontend assets should be enqueued.
	 *
	 * @return bool
	 */
	private static function should_enqueue_frontend_assets(): bool {
		$settings = VBPopoutBannerSettings::get_settings();

		if ( 1 !== (int) $settings['enabled'] ) {
			return false;
		}

		if ( '' !== (string) $settings['desktop_image_url'] ) {
			return true;
		}

		if ( '' !== (string) $settings['mobile_image_url'] ) {
			return true;
		}

		return false;
	}
}
