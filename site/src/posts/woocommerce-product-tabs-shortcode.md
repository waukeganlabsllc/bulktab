---
title: How to Show WooCommerce Product Tabs with a Shortcode
description: Put WooCommerce product tabs in a page builder template, a landing page or a post with a shortcode, using a tested snippet or no code at all.
slug: woocommerce-product-tabs-shortcode
date: 2026-12-24
updated: 2026-12-24
order: 15
query: woocommerce product tabs shortcode
related: woocommerce-product-tabs-disappeared, add-custom-product-tab-woocommerce
image: s1b
---
WooCommerce has no shortcode for product tabs: it prints them only in its own product template. To show tabs anywhere else, such as a page builder layout, a landing page or a post, add a small `[product_tabs]` shortcode that asks WooCommerce for the tabs, or use BulkTab's built-in `[bulktab_tabs]` shortcode, with no code.

## Why you need a shortcode for product tabs

WooCommerce builds the tab row in its single product template, from the list of tabs passed through the `woocommerce_product_tabs` filter. The [WooCommerce guide to product data tabs](https://woocommerce.com/document/editing-product-data-tabs/) explains how the default Description, Additional information and Reviews tabs are added to that list. As long as your theme uses that template, every tab shows up.

Problems start when something else draws the product page. On the WordPress.org forums, a store owner using a page builder asked ["Is there a way I can call any custom tabs created using a shortcode?"](https://wordpress.org/support/topic/is-there-a-shortcode-to-call-custom-tabs/) because they wanted the tabs somewhere other than the builder's tabs widget, and the answer was that their tab plugin had none. On a theme forum, [another store owner](https://xtemos.com/forums/topic/need-meta-key-or-widget-recommendation-for-displaying-custom-product-tabs-on-sin/) asked which meta key, widget or shortcode would show their custom tab content in a custom product layout.

The usual reasons to want a shortcode:

- **A page builder template.** Your builder replaced the product layout, and its tabs widget ignores some tabs or sits in the wrong place.
- **A landing page or blog post.** You want a product's specifications or size guide on a page that isn't the product page.
- **One tab, not all of them.** You want just the size guide in a sidebar, or just the FAQ below the gallery.

If your tabs vanished after a theme or builder change, start with our guide to [missing product tabs](/blog/woocommerce-product-tabs-disappeared/), which explains how to find the cause first.

## Option one: a product tabs shortcode with code

This snippet registers a `[product_tabs]` shortcode. It asks WooCommerce for the tabs of the current product, or of any product you name, and prints each one as a section with its title as a heading. Because it goes through the `woocommerce_product_tabs` filter, it includes the default tabs and any tabs other snippets or plugins add, in their normal order:

{{snippet:product-tabs-shortcode}}

How to use it:

1. Add the code to a [child theme](https://developer.wordpress.org/themes/advanced-topics/child-themes/)'s `functions.php` file or a code snippets plugin, never the parent theme.
2. In your page builder's product template, add a shortcode element and type `[product_tabs]`. It shows the tabs of whichever product is being viewed.
3. On any other page or post, name the product: `[product_tabs id="123"]`. You find the ID by hovering over the product in **Products → All Products**.
4. To leave tabs out, list their keys: `[product_tabs exclude="reviews,additional_information"]`. A custom tab's key is the name it was given in its own code, such as `faq`.
5. Style the result with the `product-tab` class each section gets, plus a class per tab, such as `product-tab--description`.

We tested it in WordPress Playground with WooCommerce and PHP `8.3`: a product with a description, a visible attribute and a tab added by another snippet, shown on a normal page by ID (all three tabs, in order, each heading printed once), the `exclude` option, a variable product, the current product with no ID, a draft product (hidden from visitors, shown to admins), an unknown ID and a product with no tabs (nothing printed), and a product whose description contains the shortcode itself (printed once, with no endless loop). After each call, the page's own post and product were back in place.

The trade-off: the tabs are printed one after another, not as clickable tabs. WooCommerce's tab switching only runs on product pages, and a stacked layout reads well on phones. Reviews are left out by default, because the review form belongs on the product page.

## Option two: product tabs with BulkTab, no code

BulkTab is a free plugin for product tabs, with no locked features, and it comes with shortcodes for this exact case. Your theme and WooCommerce display the tabs, and BulkTab adds no scripts or styles to your storefront.

1. Install [BulkTab]({{FREE_URL}}) and activate it.
2. Create your tabs: shared tabs under **Products → Shared tabs**, and a product's own tabs in its **Product data → Tabs** panel.
3. In your page builder's product template, add a shortcode element with `[bulktab_tabs]` to show all tabs of the current product.
4. To show one shared tab, such as a size guide, use `[bulktab_tab key="size-guide"]`. The key is the **Tab ID** shown in the shared tab's sidebar.
5. To show one of the product's own tabs, use `[bulktab_tab slot="1"]` with the tab's number.
6. To show a product's tabs outside its product page, add its ID: `[bulktab_tabs id="123"]`.

{{figure:s1b}}

Themes that use WooCommerce's default product template, classic or block, show BulkTab's tabs automatically, so you only need the shortcodes for custom layouts. Store-wide, you can still rename, reorder or hide any tab under **Products → Tab settings**. The [features page](/features/) lists every shortcode, and BulkTab Pro adds combined rules and bulk changes with one-click undo; see [pricing](/pricing/).

## Common problems

### The shortcode shows as plain text

The text box or widget you used doesn't run shortcodes. Use your builder's dedicated shortcode element, or WordPress's Shortcode block, and check the snippet is active.

### Tabs show twice on the product page

Your theme still prints WooCommerce's own tabs, and the shortcode prints them again. Either remove the shortcode from the product template or remove the tabs element, so only one is left.

### A custom tab is missing from the shortcode

The snippet only sees tabs that are added through the `woocommerce_product_tabs` filter. A tab that a theme hard-codes into its template won't appear. Check that the tab's code doesn't only run on product pages, for example behind an `is_product()` check.

## Frequently asked questions

### Does WooCommerce have a built-in product tabs shortcode?

No. WooCommerce prints the tabs from its single product template only. You need a snippet like the one above, a theme or builder element, or a tab plugin with its own shortcode.

### Can I show one tab instead of all of them?

Yes. With the snippet, exclude the tabs you don't want. With BulkTab, `[bulktab_tab key="..."]` shows one shared tab and `[bulktab_tab slot="..."]` shows one of the product's own tabs.

### Can I show a product's tabs on a different page?

Yes. Both shortcodes take a product ID, so `[product_tabs id="123"]` or `[bulktab_tabs id="123"]` works on any page or post.

### Can I add a new tab before placing the shortcode?

Yes. Any tab you add shows up in both shortcodes automatically. Our [custom tab guide](/blog/add-custom-product-tab-woocommerce/) shows how to add one with code or without, and the [size chart guide](/blog/woocommerce-size-chart-tab/) shows a shared tab for a whole category.
