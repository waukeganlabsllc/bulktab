---
title: How to Add Ingredients and Nutrition Info in WooCommerce
description: Show ingredients, allergens and a nutrition table on WooCommerce product pages in their own tab, with a tested snippet or no code at all.
slug: add-ingredients-woocommerce-product-page
date: 2026-12-07
updated: 2026-12-07
order: 10
query: add ingredients to woocommerce product page
related: bulk-edit-woocommerce-product-tabs-csv, add-faq-woocommerce-product-page
image: s4
---
To add ingredients to a WooCommerce product page, give them their own product tab. WooCommerce has no ingredients or nutrition field, so either a `woocommerce_product_tabs` snippet builds the tab from custom fields, or BulkTab lets you write the list and a nutrition table in the editor, per product or shared by a category.

## Why ingredients need their own tab

Food, cosmetics and supplement stores ask this again and again. A WooCommerce [feature request](https://woocommerce.com/feature-request/tabs-for-ingerdients-nutritional-value-and-allergens) asks for tabs for ingredients, nutritional values and allergens, filled from a CSV file. On the WordPress.org forums, a store that wanted to "list ingredients" was pointed to product attributes, then found attributes too limited for what it needed.

Attributes are fine for short values you filter by, such as "Vegan" or "Gluten free". A full ingredients list, the allergens in bold and a nutrition table are content, and a tab keeps them one click from the description without crowding it.

Before you start, sort your information into two kinds:

- **Different on every product**: the ingredients list and the nutrition values.
- **The same for many products**: an allergen warning such as "Made in a kitchen that also handles nuts", storage advice, or a note about how values are measured.

Labelling rules differ by country, so check what yours require. This guide covers where the information goes, not what it must say.

## Option one: an ingredients tab with code

This snippet adds an "Ingredients & nutrition" tab built from two custom fields. The `ingredients` field takes text and basic HTML, so allergens can be bold. The `nutrition` field takes one table row per line, with a `|` between cells:

{{snippet:ingredients-nutrition-tab}}

How to use it:

1. Add the code to a [child theme](https://developer.wordpress.org/themes/advanced-topics/child-themes/)'s `functions.php` file or a code snippets plugin, never the parent theme.
2. Edit a product. If you don't see the **Custom Fields** box, turn it on under **Screen Options** at the top of the screen.
3. Add a field named `ingredients` and type the list. Wrap each allergen in `<strong>` and `</strong>` to make it bold.
4. Add a field named `nutrition`, with one row per line, for example `Per | 100 g | Serving` and then `Energy | 1,580 kJ | 632 kJ`.
5. Update the product and open the new tab on the storefront.

Products with both fields empty get no tab. The table uses the same class as WooCommerce's Additional information table, so most themes style the two alike. The tab sits after Description; change `priority` to move it, or see our guide to [renaming and reordering tabs](/blog/rename-reorder-remove-woocommerce-tabs/). WooCommerce explains priorities in [editing product data tabs](https://woocommerce.com/document/editing-product-data-tabs/).

We tested it in WordPress Playground with WooCommerce and PHP `8.3`: both fields filled, only one filled, empty and blank fields, Windows line breaks, blank lines inside the table, and script tags in both fields, which are removed or shown as plain text.

To fill hundreds of products at once, add `meta:ingredients` and `meta:nutrition` columns to a WooCommerce product CSV and import it with **Update existing products** ticked. Keep each product's rows in one cell, with line breaks inside it. Our guide to [bulk editing product tabs with CSV](/blog/bulk-edit-woocommerce-product-tabs-csv/) explains the details.

The downside: custom fields have no preview, and a shared allergen warning must be typed into every product or hard-coded in the snippet.

## Option two: ingredients with BulkTab, no code

BulkTab is a free plugin for product tabs, with no locked features. Tabs are written in the normal WordPress editor and can hold text, tables and images, so the ingredients list and the nutrition table fit in one tab, and allergens are made bold with the editor's bold button.

For the ingredients of one product:

1. Install [BulkTab]({{FREE_URL}}) and activate it.
2. Open the product and go to **Product data → Tabs**.
3. Under **Add a tab**, enter the title "Ingredients" and the list, then click **Update**.
4. The tab now opens in the full editor. Add the nutrition table below the list, or make a second tab called "Nutrition".
5. Update the product. Each product can have up to 20 tabs of its own, and empty tabs are hidden automatically.

{{figure:s4}}

For text that many products share, such as an allergen warning:

1. Go to **Products → Shared tabs → Add shared tab** and name it, for example "Allergen information".
2. Write the warning once.
3. Under **Show this tab on**, choose **Products in…** a category, tag or brand, or **All products**. Sub-categories are included.
4. Click **Publish**. New products in that category get the tab automatically, and you can hide it on a single product from its Tabs panel.

Product tabs also appear as readable columns, such as "BulkTab 1 title" and "BulkTab 1 content", in WooCommerce's own CSV export. Fill the ingredients in Excel or Google Sheets and import the file back; formatting and line breaks come through as you typed them. The [features page](/features/) explains shared and per-product tabs, and our [FAQ tab guide](/blog/add-faq-woocommerce-product-page/) uses the same steps for questions and answers.

With the free plugin, a product's own notes and a shared warning are two tabs. BulkTab Pro's per-product override adds text before or after a shared tab on one product, and its bulk changes add or replace a tab across thousands of products with one-click undo; see [pricing](/pricing/).

## Common problems

### The CSV import puts each nutrition row on a new product

The line breaks inside the cell were not quoted. Spreadsheet apps quote them for you when you add a line break inside a cell (Alt+Enter in Excel, Ctrl+Enter in Google Sheets). Don't build the file by hand in a text editor.

### Allergens show as plain text, not bold

Check that the tags are typed as `<strong>milk</strong>`, not escaped by a page builder or a spreadsheet formula. In BulkTab, select the word and use the editor's bold button instead of typing tags.

### Shoppers can't filter by allergen

A tab is for reading, not filtering. Add a product attribute such as "Free from" with values like "Nuts" and "Gluten", and use WooCommerce's filter blocks for it. Keep the full list in the tab.

## Frequently asked questions

### Should I use product attributes for ingredients?

Use attributes for short values you want to filter by, and a tab for the full ingredients list and nutrition table. Attributes show one value per row and can't hold a formatted list or a table with several columns.

### Can I import ingredients from a spreadsheet?

Yes. With the snippet, use `meta:ingredients` and `meta:nutrition` columns in the WooCommerce product CSV. With BulkTab, edit the BulkTab columns in the same export and import the file back.

### Can every product in a category show the same allergen warning?

Yes. In code, check the product's category inside the filter, as our [size chart guide](/blog/woocommerce-size-chart-tab/) shows. In BulkTab, create one shared tab and choose that category.

### Can variations have different nutrition values?

Not with this snippet or with BulkTab: product tabs belong to the main product, so every variation shows the same tab. For flavours with different values, list each one as a column in the table, or sell them as separate products.
