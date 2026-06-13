<?php
/**
 * Plugin Name:       VB Popout Banner
 * Description:       Lightweight popout banner plugin for WordPress.
 * Version:           0.1.0
 * Requires at least: 6.0
 * Tested up to:      7.0
 * Requires PHP:      7.4
 * Author:            VerBaste
 * Author URI:        https://verbaste.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       vb-popout-banner
 * Domain Path:       /languages
 *
 * @package VB_Popout_Banner
 */

defined('ABSPATH') || exit;

define('VB_POPOUT_BANNER_VERSION', '0.1.0');
define('VB_POPOUT_BANNER_PLUGIN_FILE', __FILE__);
define('VB_POPOUT_BANNER_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('VB_POPOUT_BANNER_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once VB_POPOUT_BANNER_PLUGIN_DIR . 'includes/class-vb-popout-banner-plugin.php';
require_once VB_POPOUT_BANNER_PLUGIN_DIR . 'includes/class-vb-popout-banner-settings.php';
require_once VB_POPOUT_BANNER_PLUGIN_DIR . 'includes/class-vb-popout-banner-admin.php';
require_once VB_POPOUT_BANNER_PLUGIN_DIR . 'includes/class-vb-popout-banner-assets.php';
require_once VB_POPOUT_BANNER_PLUGIN_DIR . 'includes/class-vb-popout-banner-frontend.php';

register_activation_hook(__FILE__, array( 'VBPopoutBannerPlugin', 'activate' ));
register_deactivation_hook(__FILE__, array( 'VBPopoutBannerPlugin', 'deactivate' ));

add_action('plugins_loaded', array( 'VBPopoutBannerPlugin', 'init' ));
