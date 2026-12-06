=== HDWebmobile Product File Upload ===
Contributors: htrxuan
Donate link: https://paypal.me/htrxuan/20
Tags: file upload, personalization, custom product, print on demand, upload artwork
Requires at least: 6.4
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
Requires Plugins: woocommerce
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Let customers upload a photo, artwork or PDF when they order a personalised product. Files stay private to you and the customer who ordered.

== Description ==

Selling custom mugs, printed t-shirts, engraved gifts or photo prints? HDWebmobile Product File Upload adds an upload field to the product page, so the customer sends their photo, logo or PDF together with the order. No more chasing files by email.

The file travels with the order: you see it on the order screen and in the new-order email, and the customer sees it on their order confirmation.

= Key Features =
* Add an upload field to any product, optional or required
* Your own field label per product (for example "Upload your photo")
* Choose which file types each product accepts: JPG, PNG, GIF, WEBP or PDF
* Maximum file size per product (up to 20 MB)
* The file name links to the file on the cart, checkout, order confirmation, order emails and the order screen

= Technical & Security Highlights =
* **Private files.** Uploads are stored in a protected folder under random names. Only shop staff, the customer who placed the order, or the link in the order emails can download them.
* **Only safe file types.** The list of accepted types is fixed in the plugin. A setting can narrow it, never widen it. Every file's real content is checked, not just its name.
* **Built on WordPress and WooCommerce APIs.** Files go through WordPress core's own upload handling, and order data is saved through the WooCommerce order API, so it works with High-Performance Order Storage (HPOS).
* **No store data sent anywhere.** No tracking and no ads in your admin; the only remote request is an optional WordPress.org plugin lookup (see External services).

= Scope & Limitations =
* Accepted types are JPG, PNG, GIF, WEBP and PDF only. Other types (for example SVG, ZIP or AI files) cannot be added, on purpose.
* One file per product in this version.
* Tested with simple products. Variable products are not officially supported yet.
* Files are kept until you delete them. The plugin does not delete old uploads automatically.

= Need help with your store? =
This plugin is made by [HD Web Mobile](https://hdwebmobile.com/), a small WordPress and WooCommerce studio. Questions about the plugin are always answered for free in the [support forum](https://wordpress.org/support/plugin/hdwebmobile-product-file-upload/). If you would like it set up or customised for your site, there are [fixed-price fixes and custom work](https://hdwebmobile.com/pricing/). If the plugin helps you, an [honest review](https://wordpress.org/support/plugin/hdwebmobile-product-file-upload/reviews/#new-post) helps other store owners find it.

== External services ==

This plugin can connect to the WordPress.org Plugin Directory API (api.wordpress.org), but only after an administrator clicks "Look up on WordPress.org" on the WooCommerce > HDWebmobile page. The lookup asks which plugins by the author "htrxuan" are listed on WordPress.org, so newly released HDWebmobile plugins can be installed from that page. It runs at most twice a day, only while an administrator who can install plugins views that page, and it can be turned off again with "Stop looking up". The request contains only the author name, plus the information WordPress sends with every request (your site's address and WordPress version in the user agent). No store, order or customer data is sent. WordPress.org privacy policy: https://wordpress.org/about/privacy/

== Installation ==

1. In WordPress, go to Plugins > Add New, search for "HDWebmobile Product File Upload", then Install and Activate. WooCommerce must already be active.
2. Edit a product. In the General tab, tick "File Upload", set a label, choose the accepted file types and the maximum size.
3. Update the product. The upload field now shows on its product page.

== Frequently Asked Questions ==

= Does it work with High-Performance Order Storage (HPOS)? =
Yes. The plugin declares HPOS compatibility and saves everything through the WooCommerce order API, so it works with both HPOS and the older posts-based order storage.

= Does it work with the block-based Cart and Checkout? =
Yes. The upload happens on the product page, before the product goes into the cart, so it works the same with the block-based or the classic Cart and Checkout. The file is attached to the order when it is placed in either checkout.

= Will it work with my theme? =
The field is added through WooCommerce's standard product-page hook, so it works with classic themes and with block themes that use WooCommerce's "Add to Cart with Options" block. If your theme or page builder replaces the add-to-cart form with its own, the field may not appear. Ask in the support forum and include your theme name.

= Where are the files stored, and who can see them? =
In a private folder inside your uploads folder (`wp-content/uploads/hdpfu-private/`), under random names. They are not listed in the Media Library. Shop managers can open them from the order screen. The customer can open them from their account or order emails.

= Can customers upload more than one file? =
Not yet: one file per product per cart item.

== How to Use ==

= 1. Enable uploads on a product =
Edit the product, go to the General tab, tick "File Upload", optionally tick "Required", and choose which file types to accept.

= 2. Customers upload their file =
On the product page, the customer sees the upload field above Add to Cart, with the accepted types and size limit shown.

= 3. You see the file on the order =
The file name links to the file on the cart, checkout, order confirmation, order emails and the WooCommerce order screen.

== Screenshots ==

1. The upload settings on the product edit screen.
2. The file-upload field on the product page.
3. The uploaded file link on the order screen.

== Changelog ==

= 1.0.1 =
* Security: customer uploads are now stored in a private folder under unguessable names, and are only downloadable by shop staff, the customer who placed the order, or through the link in the order emails.

= 1.0.0 =
* Initial release: per-product file upload field with a fixed list of safe file types, content-based type checks, a hard file-size limit, and the uploaded file shown on the cart, checkout, order confirmation, order emails and the order screen.
