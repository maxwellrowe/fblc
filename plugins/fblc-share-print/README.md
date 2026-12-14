# FBLC Share & Print

Activate **FBLC Share & Print** in WordPress → Plugins. Defaults apply immediately
to individual posts, with Print and Share centered at the top of the article body
(below the theme's title), and the requested sharing prompt at the bottom.

**Settings → FBLC Share & Print** controls automatic post types, top/bottom
placements, printing, sharing destinations, and the prompt.
Facebook, LinkedIn, X (Twitter), WhatsApp, Reddit, Bluesky, Threads, Pinterest,
Email, and Copy Link are included in that order. Existing 1.0 settings adopt this
list automatically while retaining other preferences. Later sharing selections
saved in 1.1 are respected. Pinterest includes the featured image when available;
without one, image selection depends on Pinterest finding images on the page.
Bluesky and Threads use generic cloud/@ icons because Tower’s bundled Font Awesome
predates their brand icons. Links use the current site's
permalink, so staging shares point to staging.

## Shortcodes

```
[fblc_share_print]
[fblc_share_print placement="top"]
[fblc_share_print placement="bottom"]
```

Add to a post/page or a WPBakery text block. A shortcode in the saved article
content suppresses automatic controls on that article, so place both top and
bottom shortcodes if desired. Shortcodes render only on singular, unlocked views.
Widget/template shortcodes can render controls but do not suppress automatic
article placements. Article-only print styling requires the content wrapper
created by the main `the_content` filter; otherwise the browser prints the page.

## Printing and existing plugins

Print calls **`window.print()`**: the browser's standard dialog, including its
Save as PDF destination where available. No PrintFriendly service or external
print window is used. Print styles include the title, date, site name, URL, and
current article body, excluding site chrome. Paginated posts print the currently
displayed page. Ctrl/Cmd+P uses the same article print styles when available.

Tower sharing and PrintFriendly are managed separately and are already disabled
on this site. This plugin does not hide or modify their controls.

Uses Tower's existing `icon-*` Font Awesome classes with visible text labels;
no font package, social SDK, cookies, or third-party script is loaded. Labels
remain usable with another theme, although its icons may be absent. The share
disclosure and social/email links work without JavaScript; Print and Copy link
require JavaScript. Menus support keyboard navigation, Escape, and outside clicks.

## Staging acceptance checks

- Activate the plugin and view a normal post on desktop and mobile.
- Confirm only one top toolbar and one bottom prompt appear.
- Check each share destination and the encoded title (including titles with `<br>`).
- Open/close both menus by keyboard; test copy success and denied clipboard access.
- Print and cancel; confirm title/body appear, header/sidebar/footer do not, and the
  normal page is restored. Check a long article with tables/images in print preview.
- Confirm archives, WooCommerce products, and LearnDash screens stay unchanged by
  default. Test a page with a shortcode and each settings toggle.

Run `php tests/share-print.php` and `node tests/share-print-js.cjs` from the
repository root. These use WordPress and DOM stubs; they do not substitute for a
live WordPress/theme check. Local PHP syntax was checked with PHP 8.0; the supplied
site report lists PHP 8.4. A live browser/print-preview check is still required.
