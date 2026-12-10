---
title: How to Add Shipping and Returns Info to WooCommerce
description: Show delivery times, shipping costs and your returns policy on every WooCommerce product page in one tab you edit once, with a snippet or no code.
slug: add-shipping-information-woocommerce-product-page
date: 2026-12-10
updated: 2026-12-10
order: 11
query: add shipping information to woocommerce product page
related: woocommerce-size-chart-tab, add-custom-product-tab-woocommerce
image: s2
---
To add shipping information to a WooCommerce product page, put it in a "Shipping & returns" tab that every product shows. WooCommerce has no field for it, so either a `woocommerce_product_tabs` snippet pulls the text from one page you edit, or BulkTab lets you write one shared tab and show it on all products or chosen categories.

## Why shipping information belongs on the product page

Shoppers decide whether to buy before they reach the cart, so delivery times, costs and the returns window need to be where they are deciding. WooCommerce's own [refund and return policy guidelines](https://woocommerce.com/document/refund-policy-page-guidelines/) note that many stores add product tabs dedicated to this information, alongside a policy page linked from the menu or footer.

The trouble is that the text is the same on almost every product. Pasting it into each description means hundreds of copies to update when a carrier, a cut-off time or the returns window changes, and some copies always get missed.

Before you start, sort what you want to say into two kinds:

- **The same for every product**: delivery times, free shipping rules, the returns window and how to start a return.
- **Different for some products**: bulky items that ship on a pallet, made-to-order products, or items that can't be returned.

The rest of this guide puts the first kind in one place and adds the second kind only where it applies.

## Option one: a shipping and returns tab with code

This snippet adds a "Shipping & returns" tab to every product. The text comes from a normal WordPress page, so you edit it once in the block editor. If a product has a shipping class with a description, that description is shown first:

{{snippet:shipping-returns-tab}}

How to use it:

1. Add the code to a [child theme](https://developer.wordpress.org/themes/advanced-topics/child-themes/)'s `functions.php` file or a code snippets plugin, never the parent theme.
2. Go to **Pages → Add New**, write your shipping and returns text, and set the page's slug to `shipping-returns` in the page settings. Tables, lists and shortcodes work.
3. Publish the page. Every product now shows the tab, and editing the page updates all of them on the next page load.
4. For products with their own rules, go to **WooCommerce → Settings → Shipping → Classes**, give a class a description such as "Ships on a pallet, kerbside delivery", and assign the class to those products.
5. To hide the tab on one product, add a custom field named `hide_shipping_tab` with the value `yes`.

New stores already have a draft page called "Refund and Returns Policy", which WooCommerce creates for you. You can reuse its text, but the snippet only reads a published page with the slug `shipping-returns`, so a draft never leaks onto the storefront.

The tab sits after Reviews; change `priority` to move it, or see our guide to [renaming and reordering tabs](/blog/rename-reorder-remove-woocommerce-tabs/). WooCommerce explains priorities in [editing product data tabs](https://woocommerce.com/document/editing-product-data-tabs/).

We tested it in WordPress Playground with WooCommerce and PHP `8.3`: a block page with a table and a shortcode, a classic page, a draft page (ignored), a shipping class with and without a description, a virtual product (no shipping class note), the per-product hide field, and script tags in the page and the class description, which are removed.

The downside: the tab looks the same on every product unless you use shipping classes, and changing which products show it means editing code.

## Option two: shipping and returns with BulkTab, no code

BulkTab is a free plugin for product tabs, with no locked features. A shared tab is written once in the normal WordPress editor and shown on every product that matches a rule, which is exactly what shipping and returns text needs.

1. Install [BulkTab]({{FREE_URL}}) and activate it.
2. Go to **Products → Shared tabs → Add shared tab** and name it "Shipping & returns".
3. Write the delivery times, costs and returns window. Use the editor's table block for a rates table.
4. Under **Show this tab on**, choose **All products**, or **Products in…** a category, tag or brand. Sub-categories are included.
5. Click **Publish**. New products get the tab automatically, and editing the shared tab updates every product on the next page load.

{{figure:s3}}

If furniture and small items ship differently, make two shared tabs, one for each category, instead of one long tab that explains both. To leave the tab off one product, such as a gift card, open its **Product data → Tabs** panel and hide it there; the rule stays as it is. A product with its own rules can also have a tab of its own, and each product can have up to 20.

The [features page](/features/) explains shared tabs and per-product control, and our [size chart guide](/blog/woocommerce-size-chart-tab/) walks through the same shared-tab steps for one category.

BulkTab Pro adds combined rules, such as several categories but not products with a chosen tag, and a per-product override that adds text before or after a shared tab on one product, for example "This item ships separately". See [pricing](/pricing/).

## Common problems

### The tab doesn't appear at all

With the snippet, check that the page is published and its slug is exactly `shipping-returns`. If no tabs show on the product page, the theme or page builder may not print them; our guide to [missing product tabs](/blog/woocommerce-product-tabs-disappeared/) covers the fixes. BulkTab's `[bulktab_tabs]` shortcode places tabs in builder layouts.

### The tab shows on digital products

The snippet skips the shipping class note on virtual products but still shows the page, since returns may apply. To hide the whole tab, add `$product->is_virtual()` to the first check in the snippet. In BulkTab, show the shared tab on your physical product categories instead of all products, or hide it on the digital products.

### The tab and the policy page say different things

That happens when the text lives in two places. Keep one source: in the snippet, the tab reads the page itself; in BulkTab, link from the shared tab to the full policy page instead of copying it.

## Frequently asked questions

### Should shipping information go in the description or a tab?

A tab. The description is for the product itself, and text that is the same everywhere is easier to keep current in one tab than in every description.

### Can different categories show different shipping text?

Yes. In code, check the product's category inside the filter, as our [custom tab guide](/blog/add-custom-product-tab-woocommerce/) shows. In BulkTab, create one shared tab per category.

### Does the tab show live shipping rates?

No. The tab is text you write, such as delivery times and free shipping rules. WooCommerce calculates the exact rate in the cart and at checkout from your shipping zones.

### Do I still need a separate returns policy page?

Yes. Keep a full policy page linked from your menu or footer, and keep the tab short, with a link to that page for the details.
