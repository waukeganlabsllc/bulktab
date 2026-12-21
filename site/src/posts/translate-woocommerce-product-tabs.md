---
title: How to Translate WooCommerce Product Tabs
description: Custom tabs missing or stuck in one language on a multilingual store? Translate WooCommerce product tabs with WPML or Polylang, with code or no code.
slug: translate-woocommerce-product-tabs
date: 2026-12-21
updated: 2026-12-21
order: 14
query: translate woocommerce product tabs
related: add-custom-product-tab-woocommerce, rename-reorder-remove-woocommerce-tabs
image: s4
---
To translate WooCommerce product tabs, store each tab's title and content in fields your translation plugin knows about, so WPML or Polylang can translate them with the rest of the product. A `woocommerce_product_tabs` snippet does that and falls back to the original language until a tab is translated, or BulkTab handles it with no code.

## Why product tabs get lost in translation

With WPML or Polylang, every translated product is its own product. The description and title travel with it, but custom tabs are stored wherever the theme or plugin that added them chose to store them. If the translation plugin doesn't know about that storage, the tab never reaches the translation screen.

The WPML forums are full of this. One store owner wrote that ["the custom tabs don't show in the translation menu"](https://wpml.org/forums/topic/woocommerce-tabs-are-not-translating). [Another](https://wpml.org/forums/topic/translation-not-working-on-tabs-in-product-page) said: "I am trying to translate the tabs in my product pages, but they won't translate." A [third](https://wpml.org/forums/topic/one-custom-tab-is-missed-on-translated-products-pages) found one tab simply missing on the Latvian version of every product.

There are really three separate problems:

- **The tab content can't be translated**, because the translation plugin doesn't see the field it lives in.
- **The tab disappears on translated products**, because the translation was created before the tab had content, or the field was never copied.
- **The default tab names stay in English.** Description, Additional information and Reviews come from WooCommerce's own language files, as the [WooCommerce guide to product data tabs](https://woocommerce.com/document/editing-product-data-tabs/) explains.

## Option one: translatable tabs with code

This snippet adds a tab whose title and content come from two custom fields on the product, `extra_tab_title` and `extra_tab_content`. Each translated product reads its own fields. If a translation has no tab content yet, the tab shows the default-language content instead of vanishing:

{{snippet:translated-product-tab}}

The fallback uses the `wpml_default_language` and `wpml_object_id` hooks. WPML provides them, and Polylang provides the same hooks, so one snippet covers both. Without a translation plugin, the tab just reads the product's own fields.

Next, tell your translation plugin that the fields hold text to translate, using a small language configuration file:

```xml
<wpml-config>
	<custom-fields>
		<custom-field action="translate">extra_tab_title</custom-field>
		<custom-field action="translate">extra_tab_content</custom-field>
	</custom-fields>
</wpml-config>
```

How to use it:

1. Add the PHP to a [child theme](https://developer.wordpress.org/themes/advanced-topics/child-themes/)'s `functions.php` file or a code snippets plugin.
2. With WPML, paste the XML into the **Custom XML Configuration** tab under **WPML → Settings**, as the [WPML guide to language configuration files](https://wpml.org/documentation/support/language-configuration-files/) describes. With Polylang, save it as `wpml-config.xml` in a `wp-content/polylang` folder, the place [Polylang's documentation](https://polylang.pro/doc/the-wpml-config-xml-file/) recommends.
3. On a product in your main language, open **Custom Fields** (enable it under **Screen Options** if you don't see it) and add `extra_tab_title` and `extra_tab_content`.
4. Translate the product. In WPML the fields appear in the translation editor. Polylang copies them into a new translation once, and you then edit them in each language.
5. To move the tab, change the priority from `25`: lower numbers sit further left.

We tested it in WordPress Playground with WooCommerce, Polylang and PHP `8.3`: a product translated in both languages, a translation with no tab fields (falls back to the original title and content), a translation with a title but no content (falls back to both, so the title and content never mix languages), an empty tab in every language (no tab), a tab only on the translation, an untranslated product, a variable product, HTML in the content (allowed tags kept, scripts removed), and the same products with no translation plugin. We also confirmed that Polylang reads the XML, copies the fields into a new translation and leaves them out of custom-field synchronisation, so each language keeps its own text.

The downside: you get one extra tab per product, edited in plain custom fields, and a shared tab such as Shipping still has to be typed into every product in every language.

## Option two: translated tabs with BulkTab, no code

BulkTab is a free plugin for product tabs, with no locked features, and it works with WPML and Polylang out of the box. Tab titles and content are translatable, and its fields are already registered with both plugins:

1. Install [BulkTab]({{FREE_URL}}) and activate it.
2. Add tabs in your main language: the product's own tabs in its **Product data → Tabs** panel, and shared tabs under **Products → Shared tabs**.
3. Translate the product with your translation plugin. The product's own tab titles and content are translated with it.
4. Translate each shared tab, such as Shipping or a Size guide, once per language. Every translated product in the matching categories shows that translation.
5. Until a shared tab is translated, translated products show it in the original language. It never silently goes missing.

{{figure:s4}}

The tab layout, and which shared tabs a product attaches or hides, are copied to its translations, so you set them up once rather than per language. You can rename the default tabs too, for example Description to "Details", under **Products → Tab settings**; our guide to [renaming and reordering tabs](/blog/rename-reorder-remove-woocommerce-tabs/) shows how.

BulkTab Pro adds combined rules and bulk changes with one-click undo for large catalogs. See [pricing](/pricing/), or the [features page](/features/) for everything a tab can hold.

## Common problems

### The tab is missing on translated products

The translation was probably created before the tab had content, or the field isn't set to translate. With the snippet, the fallback shows the original until you translate it. Otherwise, check the field's translation setting, then update the translation.

### Description and Reviews still show in English

Those names come from WooCommerce's language files. Set the site or user language under **Settings → General**, then install translations under **Dashboard → Updates**. Renamed tab titles are translated by your translation plugin instead.

### Editing a translation changes every language

That is synchronisation: the field is set to copy, which keeps every language identical. Set it to translate, as in the XML above.

### The tabs don't show at all

Some themes and page builders never print the tabs. Our guide to [missing product tabs](/blog/woocommerce-product-tabs-disappeared/) covers the fixes.

## Frequently asked questions

### Why use custom fields instead of a translatable string?

A string, such as a tab title in your theme's code, is the same on every product. Custom fields let each product, in each language, carry its own tab text, which is what product tabs usually need.

### Can I translate tabs I already added to hundreds of products?

Yes. Translate them product by product in your translation plugin, or, for tabs that repeat across products, turn them into one shared tab per language. Our [custom tab guide](/blog/add-custom-product-tab-woocommerce/) explains shared tabs.

### What happens if a shared tab has no translation yet?

In BulkTab, translated products show the original-language version until you add a translation. The snippet does the same for its tab.

### Does this work with block themes?

Yes. Both options add tabs through WooCommerce's standard filter, which classic themes and the default Product Details block both use.
