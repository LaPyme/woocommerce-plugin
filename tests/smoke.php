<?php
/**
 * Checks the plugin on a real WordPress. Run with `wp eval-file tests/smoke.php`,
 * and again with `--skip-plugins=woocommerce` to check the notice.
 */

require_once ABSPATH . 'wp-admin/includes/plugin.php';

function lapyme_test( $label, $passed ) {
	if ( ! $passed ) {
		WP_CLI::error( $label );
	}
	WP_CLI::log( "ok - $label" );
}

function lapyme_test_output( $callback ) {
	ob_start();
	$callback();
	return ob_get_clean();
}

function lapyme_test_option( $name, $value ) {
	add_filter(
		"pre_option_$name",
		function () use ( $value ) {
			return $value;
		},
		99
	);
}

function lapyme_test_user( $role ) {
	$user       = new WP_User();
	$user->ID   = PHP_INT_MAX;
	$user->caps = array( $role => true );
	$user->get_role_caps();
	$GLOBALS['current_user'] = $user; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
}

$lapyme_requests = array();
add_filter(
	'pre_http_request',
	function ( $response, $args, $url ) use ( &$lapyme_requests ) {
		$lapyme_requests[] = $url;
		return new WP_Error( 'blocked', $url );
	},
	10,
	3
);

lapyme_test_user( 'administrator' );

if ( ! class_exists( 'WooCommerce' ) ) {
	lapyme_wc_add_page();
	lapyme_test( 'no page without WooCommerce', empty( $GLOBALS['submenu']['woocommerce'] ) );
	lapyme_test( 'administrators see the notice', false !== strpos( lapyme_test_output( 'lapyme_wc_missing_woocommerce_notice' ), 'Activá WooCommerce' ) );
	lapyme_test_user( 'subscriber' );
	lapyme_test( 'other users see no notice', '' === lapyme_test_output( 'lapyme_wc_missing_woocommerce_notice' ) );
	return;
}

$lapyme_button = 'href="https://app.lapyme.com.ar/auth/woocommerce-connect?store_url=https%3A%2F%2Ftienda.example%2Fshop"';

lapyme_test_option( 'permalink_structure', '/%postname%/' );
lapyme_test_option( 'home', 'https://tienda.example/shop/' );
$lapyme_page = lapyme_test_output( 'lapyme_wc_render_page' );
lapyme_test( 'the button opens the connect page with the store URL', false !== strpos( $lapyme_page, $lapyme_button ) );
lapyme_test( 'the page loads no external files', ! preg_match( '/<(script|link|img|iframe)\b/', $lapyme_page ) );
lapyme_test( 'no notice with WooCommerce', '' === lapyme_test_output( 'lapyme_wc_missing_woocommerce_notice' ) );

lapyme_test_option( 'home', 'http://tienda.example' );
$lapyme_page = lapyme_test_output( 'lapyme_wc_render_page' );
lapyme_test( 'a store without https sees the reason and no button', false !== strpos( $lapyme_page, 'no usa https://' ) && false === strpos( $lapyme_page, 'button-primary' ) && false === strpos( $lapyme_page, 'El botón' ) );

lapyme_test_option( 'home', 'https://tienda.example' );
foreach ( array( '', '/index.php/%postname%/' ) as $lapyme_structure ) {
	lapyme_test_option( 'permalink_structure', $lapyme_structure );
	$lapyme_page = lapyme_test_output( 'lapyme_wc_render_page' );
	lapyme_test( "permalinks '$lapyme_structure' show the reason and no button", false !== strpos( $lapyme_page, 'enlaces permanentes simples' ) && false === strpos( $lapyme_page, 'button-primary' ) );
}

foreach ( array(
	'administrator' => true,
	'shop_manager'  => true,
	'editor'        => false,
	'customer'      => false,
) as $lapyme_role => $lapyme_allowed ) {
	lapyme_test_user( $lapyme_role );
	$GLOBALS['submenu'] = array(); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	lapyme_wc_add_page();
	$lapyme_has_page = ! empty( $GLOBALS['submenu']['woocommerce'] );
	$lapyme_renders  = '' !== lapyme_test_output( 'lapyme_wc_render_page' );
	lapyme_test( "$lapyme_role " . ( $lapyme_allowed ? 'can' : 'cannot' ) . ' open the page', $lapyme_allowed === $lapyme_has_page && $lapyme_allowed === $lapyme_renders );
}

$lapyme_features = \Automattic\WooCommerce\Utilities\FeaturesUtil::get_compatible_features_for_plugin( plugin_basename( LAPYME_WC_PAGE . '/' . LAPYME_WC_PAGE . '.php' ) );
lapyme_test( 'declares HPOS compatibility', in_array( 'custom_order_tables', $lapyme_features['compatible'], true ) );
lapyme_test( 'makes no HTTP requests', array() === $lapyme_requests );
