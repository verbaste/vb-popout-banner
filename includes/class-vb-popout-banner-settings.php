<?php
/**
 * Plugin settings management class.
 *
 * PHP version 7.4
 *
 * Provides default settings, option registration and sanitization for the
 * popout banner configuration.
 *
 * @category WordPress_Plugin
 * @package  VB_Popout_Banner
 * @author   VerBaste <contact@verbaste.com>
 * @license  https://www.gnu.org/licenses/gpl-2.0.html GPL-2.0-or-later
 * @link     https://verbaste.com
 * @since    0.1.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Manages plugin settings.
 *
 * Registers the settings option, provides default values and sanitizes
 * saved data before it is stored in the database.
 */
final class VBPopoutBannerSettings {

	/**
	 * Plugin option name.
	 */
	private const OPTION_NAME = 'vb_popout_banner_settings';

	/**
	 * Register settings hooks.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
	}

	/**
	 * Return plugin option name.
	 *
	 * @return string
	 */
	public static function get_option_name(): string {
		return self::OPTION_NAME;
	}

	/**
	 * Add default settings on first activation.
	 *
	 * @return void
	 */
	public static function maybe_add_default_options(): void {
		$settings = get_option( self::OPTION_NAME );

		if ( false !== $settings ) {
			return;
		}

		add_option( self::OPTION_NAME, self::get_defaults(), '', false );
	}

	/**
	 * Register plugin settings.
	 *
	 * @return void
	 */
	public static function register_settings(): void {
		register_setting(
			'vb_popout_banner_settings_group',
			self::OPTION_NAME,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
				'default'           => self::get_defaults(),
			)
		);
	}

	/**
	 * Return default settings.
	 *
	 * @return array<string, mixed>
	 */
	public static function get_defaults(): array {
		return array(
			'enabled'           => 0,
			'desktop_image_id'  => 0,
			'desktop_image_url' => '',
			'mobile_image_id'   => 0,
			'mobile_image_url'  => '',
			'link_url'          => '',
			'link_target'       => '_self',
			'position'          => 'bottom-right',
			'delay_seconds'     => 3,
			'dismiss_days'      => 0,
		);
	}

	/**
	 * Return sanitized plugin settings merged with defaults.
	 *
	 * @return array<string, mixed>
	 */
	public static function get_settings(): array {
		$settings = get_option( self::OPTION_NAME, array() );

		if ( ! is_array( $settings ) ) {
			$settings = array();
		}

		return wp_parse_args( $settings, self::get_defaults() );
	}

	/**
	 * Sanitize submitted settings.
	 *
	 * @param  mixed $input Raw settings input.
	 * @return array<string, mixed>
	 */
	public static function sanitize_settings( $input ): array {
		$input = is_array( $input ) ? $input : array();

		$settings = self::get_defaults();

		$settings['enabled'] = isset( $input['enabled'] ) ? 1 : 0;

		$settings['desktop_image_id'] = isset( $input['desktop_image_id'] ) ? absint( $input['desktop_image_id'] ) : 0;
		$settings['mobile_image_id']  = isset( $input['mobile_image_id'] ) ? absint( $input['mobile_image_id'] ) : 0;

		$settings['desktop_image_url'] = isset( $input['desktop_image_url'] ) ? esc_url_raw( (string) $input['desktop_image_url'] ) : '';
		$settings['mobile_image_url']  = isset( $input['mobile_image_url'] ) ? esc_url_raw( (string) $input['mobile_image_url'] ) : '';

		$settings['link_url']    = isset( $input['link_url'] ) ? esc_url_raw( (string) $input['link_url'] ) : '';
		$settings['link_target'] = isset( $input['link_target'] ) ? self::sanitize_link_target( (string) $input['link_target'] ) : '_self';

		$settings['position'] = isset( $input['position'] ) ? self::sanitize_position( (string) $input['position'] ) : 'bottom-right';

		$settings['delay_seconds'] = isset( $input['delay_seconds'] ) ? absint( $input['delay_seconds'] ) : 3;
		$settings['dismiss_days']  = isset( $input['dismiss_days'] ) ? absint( $input['dismiss_days'] ) : 0;

		if ( $settings['delay_seconds'] > 60 ) {
			$settings['delay_seconds'] = 60;
		}

		if ( $settings['dismiss_days'] > 365 ) {
			$settings['dismiss_days'] = 365;
		}

		return $settings;
	}

	/**
	 * Sanitize link target value.
	 *
	 * @param  string $target Raw link target.
	 * @return string
	 */
	private static function sanitize_link_target( string $target ): string {
		$allowed = array( '_self', '_blank' );

		if ( in_array( $target, $allowed, true ) ) {
			return $target;
		}

		return '_self';
	}

	/**
	 * Sanitize banner position value.
	 *
	 * @param  string $position Raw position.
	 * @return string
	 */
	private static function sanitize_position( string $position ): string {
		$allowed = array(
			'top-left',
			'top-right',
			'top-center',
			'bottom-left',
			'bottom-right',
			'bottom-center',
			'center',
		);

		if ( in_array( $position, $allowed, true ) ) {
			return $position;
		}

		return 'bottom-right';
	}
}
