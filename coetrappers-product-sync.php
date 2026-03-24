<?php
/**
 * Plugin Name: Coetrappers Product Sync
 * Description: Starter plugin for importing external product data into WooCommerce.
 * Version: 0.1.0
 * Author: Coetrappers
 * License: GPL-2.0-or-later
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Text Domain: coetrappers-product-sync
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'COETRAPPERS_PRODUCT_SYNC_VERSION', '0.1.0' );
define( 'COETRAPPERS_PRODUCT_SYNC_FILE', __FILE__ );
define( 'COETRAPPERS_PRODUCT_SYNC_PATH', plugin_dir_path( __FILE__ ) );
define( 'COETRAPPERS_PRODUCT_SYNC_URL', plugin_dir_url( __FILE__ ) );

require_once COETRAPPERS_PRODUCT_SYNC_PATH . 'includes/class-coetrappers-product-sync.php';

function coetrappers_product_sync_bootstrap() {
	$plugin = new \Coetrappers\CoetrappersProductSync\CoetrappersProductSyncPlugin();
	$plugin->boot();
}

coetrappers_product_sync_bootstrap();
