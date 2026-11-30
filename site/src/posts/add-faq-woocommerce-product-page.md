---
title: How to Add an FAQ Tab to WooCommerce Product Pages
description: Answer shoppers' questions on WooCommerce product pages with an FAQ tab, per product or shared by a whole category, with a snippet or no code.
slug: add-faq-woocommerce-product-page
date: 2026-11-30
updated: 2026-11-30
order: 8
query: add faq to woocommerce product page
related: add-custom-product-tab-woocommerce, woocommerce-size-chart-tab
image: s1
---
To add an FAQ to a WooCommerce product page, put the questions and answers in their own product tab. WooCommerce has no FAQ field, so either a `woocommerce_product_tabs` snippet builds the tab from a custom field, or BulkTab lets you write it in the editor, per product or once for a whole category.

## Why an FAQ belongs in a product tab

Shoppers ask the same questions before they buy: does it fit, is it waterproof, what's in the box, can I return it. Answering them on the product page saves support emails and lost sales. Putting them in the description buries them, and a separate FAQ page means the shopper has to leave the product to find it.

WooCommerce gives every product a Description, Additional information and Reviews tab, but no FAQ tab and no field to type questions into. That is why store owners find an "FAQ" tab in a theme demo and then can't find where to edit it. You have to add the tab yourself.

Before you choose a method, sort your questions into two groups:

- **Questions about one product**, such as "Does this jacket fit over a hoodie?" Each product needs its own answers.
- **Questions that apply to many products**, such as delivery times, returns or care for a whole category. Write those once and show them everywhere they apply, so one change updates every product.

Most stores need both. Copying the returns question into hundreds of products is how answers go out of date.

## Option one: add an FAQ tab with code

This snippet adds an "FAQ" tab to any product whose `product_faq` custom field has at least one question with an answer. Products without questions get no tab:

{{snippet:product-faq-tab}}

How to use it:

1. Add the code to a [child theme](https://developer.wordpress.org/themes/advanced-topics/child-themes/)'s `functions.php` file or a code snippets plugin, never the parent theme.
2. Edit a product. If you don't see the **Custom Fields** box, turn it on under **Screen Options** at the top of the screen.
3. Add a field named `product_faq`.
4. Type the question on one line and the answer on the lines below it. Leave a blank line before the next question.
5. Update the product and open the new **FAQ** tab on the storefront.

Each question is a `details` element, so it opens and closes like an accordion with no JavaScript, and questions stay readable with every theme. Questions are escaped; answers allow the same basic HTML as a post, such as bold text and links. The tab sits after Additional information and before Reviews; change `priority` to move it. WooCommerce's guide to [editing product data tabs](https://woocommerce.com/document/editing-product-data-tabs/) explains how tab priorities work.

We tested it in WordPress Playground with WooCommerce and PHP `8.3`, including Windows line breaks, extra blank lines, an empty field, a question without an answer and script tags in both fields.

The downside: a custom field is a plain text box with no preview, and a shared question such as your returns policy still has to be pasted into every product. You can fill the field in bulk through the CSV import as a `meta:product_faq` column; our guide to [bulk editing product tabs with CSV](/blog/bulk-edit-woocommerce-product-tabs-csv/) explains how.

## Option two: add FAQs with BulkTab, no code

BulkTab is a free plugin for product tabs, with no locked features. Tabs are written in the normal WordPress editor, so you see the formatting as you type.

For questions about one product:

1. Install [BulkTab]({{FREE_URL}}) and activate it.
2. Open the product and go to **Product data → Tabs**.
3. Under **Add a tab**, enter the title "FAQ" and the questions and answers, then click **Update**. Format each question as a heading or in bold so shoppers can scan the list.
4. Update the product. Each product can have up to 20 tabs of its own.

{{figure:s4}}

For questions shared by many products, such as delivery and returns:

1. Go to **Products → Shared tabs → Add shared tab** and name it, for example "Ordering FAQ".
2. Write the questions and answers once.
3. Under **Show this tab on**, choose **All products**, or **Products in…** a category, tag or brand. Sub-categories are included.
4. Click **Publish**.

When your returns window changes, edit that one shared tab and every product shows the new answer on the next page load. New products in the category get the tab automatically, and you can hide it on a single product without touching the rule. The [features page](/features/) shows how shared and per-product tabs work together.

### One FAQ tab instead of two

With the free plugin, product questions and shared questions are two tabs. If you want them in one tab, BulkTab Pro adds a per-product override of a shared tab: keep the shared questions and add a product's own questions before or after them. See [pricing](/pricing/).

## Common problems

### The theme shows an FAQ tab, but there's nowhere to edit it

Some themes and demo imports add an FAQ tab with their own field or page builder template. Check the theme's documentation for where it stores the answers. If it doesn't say, remove that tab and use one of the options above, so your questions don't depend on the theme.

### The FAQ tab doesn't show on the product

In code, check that the field name is exactly `product_faq` and that each question has an answer on the line below it. In BulkTab, empty tabs are hidden automatically. If your theme or page builder uses its own product layout, place the `[bulktab_tabs]` shortcode where the tabs should appear. Our guide to [why product tabs disappear](/blog/woocommerce-product-tabs-disappeared/) covers other causes.

### The FAQ tab is in the wrong position

Tabs are ordered by priority. Change the number in the snippet, or drag the tabs into order under **Products → Tab settings** in BulkTab. Our guide to [renaming, reordering and removing tabs](/blog/rename-reorder-remove-woocommerce-tabs/) has the details.

### Questions are in the wrong language on translated products

The translated product needs its own answers. BulkTab tab titles and content are translatable with WPML and Polylang.

## Frequently asked questions

### Do I need a plugin to add an FAQ to a WooCommerce product?

No. The snippet above adds an FAQ tab from a custom field. A plugin helps when many products share the same questions, or when the people writing the answers don't edit PHP.

### Will FAQ schema markup get my product page FAQ rich results?

No. Google stopped showing FAQ rich results in Search in May 2026, according to its [Search documentation updates](https://developers.google.com/search/updates). The questions still help shoppers, and search engines read them as normal page text.

### Can I show the same FAQ on every product?

Yes. In code, return the same questions for every product instead of reading a custom field. In BulkTab, create a shared tab and choose **All products**.

### Should product questions go in the FAQ tab or the description?

Keep the description for what the product is and does. Put questions shoppers ask before buying, such as fit, compatibility and returns, in the FAQ tab, so they're easy to find and update.
