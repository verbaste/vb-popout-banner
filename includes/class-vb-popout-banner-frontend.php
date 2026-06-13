<?php
/**
 * Frontend banner rendering class.
 *
 * PHP version 7.4
 *
 * Renders the configured popout banner on the frontend when the plugin
 * is enabled and at least one banner image is available.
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
 * Renders the frontend popout banner.
 *
 * Outputs lightweight HTML in the site footer and passes display behavior
 * data to the frontend script through data attributes.
 */
final class VBPopoutBannerFrontend {

	/**
	 * Initialize frontend hooks.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_action( 'wp_footer', array( __CLASS__, 'render_banner' ) );
	}

	/**
	 * Render banner HTML.
	 *
	 * @return void
	 */
	public static function render_banner(): void {
		$settings = VBPopoutBannerSettings::get_settings();

		if ( ! self::should_render( $settings ) ) {
			return;
		}

		$position      = (string) $settings['position'];
		$delay_seconds = (int) $settings['delay_seconds'];
		$dismiss_days  = (int) $settings['dismiss_days'];

		$desktop_image_url = (string) $settings['desktop_image_url'];
		$mobile_image_url  = (string) $settings['mobile_image_url'];

		$link_url    = (string) $settings['link_url'];
		$link_target = (string) $settings['link_target'];

		$classes = array(
			'vb-popout-banner',
			'vb-popout-banner-position-' . sanitize_html_class( $position ),
		);
		?>
		<div
			class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"
			data-vb-popout-banner
			data-vb-popout-delay="<?php echo esc_attr( (string) $delay_seconds ); ?>"
			data-vb-popout-dismiss-days="<?php echo esc_attr( (string) $dismiss_days ); ?>"
			hidden
		>
			<button
				type="button"
				class="vb-popout-banner-close"
				aria-label="<?php echo esc_attr__( 'Close banner', 'vb-popout-banner' ); ?>"
				data-vb-popout-close
			>
				<span aria-hidden="true">&times;</span>
			</button>

			<?php if ( '' !== $link_url ) : ?>
				<a
					class="vb-popout-banner-link"
					href="<?php echo esc_url( $link_url ); ?>"
					target="<?php echo esc_attr( $link_target ); ?>"
					<?php echo '_blank' === $link_target ? 'rel="noopener noreferrer"' : ''; ?>
					aria-label="<?php echo esc_attr__( 'Open banner link', 'vb-popout-banner' ); ?>"
				>
					<?php self::render_picture( $desktop_image_url, $mobile_image_url ); ?>
				</a>
			<?php else : ?>
				<div class="vb-popout-banner-media">
					<?php self::render_picture( $desktop_image_url, $mobile_image_url ); ?>
				</div>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Determine whether the banner should be rendered.
	 *
	 * @param array<string, mixed> $settings Plugin settings.
	 * @return bool
	 */
	private static function should_render( array $settings ): bool {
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

	/**
	 * Render responsive banner image markup.
	 *
	 * @param string $desktop_image_url Desktop image URL.
	 * @param string $mobile_image_url  Mobile image URL.
	 * @return void
	 */
	private static function render_picture( string $desktop_image_url, string $mobile_image_url ): void {
		$fallback_image_url = '' !== $desktop_image_url ? $desktop_image_url : $mobile_image_url;

		if ( '' === $fallback_image_url ) {
			return;
		}
		?>
		<picture class="vb-popout-banner-picture">
			<?php if ( '' !== $mobile_image_url ) : ?>
				<source
					media="(max-width: 600px)"
					srcset="<?php echo esc_url( $mobile_image_url ); ?>"
				/>
			<?php endif; ?>

			<img
				class="vb-popout-banner-image"
				src="<?php echo esc_url( $fallback_image_url ); ?>"
				alt=""
				loading="lazy"
			/>
		</picture>
		<?php
	}
}
