<?php
/**
 * Main plugin bootstrap class.
 *
 * PHP version 7.4
 *
 * Coordinates plugin initialization, activation and deactivation hooks.
 * Keeps the plugin lightweight by loading only the required core classes.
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
 * Coordinates the main plugin lifecycle.
 *
 * Initializes settings, admin, asset and frontend components.
 * Provides activation and deactivation callbacks while keeping the
 * plugin bootstrap small and dependency-free.
 */
final class VBPopoutBannerPlugin {

	/**
	 * Initialize plugin hooks.
	 *
	 * @return void
	 */
	public static function init(): void {
		VBPopoutBannerSettings::init();
		VBPopoutBannerAdmin::init();
		VBPopoutBannerAssets::init();
		VBPopoutBannerFrontend::init();
	}

	/**
	 * Plugin activation callback.
	 *
	 * @return void
	 */
	public static function activate(): void {
		VBPopoutBannerSettings::maybe_add_default_options();
	}

	/**
	 * Plugin deactivation callback.
	 *
	 * @return void
	 */
	public static function deactivate(): void {
		// Keep settings after deactivation.
	}
}
