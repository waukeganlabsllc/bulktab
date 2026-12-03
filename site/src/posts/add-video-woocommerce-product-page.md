---
title: How to Add a Video to a WooCommerce Product Page
description: Show a YouTube, Vimeo or uploaded video on WooCommerce product pages in its own Video tab, with a tested snippet or no code at all.
slug: add-video-woocommerce-product-page
date: 2026-12-03
updated: 2026-12-03
order: 9
query: add video to woocommerce product page
related: add-pdf-woocommerce-product-page, add-custom-product-tab-woocommerce
image: s4
---
To add a video to a WooCommerce product page, put the video link in its own product tab and let WordPress turn it into a player. WooCommerce has no video field, so a `woocommerce_product_tabs` snippet builds a Video tab from a custom field, or BulkTab lets you paste the link into a tab, per product or per category.

## Why a video tab instead of the gallery or description

WooCommerce's product gallery takes images only, and the product data box has no video field. Store owners paste an embed code into the description, and the trouble starts: the code vanishes on save, the player shows in the editor but not on the storefront, or the theme turns it into a plain link. These questions keep coming up on the WordPress.org forums and theme support boards.

A tab avoids most of it. The video sits next to the description instead of inside it, and you can change it without editing the product copy.

Before you choose a method, decide where your videos live:

- **A video site** such as YouTube or Vimeo. You paste the page link and WordPress asks the site for the player.
- **Your own Media Library**, as a `.mp4` or `.webm` file, played by WordPress's built-in player.

Also decide whether each product has its own video, or a whole category shares one, such as an assembly video.

## Option one: add a video tab with code

This snippet adds a "Video" tab to any product whose `product_video` custom field holds at least one web link. Products without a link get no tab:

{{snippet:product-video-tab}}

How to use it:

1. Add the code to a [child theme](https://developer.wordpress.org/themes/advanced-topics/child-themes/)'s `functions.php` file or a code snippets plugin, never the parent theme.
2. Edit a product. If you don't see the **Custom Fields** box, turn it on under **Screen Options** at the top of the screen.
3. Add a field named `product_video`.
4. Paste the video link: the normal YouTube or Vimeo page address, or the file URL from the Media Library. For more than one video, put each link on its own line.
5. Update the product and open the new **Video** tab on the storefront.

YouTube, Vimeo and other supported sites go through WordPress's [embeds](https://wordpress.org/support/article/embeds/) feature, and the result is cached with the product. Links ending in `.mp4` or `.webm` get WordPress's own player. A link WordPress can't embed shows as a plain link; anything that isn't a web address is ignored. The tab sits after Description; change `priority` to move it, or see our guide to [reordering tabs](/blog/rename-reorder-remove-woocommerce-tabs/). WooCommerce's guide to [editing product data tabs](https://woocommerce.com/document/editing-product-data-tabs/) explains how tab priorities work.

We tested it in WordPress Playground with WooCommerce and PHP `8.3`, including Windows line breaks, an empty field, several links, a video file, a YouTube link, plain text and a URL with script tags in it.

The downside: a custom field has no preview, and a video shared by a category must be pasted into every product. You can fill the field in bulk through the CSV import as a `meta:product_video` column; our guide to [bulk editing product tabs with CSV](/blog/bulk-edit-woocommerce-product-tabs-csv/) explains how.

## Option two: add a video with BulkTab, no code

BulkTab is a free plugin for product tabs, with no locked features. A tab can hold text, tables, images, video embeds, links to PDFs and shortcodes, written in the normal WordPress editor.

For a video that is different on every product:

1. Install [BulkTab]({{FREE_URL}}) and activate it.
2. Open the product and go to **Product data → Tabs**.
3. Under **Add a tab**, enter the title "Video" and a line about the video, then click **Update**.
4. The tab now opens in the full editor. Paste the YouTube or Vimeo link on a line of its own, or click **Add Media** and insert a video file from the Media Library.
5. Update the product. Each product can have up to 20 tabs of its own.

{{figure:s4}}

For a video shared by many products, such as an installation guide:

1. Go to **Products → Shared tabs → Add shared tab** and name it, for example "How to install".
2. Paste the video link on a line of its own, and add any written steps below it.
3. Under **Show this tab on**, choose **All products**, or **Products in…** a category, tag or brand. Sub-categories are included.
4. Click **Publish**.

Swap the link in that one shared tab and every product shows the new video on the next page load. New products in the category get the tab automatically, and you can hide it on a single product. The [features page](/features/) shows how shared and per-product tabs work together, and our guide to [adding a PDF to a product page](/blog/add-pdf-woocommerce-product-page/) uses the same steps for manuals.

With the free plugin, a product's own video and a shared video are two tabs. BulkTab Pro's per-product override adds a product's own video before or after the shared one; see [pricing](/pricing/).

## Common problems

### The embed code disappears when you save

WordPress removes `iframe` code when the person saving it isn't allowed to post unfiltered HTML. On a multisite network only super admins have that permission, and a site can turn it off for everyone with the `DISALLOW_UNFILTERED_HTML` setting. Don't paste the embed code; paste the plain video link on its own line and let WordPress build the player.

### The video shows as a plain link

WordPress could not get a player for that link. Check that the video is public, that embedding is allowed on the video site, and that the link is on a line by itself. WordPress stores the result for each link, so update the product after fixing it.

### The video works in the editor but not on the storefront

Some themes and page builders print their own product layout and skip the tabs, or replace embeds with a button. With BulkTab, place the `[bulktab_tabs]` shortcode where the tabs should appear. Our guide to [why product tabs disappear](/blog/woocommerce-product-tabs-disappeared/) covers other causes.

### The video is too wide or too small on phones

Embedded players often keep a fixed width. Add this to your theme's Additional CSS: `.woocommerce-Tabs-panel iframe { width: 100%; height: auto; aspect-ratio: 16 / 9; }`. It works for the snippet's tab and for BulkTab tabs, since BulkTab adds no styles of its own and your theme displays the tabs.

## Frequently asked questions

### Can I put the video in the WooCommerce product gallery instead?

Not without extra code or a theme feature. The core product gallery accepts images only. A tab works with any theme and keeps the video one click away.

### Should I upload the video or use YouTube?

A video site is usually better for anything longer than a short clip: it streams at the right quality for each visitor and doesn't use your hosting space. Upload a file to avoid the site's branding and suggested videos.

### Can I show the same video on every product?

Yes. In code, return the same link for every product instead of reading a custom field. In BulkTab, create a shared tab and choose **All products**.
