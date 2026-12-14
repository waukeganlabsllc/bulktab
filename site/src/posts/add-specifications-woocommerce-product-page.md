---
title: How to Add Product Specifications in WooCommerce
description: Show a clean specifications table on WooCommerce product pages, built from attributes plus extra rows, with a tested snippet or no code.
slug: add-specifications-woocommerce-product-page
date: 2026-12-14
updated: 2026-12-14
order: 12
query: add specifications to woocommerce product page
related: rename-reorder-remove-woocommerce-tabs, bulk-edit-woocommerce-product-tabs-csv
image: s5
---
To add specifications to a WooCommerce product page, store each spec as a product attribute and show them in a "Specifications" tab. WooCommerce already prints visible attributes in its Additional information tab; a `woocommerce_product_tabs` snippet turns them into a proper table with extra rows, or BulkTab renames that tab and adds spec tabs with no code.

## Why specifications are awkward in WooCommerce

Store owners selling electronics, tools or furniture ask the same thing on the WordPress.org forums: how to give every product a tidy table of specifications. One owner [put it simply](https://wordpress.org/support/topic/product-table-with-extra-information-woocommerce/): "I can't find a good way to make that specifications table." [Another](https://wordpress.org/support/topic/detailed-product-specifications-and-filtering/), running an electronics shop, wanted reusable specification tables for each category.

WooCommerce has most of the pieces but doesn't name them "specifications":

- **Attributes** such as Color, Material or Wattage are made for this. They can be shared across products, used for filters and variations, and shown on the product page.
- **Weight and dimensions** come from the Shipping section of the product.
- **The Additional information tab** shows both, under a title shoppers don't look for.

What's missing is a clear tab name, a place for specs that don't fit an attribute (battery life, certifications, what's in the box), and a way to keep it all in one table.

Before you start, decide which specs are **shared values you'll filter by** (make them attributes) and which are **one-off details** (keep them as text). The [WooCommerce guide to product attributes](https://woocommerce.com/document/managing-product-taxonomies/) explains how to create global attributes under **Products → Attributes**.

## Option one: a specifications table with code

This snippet adds a "Specifications" tab right after Description. It builds a two-column table from the product's visible attributes, its weight and dimensions, and any extra "Label: value" lines in a custom field called `extra_specs`. It replaces Additional information, so nothing shows twice, and products with no specs get no tab:

{{snippet:specifications-table-tab}}

How to use it:

1. Add the code to a [child theme](https://developer.wordpress.org/themes/advanced-topics/child-themes/)'s `functions.php` file or a code snippets plugin, never the parent theme.
2. On each product, open **Product data → Attributes**, add your attributes and tick **Visible on the product page**. Unticked attributes stay hidden, which is useful for internal codes.
3. Fill in weight and dimensions under **Product data → Shipping** if you want them in the table.
4. For specs that aren't attributes, open **Custom Fields** (enable it under **Screen Options** if you don't see it), add a field named `extra_specs`, and write one spec per line, such as `Battery life: 30 hours`.
5. Update the product and check the tab on the storefront.

The table uses WooCommerce's own `shop_attributes` class, so most themes style it like the Additional information table. To fill `extra_specs` for many products at once, add a `meta:extra_specs` column to the product CSV, as our [CSV bulk editing guide](/blog/bulk-edit-woocommerce-product-tabs-csv/) shows.

We tested it in WordPress Playground with WooCommerce and PHP `8.3`: a global attribute with two terms, a custom attribute, a hidden attribute (left out), weight and dimensions, a variable product, a virtual product (no weight row, as in WooCommerce), a product with no specs (no tab, Additional information untouched), malformed lines (skipped), a value containing a colon, and script tags in a label and value, which are shown as plain text.

The downside: every spec lives in attributes or a custom field per product, and a spec that is the same for a whole category still has to be added to each product.

## Option two: specifications with BulkTab, no code

BulkTab is a free plugin for product tabs, with no locked features. It handles specifications in two ways, and you can use both.

**Rename the attribute tab.** Keep your attributes, which still power filters and variations, and give the tab a name shoppers recognise:

1. Install [BulkTab]({{FREE_URL}}) and activate it.
2. Go to **Products → Tab settings**.
3. Rename **Additional information** to "Specifications" and drag it to sit right after Description.
4. Save. Every product with attributes, a weight or dimensions shows the renamed tab, and empty tabs are hidden automatically.

{{figure:s5}}

**Add specs that aren't attributes.** For detailed tables, open a product's **Product data → Tabs** panel and add a tab of its own called "Technical details". Write the table in the normal WordPress editor with the table block; a product can have up to 20 tabs, with text, tables, images and links to PDF datasheets. For hundreds of products, export them with WooCommerce's CSV exporter, fill the "BulkTab 1 content" column in a spreadsheet, and import the file back.

For specs that are the same across a category, such as a certification or what's in the box for every model in a range, create a shared tab under **Products → Shared tabs** and show it on that category, tag or brand. New products in the category get it automatically. Our [custom tab guide](/blog/add-custom-product-tab-woocommerce/) walks through shared tabs step by step, and the [features page](/features/) lists everything a tab can hold.

BulkTab Pro adds combined rules, such as one category but not products with a chosen tag, and bulk changes with one-click undo, for example replacing a spec line across thousands of products. See [pricing](/pricing/).

## Common problems

### An attribute doesn't show in the table

Check that **Visible on the product page** is ticked for that attribute on the product. Attributes used only for variations are often left unticked. Global attributes also need at least one term selected on the product.

### Specifications show twice

That happens when two things print the same attributes, for example the snippet plus a theme that adds its own specs block, or a renamed Additional information tab plus a separate tab with the same table. Keep one. Our guide to [renaming, reordering and removing tabs](/blog/rename-reorder-remove-woocommerce-tabs/) shows how to remove the extra one.

### The renamed tab doesn't change on a block theme

If your block theme shows product details as an accordion, rename or hide WooCommerce's default sections in the Site Editor instead. If no tabs show at all, our guide to [missing product tabs](/blog/woocommerce-product-tabs-disappeared/) covers theme and page builder fixes.

## Frequently asked questions

### Should specifications be attributes or text?

Make a spec an attribute when many products share its values and shoppers might filter by it, such as color or material. Keep one-off details, like a full list of what's in the box, as text in a tab.

### Can I rename the Additional information tab to Specifications?

Yes. In code, change the tab's `title` in the `woocommerce_product_tabs` filter. In BulkTab, rename it under **Products → Tab settings** for the whole store, with no code.

### Can different categories have different specifications?

Yes. Attributes are set per product, so each category can use its own. For text that is the same across a category, a BulkTab shared tab shown on that category saves adding it to each product.

### Can I add specifications to many products at once?

Yes. WooCommerce's product CSV import can set attributes and custom fields, and BulkTab's tab columns appear in the same CSV file, so you can fill specs in a spreadsheet and import them in one go.
