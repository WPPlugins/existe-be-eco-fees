=== Existe BE Eco Fees for WooCommerce ===
Contributors: existebe
Tags: belgium, recupel, woocommerce, eco fee, weee
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 8.1
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Belgian Recupel mention next to your appliance prices, in the cart, on orders and PDF invoices, in French, Dutch or English.

== Description ==

In Belgium, the price of an electrical or electronic appliance includes the Recupel contribution, and Recupel asks shops to say so wherever a price is shown, websites included. For sales to private customers, the mention “cotisation Recupel incluse” is enough ([Recupel, French page](https://www.recupel.be/fr/mettre-des-appareils-sur-le-marche/quest-ce-que-la-cotisation-recupel)).

This plugin shows that mention, word for word as published by Recupel, in the language of the page or document:

* French: cotisation Recupel incluse
* Dutch: Recupel-bijdrage inclusief
* English: Recupel contribution included

Where:

* next to the price on the product page, in the shop, in categories and related products (classic and block themes);
* in the cart and at checkout (classic and block cart);
* on the order lines: confirmation page, e-mails, customer account, order screen;
* on the invoices and packing slips of [PDF Invoices & Packing Slips for WooCommerce](https://wordpress.org/plugins/woocommerce-pdf-invoices-packing-slips/), when you use it.

Which products: tick “Recupel” on a product (General tab), on a product category, or say in the settings that all your products are appliances. A variation follows its product.

The mention is recorded on each order line when the order is placed: changing a product later never changes past orders.

**Not legal advice.** The plugin helps you display the mention. It does not compute or declare any contribution. Sales to distributors may need the amount of the contribution per appliance: check with Recupel or your adviser what applies to you.

**Batteries (Bebat).** Bebat asks for the amount of the environmental contribution on a separate line of invoices to Belgian professional customers, and does not allow writing only that the contribution is included. This free plugin therefore writes nothing about Bebat. Amounts per product, the separate lines for professional customers and a summary per contribution are in Existe BE Eco Fees Pro.

**Privacy.** No outside service, no cookie, no tracking, no data collected.

== Installation ==

1. Install and activate the plugin (WooCommerce must be active).
2. Go to WooCommerce > Settings > Products > Eco fees (Belgium).
3. Tick “All my products are electrical or electronic appliances”, or tick “Recupel” on your products or categories.

== Frequently Asked Questions ==

= Can I change the wording? =

No: it is the wording published by Recupel. Developers can change the language used with the existe_xef_label_language filter.

= Does it add the contribution to the price? =

No. The contribution is already included in your price; the plugin only says so.

= Which languages? =

The mention follows the language of the page or document (French, Dutch, otherwise English). The settings are in English; French and Dutch translations of the settings are handled on translate.wordpress.org.

== Screenshots ==

1. The mention under the price on the product page.
2. The mention in the cart.
3. The mention on a PDF invoice.
4. The settings.

== Changelog ==

= 1.0.0 =
* First version.
