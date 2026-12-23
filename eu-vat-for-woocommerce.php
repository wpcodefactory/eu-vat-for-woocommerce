<?php
/**
 * Plugin Name: EU/UK VAT Validation Manager for WooCommerce
 * Plugin URI: https://wpfactory.com/item/eu-vat-for-woocommerce/
 * Description: Manage EU VAT in WooCommerce. Beautifully.
 * Version: 4.8.4
 * Author: WPFactory
 * Author URI: https://wpfactory.com/
 * Requires PHP: 7.4
 * Requires at least: 6.1
 * Text Domain: eu-vat-for-woocommerce
 * Domain Path: /langs
 * WC tested up to: 11.4
 * Requires Plugins: woocommerce
 * License: GNU General Public License v3.0
 * License URI: http://www.gnu.org/licenses/gpl-3.0.html
 *
 * @package WPFactory\WC_EU_VAT
 */

defined( 'ABSPATH' ) || exit;

if ( 'eu-vat-for-woocommerce.php' === basename( __FILE__ ) ) {
	/**
	 * Check if Pro plugin version is activated.
	 *
	 * @version 4.7.0
	 * @since   3.2.0
	 */
	$plugin = 'eu-vat-for-woocommerce-pro/eu-vat-for-woocommerce-pro.php';
	if (
		in_array( $plugin, (array) get_option( 'active_plugins', array() ), true ) ||
		(
			is_multisite() &&
			array_key_exists( $plugin, (array) get_site_option( 'active_sitewide_plugins', array() ) )
		)
	) {
		defined( 'WPFACTORY_WC_EU_VAT_FILE_FREE' ) || define( 'WPFACTORY_WC_EU_VAT_FILE_FREE', __FILE__ );
		return;
	}
}

/**
 * Plugin version.
 */
defined( 'WPFACTORY_WC_EU_VAT_VERSION' ) || define( 'WPFACTORY_WC_EU_VAT_VERSION', '4.8.4' );

/**
 * Plugin file.
 */
defined( 'WPFACTORY_WC_EU_VAT_FILE' ) || define( 'WPFACTORY_WC_EU_VAT_FILE', __FILE__ );

/**
 * Require main plugin class.
 */
require_once plugin_dir_path( __FILE__ ) . 'includes/class-wpfactory-wc-eu-vat.php';

if ( ! function_exists( 'wpfactory_wc_eu_vat' ) ) {
	/**
	 * Returns the main instance of WPFactory_WC_EU_VAT to prevent the need to use globals.
	 *
	 * @version 4.7.0
	 * @since   1.0.0
	 *
	 * @return  WPFactory_WC_EU_VAT
	 */
	function wpfactory_wc_eu_vat() {
		return WPFactory_WC_EU_VAT::instance();
	}
}

/**
 * Initialize the plugin.
 *
 * @version 4.7.0
 */
add_action( 'plugins_loaded', 'wpfactory_wc_eu_vat' );

/**
 * Load block.
 *
 * @version 4.7.0
 * @since   3.1.5
 */
require_once plugin_dir_path( __FILE__ ) . 'includes/blocks/wpfactory-wc-eu-vat-blocks-initialize.php';
