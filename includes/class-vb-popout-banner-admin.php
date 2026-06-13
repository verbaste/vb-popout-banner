<?php
/**
 * Admin settings page class.
 *
 * PHP version 7.4
 *
 * Registers and renders the lightweight WordPress admin settings page
 * for configuring the popout banner.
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
 * Renders the plugin admin settings page.
 *
 * Registers the WordPress admin menu entry and outputs a simple settings
 * form using the Settings API and project settings model.
 */
final class VBPopoutBannerAdmin {

	/**
	 * Settings page slug.
	 */
	private const PAGE_SLUG = 'vb-popout-banner';

	/**
	 * Initialize admin hooks.
	 *
	 * @return void
	 */
	public static function init(): void {
		add_action( 'admin_menu', array( __CLASS__, 'register_menu_page' ) );
	}

	/**
	 * Return admin page slug.
	 *
	 * @return string
	 */
	public static function get_page_slug(): string {
		return self::PAGE_SLUG;
	}

	/**
	 * Register plugin settings page.
	 *
	 * @return void
	 */
	public static function register_menu_page(): void {
		add_menu_page(
			esc_html__( 'VB Popout Banner', 'vb-popout-banner' ),
			esc_html__( 'VB Popout Banner', 'vb-popout-banner' ),
			'manage_options',
			self::PAGE_SLUG,
			array( __CLASS__, 'render_page' ),
			'dashicons-megaphone',
			66
		);
	}

	/**
	 * Render plugin settings page.
	 *
	 * @return void
	 */
	public static function render_page(): void {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}

		$settings    = VBPopoutBannerSettings::get_settings();
		$option_name = VBPopoutBannerSettings::get_option_name();
		?>
		<div class="wrap vb-popout-banner-admin">
			<h1><?php echo esc_html__( 'VB Popout Banner', 'vb-popout-banner' ); ?></h1>

			<form method="post" action="options.php">
				<?php settings_fields( 'vb_popout_banner_settings_group' ); ?>

				<table class="form-table" role="presentation">
					<tbody>
						<tr>
							<th scope="row">
								<?php echo esc_html__( 'Enable banner', 'vb-popout-banner' ); ?>
							</th>
							<td>
								<label>
									<input
										type="checkbox"
										name="<?php echo esc_attr( $option_name ); ?>[enabled]"
										value="1"
										<?php checked( 1, (int) $settings['enabled'] ); ?>
									/>
									<?php echo esc_html__( 'Display the popout banner on the frontend.', 'vb-popout-banner' ); ?>
								</label>
							</td>
						</tr>

						<?php self::render_media_field( $option_name, $settings, 'desktop' ); ?>
						<?php self::render_media_field( $option_name, $settings, 'mobile' ); ?>

						<tr>
							<th scope="row">
								<label for="vb-popout-banner-link-url">
									<?php echo esc_html__( 'Link URL', 'vb-popout-banner' ); ?>
								</label>
							</th>
							<td>
								<input
									id="vb-popout-banner-link-url"
									class="regular-text"
									type="url"
									name="<?php echo esc_attr( $option_name ); ?>[link_url]"
									value="<?php echo esc_attr( (string) $settings['link_url'] ); ?>"
									placeholder="https://"
								/>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="vb-popout-banner-link-target">
									<?php echo esc_html__( 'Link target', 'vb-popout-banner' ); ?>
								</label>
							</th>
							<td>
								<select
									id="vb-popout-banner-link-target"
									name="<?php echo esc_attr( $option_name ); ?>[link_target]"
								>
									<option value="_self" <?php selected( '_self', (string) $settings['link_target'] ); ?>>
										<?php echo esc_html__( 'Same tab', 'vb-popout-banner' ); ?>
									</option>
									<option value="_blank" <?php selected( '_blank', (string) $settings['link_target'] ); ?>>
										<?php echo esc_html__( 'New tab', 'vb-popout-banner' ); ?>
									</option>
								</select>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="vb-popout-banner-position">
									<?php echo esc_html__( 'Position', 'vb-popout-banner' ); ?>
								</label>
							</th>
							<td>
								<select
									id="vb-popout-banner-position"
									name="<?php echo esc_attr( $option_name ); ?>[position]"
								>
									<option value="top-left" <?php selected( 'top-left', (string) $settings['position'] ); ?>>
										<?php echo esc_html__( 'Top left', 'vb-popout-banner' ); ?>
									</option>
									<option value="top-right" <?php selected( 'top-right', (string) $settings['position'] ); ?>>
										<?php echo esc_html__( 'Top right', 'vb-popout-banner' ); ?>
									</option>
									<option value="top-center" <?php selected( 'top-center', (string) $settings['position'] ); ?>>
										<?php echo esc_html__( 'Top center', 'vb-popout-banner' ); ?>
									</option>
									<option value="bottom-left" <?php selected( 'bottom-left', (string) $settings['position'] ); ?>>
										<?php echo esc_html__( 'Bottom left', 'vb-popout-banner' ); ?>
									</option>
									<option value="bottom-right" <?php selected( 'bottom-right', (string) $settings['position'] ); ?>>
										<?php echo esc_html__( 'Bottom right', 'vb-popout-banner' ); ?>
									</option>
									<option value="bottom-center" <?php selected( 'bottom-center', (string) $settings['position'] ); ?>>
										<?php echo esc_html__( 'Bottom center', 'vb-popout-banner' ); ?>
									</option>
									<option value="center" <?php selected( 'center', (string) $settings['position'] ); ?>>
										<?php echo esc_html__( 'Center large banner', 'vb-popout-banner' ); ?>
									</option>
								</select>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="vb-popout-banner-delay-seconds">
									<?php echo esc_html__( 'Display delay', 'vb-popout-banner' ); ?>
								</label>
							</th>
							<td>
								<input
									id="vb-popout-banner-delay-seconds"
									class="small-text"
									type="number"
									min="0"
									max="60"
									step="1"
									name="<?php echo esc_attr( $option_name ); ?>[delay_seconds]"
									value="<?php echo esc_attr( (string) $settings['delay_seconds'] ); ?>"
								/>
								<p class="description">
									<?php echo esc_html__( 'Number of seconds before the banner appears. Use 0 to show immediately.', 'vb-popout-banner' ); ?>
								</p>
							</td>
						</tr>

