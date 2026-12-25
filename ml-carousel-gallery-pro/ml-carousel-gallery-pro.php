<?php
/**
 * Plugin Name: ML Carousel Gallery Pro
 * Plugin URI: https://mlopesdesign.com/
 * Description: Carousel horizontal de galerias do ML Gallery Pro com autoplay, swipe mobile e links nativos de album/galeria.
 * Version: 1.12.0
 * Author: Mlopesdesign
 * Author URI: https://mlopesdesign.com/
 * Text Domain: ml-carousel-gallery-pro
 * Requires at least: 6.0
 * Requires PHP: 8.1
 * Update URI: https://github.com/mlopesdesign/ml-carousel-gallery-pro-releases
 *
 * @package MLCarouselGalleryPro
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MLCGP_VERSION', '1.12.0' );
define( 'MLCGP_FILE', __FILE__ );
define( 'MLCGP_DIR', plugin_dir_path( __FILE__ ) );
define( 'MLCGP_URL', plugin_dir_url( __FILE__ ) );
define( 'MLCGP_OPTION_KEY', 'mlcgp_settings' );

require_once MLCGP_DIR . 'includes/Admin/Helpers.php';
require_once MLCGP_DIR . 'includes/ml-comum/carregar.php';
require_once MLCGP_DIR . 'includes/Admin/License.php';
require_once MLCGP_DIR . 'includes/Admin/Settings.php';
require_once MLCGP_DIR . 'includes/Admin/AdminUI.php';
require_once MLCGP_DIR . 'includes/Core/Plugin.php';
require_once MLCGP_DIR . 'includes/Frontend/Carousel.php';



register_activation_hook(
	__FILE__,
	static function () {
		delete_site_transient( 'update_plugins' );
		delete_site_transient( 'ml_atu_ml_carousel_gallery_pro' );
	}
);

// 1.11.0: ao desativar, para a renovação diária da licença (o estado salvo é mantido).
register_deactivation_hook(
	__FILE__,
	static function () {
		wp_clear_scheduled_hook( 'mllc_ml_carousel_gallery_pro_refresh' );
	}
);

if ( is_admin() || wp_doing_cron() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
	new ML_Comum_Atualizador( __FILE__, array( 'testado' => '7.2' ) );
}

add_action(
	'plugins_loaded',
	static function () {
		\MLCarouselGalleryPro\Core\Plugin::instance()->boot();
	}
);
