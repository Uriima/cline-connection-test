<?php
/**
 * Plugin Name: CookOnline Core
 * Description: Backend data and admin management tools for the CookOnline by Tafid marketplace.
 * Version: 1.0.0
 * Text Domain: cookonline-core
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
define( 'COOKONLINE_CORE_VERSION', '1.0.0' );
define( 'COOKONLINE_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'COOKONLINE_CORE_URL', plugin_dir_url( __FILE__ ) );
foreach ( array( 'markets', 'products', 'seed-data', 'settings', 'bulk-import', 'users', 'admin', 'activator' ) as $file ) {
	require_once COOKONLINE_CORE_PATH . 'includes/class-cookonline-' . $file . '.php';
}
function cookonline_core_boot() {
	CookOnline_Markets::init(); CookOnline_Products::init(); CookOnline_Settings::init(); CookOnline_Bulk_Import::init(); CookOnline_Users::init(); CookOnline_Admin::init();
	add_action( 'rest_api_init', 'cookonline_core_register_rest_routes' );
}
add_action( 'plugins_loaded', 'cookonline_core_boot' );
register_activation_hook( __FILE__, array( 'CookOnline_Activator', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'CookOnline_Activator', 'deactivate' ) );
function cookonline_core_normalize_city( $city ) { return ucwords( str_replace( '-', ' ', sanitize_title( $city ) ) ); }
function cookonline_core_get_active_markets( $city ) { return CookOnline_Markets::query( cookonline_core_normalize_city( $city ), true ); }
function cookonline_core_get_market_by_code( $city, $market_code ) { return CookOnline_Markets::by_code( cookonline_core_normalize_city( $city ), sanitize_key( $market_code ) ); }
function cookonline_core_get_active_products( $city, $market_code, $args = array() ) { return CookOnline_Products::query( cookonline_core_normalize_city( $city ), sanitize_key( $market_code ), $args ); }
function cookonline_core_get_categories( $city, $market_code ) { return CookOnline_Products::categories( cookonline_core_normalize_city( $city ), sanitize_key( $market_code ) ); }
function cookonline_core_get_settings() { return CookOnline_Settings::frontend(); }
function cookonline_core_generate_customer_id( $user_id ) { return gmdate( 'Y' ) . str_pad( (string) absint( $user_id ), 6, '0', STR_PAD_LEFT ); }
function cookonline_core_register_rest_routes() {
	register_rest_route( 'cookonline/v1', '/markets', array( 'methods' => 'GET', 'permission_callback' => '__return_true', 'callback' => function( $request ) { return rest_ensure_response( cookonline_core_get_active_markets( $request->get_param( 'city' ) ?: 'Port Harcourt' ) ); } ) );
	register_rest_route( 'cookonline/v1', '/products', array( 'methods' => 'GET', 'permission_callback' => '__return_true', 'callback' => function( $request ) { return rest_ensure_response( cookonline_core_get_active_products( $request->get_param( 'city' ) ?: 'Port Harcourt', $request->get_param( 'market' ) ?: '' ) ); } ) );
}