						<tr>
							<th scope="row">
								<label for="vb-popout-banner-dismiss-days">
									<?php echo esc_html__( 'Dismiss duration', 'vb-popout-banner' ); ?>
								</label>
							</th>
							<td>
								<input
									id="vb-popout-banner-dismiss-days"
									class="small-text"
									type="number"
									min="0"
									max="365"
									step="1"
									name="<?php echo esc_attr( $option_name ); ?>[dismiss_days]"
									value="<?php echo esc_attr( (string) $settings['dismiss_days'] ); ?>"
								/>
								<p class="description">
									<?php echo esc_html__( 'Number of days before a closed banner can appear again. Use 0 to show it again in a new browser session.', 'vb-popout-banner' ); ?>
								</p>
							</td>
						</tr>
					</tbody>
				</table>

				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}

	/**
	 * Render a media field.
	 *
	 * @param string               $option_name Plugin option name.
	 * @param array<string, mixed> $settings    Current plugin settings.
	 * @param string               $type        Media field type.
	 * @return void
	 */
	private static function render_media_field( string $option_name, array $settings, string $type ): void {
		$image_id_key  = $type . '_image_id';
		$image_url_key = $type . '_image_url';

		$image_id  = isset( $settings[ $image_id_key ] ) ? (int) $settings[ $image_id_key ] : 0;
		$image_url = isset( $settings[ $image_url_key ] ) ? (string) $settings[ $image_url_key ] : '';

		$field_label = self::get_media_field_label( $type );
		$field_id    = 'vb-popout-banner-' . $type . '-image';
		?>
		<tr>
			<th scope="row">
				<?php echo esc_html( $field_label ); ?>
			</th>
			<td>
				<div class="vb-popout-banner-media-field" data-vb-popout-media-field>
					<input
						type="hidden"
						name="<?php echo esc_attr( $option_name ); ?>[<?php echo esc_attr( $image_id_key ); ?>]"
						value="<?php echo esc_attr( (string) $image_id ); ?>"
						data-vb-popout-media-id
					/>
					<input
						id="<?php echo esc_attr( $field_id ); ?>"
						class="regular-text"
						type="url"
						name="<?php echo esc_attr( $option_name ); ?>[<?php echo esc_attr( $image_url_key ); ?>]"
						value="<?php echo esc_attr( $image_url ); ?>"
						data-vb-popout-media-url
					/>

					<button
						type="button"
						class="button"
						data-vb-popout-media-select
					>
						<?php echo esc_html__( 'Select image', 'vb-popout-banner' ); ?>
					</button>

					<button
						type="button"
						class="button"
						data-vb-popout-media-remove
					>
						<?php echo esc_html__( 'Remove', 'vb-popout-banner' ); ?>
					</button>

					<?php if ( '' !== $image_url ) : ?>
						<div class="vb-popout-banner-media-preview">
							<img src="<?php echo esc_url( $image_url ); ?>" alt="" />
						</div>
					<?php endif; ?>
				</div>
			</td>
		</tr>
		<?php
	}

	/**
	 * Return media field label by type.
	 *
	 * @param string $type Media field type.
	 * @return string
	 */
	private static function get_media_field_label( string $type ): string {
		if ( 'mobile' === $type ) {
			return esc_html__( 'Mobile image', 'vb-popout-banner' );
		}

		return esc_html__( 'Desktop image', 'vb-popout-banner' );
	}
}
