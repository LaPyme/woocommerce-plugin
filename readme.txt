=== La Pyme ERP ===
Contributors: lapyme
Tags: woocommerce, erp, inventory, orders, argentina
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Connect your WooCommerce store to La Pyme, the ERP for small businesses in Argentina: orders become sales, and stock and prices stay in one place.

== Description ==

La Pyme is a business management system (ERP) for small businesses in Argentina. This plugin adds a **La Pyme** page to the WooCommerce menu, with a button that connects your store without copying or pasting API keys. The plugin interface and La Pyme are in Spanish.

With your store connected you can:

* Record WooCommerce orders as sales in La Pyme.
* Publish stock to your store from the warehouses you choose.
* Publish prices to your store from the price list you choose.
* Import your products and variations into La Pyme.

= You need a La Pyme account =

The plugin is free. La Pyme is a paid service, and you need an account to use it. See the plans at [lapyme.com.ar/precios](https://www.lapyme.com.ar/precios).

= How it works =

The plugin only opens the La Pyme connect page. After that, orders, stock and prices sync between La Pyme and the WooCommerce REST API. The plugin does not store API keys or any other data on your site.

== External services ==

This plugin connects you to La Pyme (https://www.lapyme.com.ar), an external service provided by LaPyme, LLC.

**Before you press the button**, the plugin sends no data to La Pyme and loads no files from external servers.

**When you press "Conectar con La Pyme"**, your browser opens app.lapyme.com.ar with the address (URL) of your store, so La Pyme knows which store you want to connect.

**After you confirm the connection and approve access in WooCommerce**, La Pyme uses the WooCommerce REST API.

It reads:

* Products and variations (name, description, categories, attributes, images, SKU, prices and stock), to link or import them.
* Orders and refunds (items, amounts, taxes, shipping, status, payment and customer note), to record sales and returns.
* The customers of those orders (name, email, phone, address and ID number), to record who you sold to.
* The store name, order statuses, webhooks and WooCommerce system status report, to check the connection and set up the sync. The system status report includes technical details of your site, such as versions and plugins. La Pyme saves only the store name from it.
* Other data available through the WooCommerce REST API, such as settings and payment methods, which the La Pyme team can look up to give support and diagnose problems. Passwords and keys are hidden.

It changes:

* The stock and prices of your products, only if you turn on that sync in La Pyme. Publishing stock also turns on stock management for those products.
* Webhooks, so WooCommerce tells La Pyme when an order or a product changes.

To end the access, disconnect the account in La Pyme and delete the key in WooCommerce > Settings > Advanced > REST API.

* [Terms and conditions](https://www.lapyme.com.ar/terminos)
* [Privacy policy](https://www.lapyme.com.ar/privacidad)

== Installation ==

1. In WordPress, go to **Plugins > Add Plugin** and search for "La Pyme ERP".
2. Install and activate the plugin. WooCommerce must be active.
3. Go to **WooCommerce > La Pyme** and press **Conectar con La Pyme**.
4. Sign in to La Pyme, or create an account, and confirm the store and the company.
5. Approve access in WooCommerce.

Your store must use `https://` and a permalink structure other than Plain, without `index.php`.

== Frequently Asked Questions ==

= Who can connect the store? =

In WordPress, a user who can manage WooCommerce. In La Pyme, a user with permission to manage integrations.

= Does La Pyme change my prices or stock when I connect? =

No. It publishes them only after you turn on **Sincronizar stock** or **Sincronizar precio** in the account settings in La Pyme.

= What happens if I uninstall the plugin? =

The connection keeps working, because it does not depend on the plugin. To end it, disconnect the account in La Pyme.

= Where can I get help? =

In the [Help Center](https://docs.lapyme.com.ar) (in Spanish) or by email at hola@lapyme.com.ar.

== Screenshots ==

1. The La Pyme page in the WooCommerce menu, with the data it reads and changes.

== Changelog ==

= 1.0.0 =
* First version.
