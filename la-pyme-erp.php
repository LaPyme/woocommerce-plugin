<?php
/**
 * Plugin Name:          La Pyme ERP
 * Description:          Conectá tu tienda WooCommerce con La Pyme para registrar tus pedidos como ventas y publicar stock y precios desde un solo lugar. Requiere una cuenta de La Pyme.
 * Version:              1.0.0
 * Requires at least:    6.5
 * Requires PHP:         7.4
 * Requires Plugins:     woocommerce
 * WC requires at least: 8.2
 * WC tested up to:      11.4
 * Author:               La Pyme
 * Author URI:           https://www.lapyme.com.ar
 * License:              GPL-2.0-or-later
 * License URI:          https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:          la-pyme-erp
 *
 * This plugin only opens the La Pyme connect page. Orders, stock and prices
 * sync through the WooCommerce REST API, so there is no sync code here, and the
 * plugin makes no HTTP requests and saves no data.
 *
 * @package LaPymeErp
 */

defined( 'ABSPATH' ) || exit;

const LAPYME_WC_CONNECT_URL = 'https://app.lapyme.com.ar/auth/woocommerce-connect';
const LAPYME_WC_CAPABILITY  = 'manage_woocommerce';
const LAPYME_WC_PAGE        = 'la-pyme-erp';

add_action( 'before_woocommerce_init', 'lapyme_wc_declare_hpos_compatibility' );
add_action( 'admin_menu', 'lapyme_wc_add_page', 60 );
add_action( 'admin_notices', 'lapyme_wc_missing_woocommerce_notice' );

/**
 * Declares compatibility with High-Performance Order Storage.
 */
function lapyme_wc_declare_hpos_compatibility() {
	if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
		\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
	}
}

/**
 * Adds the La Pyme page under the WooCommerce menu.
 */
function lapyme_wc_add_page() {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	add_submenu_page(
		'woocommerce',
		__( 'La Pyme', 'la-pyme-erp' ),
		__( 'La Pyme', 'la-pyme-erp' ),
		LAPYME_WC_CAPABILITY,
		LAPYME_WC_PAGE,
		'lapyme_wc_render_page'
	);
}

/**
 * Tells administrators that the plugin needs WooCommerce.
 */
function lapyme_wc_missing_woocommerce_notice() {
	if ( class_exists( 'WooCommerce' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-error"><p>%s</p></div>',
		esc_html__( 'La Pyme ERP necesita que WooCommerce esté instalado y activo. Activá WooCommerce para conectar tu tienda.', 'la-pyme-erp' )
	);
}

/**
 * Returns the public URL of the store.
 *
 * Reads the option because multilingual plugins filter home_url() to add a
 * language path, and the WooCommerce API is not under that path.
 *
 * @return string
 */
function lapyme_wc_store_url() {
	$url = untrailingslashit( get_option( 'home' ) );

	return is_ssl() ? set_url_scheme( $url, 'https' ) : $url;
}

/**
 * Returns the reasons why La Pyme could not connect to this store.
 *
 * @return string[]
 */
function lapyme_wc_connection_problems() {
	$problems = array();

	if ( 'https' !== wp_parse_url( lapyme_wc_store_url(), PHP_URL_SCHEME ) ) {
		$problems[] = __( 'Tu tienda no usa https://. Activá el certificado SSL en tu hosting y cambiá la dirección del sitio en Ajustes > Generales.', 'la-pyme-erp' );
	}

	$permalinks = get_option( 'permalink_structure' );
	if ( ! $permalinks || false !== strpos( $permalinks, 'index.php' ) ) {
		$problems[] = __( 'Tu tienda usa enlaces permanentes simples o con index.php, y La Pyme no puede acceder a la API de WooCommerce con ellos. Elegí otra estructura en Ajustes > Enlaces permanentes.', 'la-pyme-erp' );
	}

	return $problems;
}

/**
 * Renders the La Pyme page.
 */
function lapyme_wc_render_page() {
	if ( ! current_user_can( LAPYME_WC_CAPABILITY ) ) {
		return;
	}

	$problems    = lapyme_wc_connection_problems();
	$connect_url = add_query_arg( 'store_url', rawurlencode( lapyme_wc_store_url() ), LAPYME_WC_CONNECT_URL );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'La Pyme', 'la-pyme-erp' ); ?></h1>

		<?php foreach ( $problems as $problem ) : ?>
			<div class="notice notice-error inline"><p><?php echo esc_html( $problem ); ?></p></div>
		<?php endforeach; ?>

		<div class="card">
			<p><?php esc_html_e( 'La Pyme es un sistema de gestión para pymes argentinas. Al conectar tu tienda, tus pedidos se registran como ventas en La Pyme y podés publicar el stock y los precios desde ahí.', 'la-pyme-erp' ); ?></p>

			<h2><?php esc_html_e( 'Qué lee de tu tienda', 'la-pyme-erp' ); ?></h2>
			<ul class="ul-disc">
				<li><?php esc_html_e( 'Productos y variaciones: nombre, descripción, categorías, atributos, imágenes, SKU, precios y stock.', 'la-pyme-erp' ); ?></li>
				<li><?php esc_html_e( 'Pedidos y reembolsos: productos, importes, impuestos, envío, estado, pago y nota del cliente.', 'la-pyme-erp' ); ?></li>
				<li><?php esc_html_e( 'Clientes de esos pedidos: nombre, email, teléfono, domicilio y documento.', 'la-pyme-erp' ); ?></li>
				<li><?php esc_html_e( 'Tienda: nombre, estados de pedido, webhooks e informe de estado del sistema de WooCommerce.', 'la-pyme-erp' ); ?></li>
				<li><?php esc_html_e( 'Para dar soporte, el equipo de La Pyme puede consultar otros datos de la API de WooCommerce, como ajustes y medios de pago. Las contraseñas y claves se ocultan.', 'la-pyme-erp' ); ?></li>
			</ul>

			<h2><?php esc_html_e( 'Qué cambia en tu tienda', 'la-pyme-erp' ); ?></h2>
			<ul class="ul-disc">
				<li><?php esc_html_e( 'Stock y precios de tus productos, solo si activás esa sincronización en La Pyme. Al publicar stock, también activa la gestión de inventario de esos productos.', 'la-pyme-erp' ); ?></li>
				<li><?php esc_html_e( 'Webhooks: crea los avisos automáticos que le informan a La Pyme los cambios en pedidos y productos.', 'la-pyme-erp' ); ?></li>
			</ul>

			<p><?php esc_html_e( 'Necesitás una cuenta de La Pyme, que es un servicio pago.', 'la-pyme-erp' ); ?></p>

			<?php if ( ! $problems ) : ?>
				<p><?php esc_html_e( 'El botón abre La Pyme con la dirección de tu tienda. Hasta que lo toques, este plugin no envía ningún dato. Después confirmás la conexión y aprobás el acceso en WooCommerce.', 'la-pyme-erp' ); ?></p>
				<p><a class="button button-primary" href="<?php echo esc_url( $connect_url ); ?>"><?php esc_html_e( 'Conectar con La Pyme', 'la-pyme-erp' ); ?></a></p>
			<?php endif; ?>

			<p>
				<a href="https://www.lapyme.com.ar/terminos"><?php esc_html_e( 'Términos y condiciones', 'la-pyme-erp' ); ?></a>
				|
				<a href="https://www.lapyme.com.ar/privacidad"><?php esc_html_e( 'Política de privacidad', 'la-pyme-erp' ); ?></a>
			</p>
		</div>
	</div>
	<?php
}
