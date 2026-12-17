---
title: How to Add a Contact Form to a WooCommerce Product Page
description: Let shoppers ask about a product without leaving the page: an "Ask a question" tab with a contact form, with a tested snippet or no code.
slug: add-contact-form-woocommerce-product-page
date: 2026-12-17
updated: 2026-12-17
order: 13
query: add contact form to woocommerce product page
related: add-faq-woocommerce-product-page, add-custom-product-tab-woocommerce
image: s1b
---
To add a contact form to a WooCommerce product page, put it in its own "Ask a question" product tab, so shoppers can ask without leaving the product. A `woocommerce_product_tabs` snippet adds a small form that emails you the product name and link, or BulkTab adds a tab holding your form plugin's shortcode, with no code.

## Why a product contact form is harder than it looks

Shoppers with a question about one product, such as whether a part fits, whether a colour is back in stock or whether you can do a bulk price, rarely go looking for your contact page. If the form is right there on the product, they ask.

Adding the form is easy. Knowing which product the question is about is the part that trips people up. On the WordPress.org forums, one store owner wrote that ["the product name is not being fetched in the email that we receive as admin"](https://wordpress.org/support/topic/how-to-fetch-product-name-to-contact-form-mail-body/) after a form plugin update broke their custom code. [Another](https://wordpress.org/support/topic/add-dynamically-product-name-contact-form-7/) asked how to fill the product name into a form without adding yet another plugin, and [a third](https://wordpress.org/support/topic/how-to-send-the-product-title-to-an-external-form/) wanted a button on every product that opened one shared form with the product name already filled in.

A product tab solves the placement problem: WooCommerce already gives every product a row of tabs, and an extra tab keeps the form out of the way until someone needs it. The [WooCommerce guide to product data tabs](https://woocommerce.com/document/editing-product-data-tabs/) explains how the default Description, Additional information and Reviews tabs work.

Before you start, decide two things:

- **Where questions should go.** One inbox, usually the store's admin email, is simplest.
- **Which products need the form.** Every product, or only products people ask about, such as made-to-order or trade items.

## Option one: a contact form tab with code

This snippet adds an "Ask a question" tab to every product with a short form: name, email and question. Each question is emailed to the address under **Settings → General** with the product name, SKU and link, and Reply-To set to the shopper, so you can answer straight from your inbox. A hidden field catches most spam bots, and a message at the top of the page confirms the question was sent:

{{snippet:product-enquiry-tab}}

How to use it:

1. Add the code to a [child theme](https://developer.wordpress.org/themes/advanced-topics/child-themes/)'s `functions.php` file or a code snippets plugin, never the parent theme.
2. Check the admin email under **Settings → General**. That is where questions are sent.
3. Open any product on the storefront, click **Ask a question** and send yourself a test question.
4. To hide the tab on one product, open **Custom Fields** on that product (enable it under **Screen Options** if you don't see it) and add `hide_enquiry_tab` with the value `yes`.
5. To move the tab next to Description, change the priority in the code from `40` to `15`.

We tested it in WordPress Playground with WooCommerce and PHP `8.3`: simple and variable products, a product with the tab hidden, a valid question (one email with the product name, SKU and link), a missing or invalid email, an empty question, an email address with a line break added to inject a header (rejected), the hidden spam field filled in (no email sent), a draft or deleted product, a mail server failure (error message shown), a logged-in customer with and without a valid security token, and quotes and HTML in the question, which arrive as plain text.

The downside: the form is fixed in code. Adding a phone field, a file upload or a captcha means editing PHP, and the email only goes to one address.

## Option two: a contact form tab with BulkTab, no code

If you already use a form plugin, you don't need a second form. BulkTab is a free plugin for product tabs, with no locked features, and its tabs can hold shortcodes, so your existing form can sit in a tab on every product:

1. Install [BulkTab]({{FREE_URL}}) and activate it.
2. Copy your form's shortcode from your form plugin.
3. Go to **Products → Shared tabs** and click **Add shared tab**.
4. Title the tab "Ask a question", add a line of text if you like, and paste the shortcode below it.
5. Under **Show this tab on**, choose **All products**, or **Products in…** a category, tag or brand, such as made-to-order items. Sub-categories are included.
6. Publish. Every matching product shows the tab, and new products in that category get it automatically.

{{figure:s1b}}

To leave the form off a single product, open its **Product data → Tabs** panel and hide the shared tab there, without changing the rule. Store-wide, you can also rename or reorder tabs under **Products → Tab settings**, for example to put "Ask a question" right after Description.

To see which product a question came from, use your form plugin's option to include the page title or page address in the notification email. Because the form sits on the product page, that is the product.

BulkTab Pro adds combined rules, such as a whole category but not products with a chosen tag, and bulk changes with one-click undo. See [pricing](/pricing/), or the [features page](/features/) for everything a tab can hold.

## Common problems

### Test questions never arrive

WordPress sends mail through your server, and many hosts don't deliver it reliably. Check your spam folder first, then set up an SMTP plugin or your host's mail service so WordPress sends through a real mailbox. The snippet shows an error message when WordPress reports a failed send, but it can't see mail that is lost later.

### The tab doesn't show at all

Some themes and page builders replace WooCommerce's product template and never print the tabs. Our guide to [missing product tabs](/blog/woocommerce-product-tabs-disappeared/) covers theme and builder fixes, including BulkTab's `[bulktab_tabs]` shortcode.

### Logged-in customers see "could not be sent"

The snippet checks a security token for logged-in users. If your page cache serves cached pages to logged-in customers, that token goes stale. Most caching tools skip logged-in users by default; turn that option back on.

## Frequently asked questions

### Can I use my form plugin's form in the code option?

Yes. In the snippet's callback, replace the form HTML with `echo do_shortcode( '[your-form-shortcode]' );` and remove the handler. Your form plugin then sends the email, so set it up to include the page title or address.

### How do I know which product a question is about?

The snippet puts the product name, SKU and link at the top of every email. With a form plugin, add its page title or page address field to the notification email.

### Can I show the form only on some products?

Yes. In code, check the product's category inside the filter and return the tabs unchanged when it doesn't match, as our [custom tab guide](/blog/add-custom-product-tab-woocommerce/) explains. In BulkTab, pick a category, tag or brand under **Show this tab on**.

### Should questions go in an FAQ instead?

Use both. When the same question keeps coming in, answer it once in an FAQ tab so the next shopper doesn't need to ask. Our [FAQ tab guide](/blog/add-faq-woocommerce-product-page/) shows how.
