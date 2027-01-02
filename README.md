# zenX Template Settings v1.0.17

Requires Zen Cart 2.0.0-2.2.3 and PHP 7.4 or higher (use a PHP
version your Zen Cart release supports; tested with PHP 8.3 on
Zen Cart 2.2.3). Source: https://github.com/jimmieJNS/zenx-template-settings

Admin settings for the zenX commerce template: branding (logo/favicon),
fonts, colors, labels, header/footer/homepage layouts, mega menu,
feature toggles, breadcrumb styles (Simple/Pill/Chevron/Slash with colors, size, separator, home icon, and live preview in the Styles tab), optional calculators/visualizer, reCAPTCHA, contact
map, instant search suggestions, Quick View, and the Ajax pop-up cart.

- Admin: Tools > zenX Template Settings (tabbed; Save Settings saves
  every tab together).
- Settings are stored in a hidden configuration group (Zen Cart
  chooses its number) as
  `ZENX_TPL_*` keys on fresh installs. Pre-rename stores keep their
  `JNS_TPL_*` rows: they are dual-read (ZENX_ wins when both exist),
  dual-written on save, and never deleted by the installer (uninstall removes them), so no
  merchant setting is lost in the rename.
- Ajax endpoints (core ajax front controller, POST + securityToken):
  `ajax.php?act=zenxCart&method=add|remove|state`,
  `ajax.php?act=zenxQuickview&method=product`,
  `ajax.php?act=zenxSearchSuggestions&method=suggest`.
  The zenX template detects the installed Ajax class name, so older
  templates calling the pre-rename act names keep working until they
  are updated.
- Editable footer/product-help text blocks are Define Pages:
  `define_zenx_footer_message.php` and `define_zenx_product_help.php`
  (Tools > Define Pages Editor; `{phone}` inserts the linked call-us
  phone). The installer copies any merchant-edited pre-rename
  `define_jns_*` content across and never overwrites existing files.
- Logo/favicon/banner/loader uploads go to the active template's
  `images/` folder (`zenx_bootstrap5/images/` when present, with the
  pre-rename template folder as fallback).

Install via Tools > Plugin Manager. The zip contains `zc_plugins/`;
copy that folder into your store so the plugin lives at
`zc_plugins/ZenxTemplateSettings/v1.0.17/`.

Upgrading straight from v1.0.11: the Store Rules settings
(flooring, plank and accessory words, category numbers, contact
EZ-Page) start blank, because they were fixed in the code before
v1.0.13; fill them in on the Store Rules tab for your store. If an
older version shared configuration group 900 with another plugin,
that other plugin's group may still be marked hidden after
upgrading; unhide it in Admin > Configuration if its settings
page is missing.
Upgrading: upgrade zenX Template Settings first, then zenX
Template. In between, the store keeps working with the older
template. If you use a shipping plugin and the free-shipping bar,
name your free-shipping tags on Cart & Checkout right after
upgrading (the bar stays hidden until you do, so it cannot promise
free shipping on items that do not ship free). Upgrading from the
pre-rename release: install this version, then delete the old
plugin folder.
Uninstall removes the settings (including old `JNS_TPL_` copies) and the admin page.
Uploaded pictures and the two message files in `html_includes/` are kept; delete
them by hand if you no longer want them.

## Changelog

- **v1.0.17** — An HTML code such as `&quot;` typed in a homepage
  slide or a category banner no longer wipes them all (and deletes
  the slide pictures) on save; a packed group that cannot be read
  stops the save with an error and keeps the stored settings and
  pictures. Ordinary SVG logos from Illustrator, Inkscape, Figma
  and Canva are accepted again (XML declaration, plain DOCTYPE,
  editor notes such as Inkscape/Sodipodi/RDF metadata, and
  same-file gradient references like `fill:url(#a)`), while
  script-bearing SVGs are still refused — including UTF-16 files,
  scripts hidden inside editor-note elements, `data-x:href` links,
  and external `url(...)` / `image-set(...)` / CSS-escape
  references in any attribute. Product-card button wording fix
  included: the tile reads "Choose Options" again and the long
  wording is only the pop-up message. The free-shipping bar never
  says "$0.00 away" when the cart has not qualified yet (at least
  one cent, or the smallest unit of the currency). A too-large
  quantity gets its own message instead of "greater than zero".
  The "even lower price" text moved to the language file. A coupon
  for a customer with no address is refused with a message instead
  of a PHP error. Use with zenX Template v1.0.32 or newer; upgrade
  Template Settings first (see above).
- **v1.0.16** — Showcase/showroom stores (prices shown, no selling)
  and customers who may not buy can no longer buy through Quick
  View or the pop-up cart; a customer with authorization status 3
  sees prices again. Pop-up cart coupons check the minimum
  purchase (core's own message) and log no PHP warnings on Zen
  Cart 2.0.x. Free-shipping bar: new **free-shipping tags** setting
  names the product Shipping field values that count (blank by
  default; with zenX Shipping or Advanced Shipper installed the
  bar/banner stays hidden until tags are named, and qualification
  is strictly over the amount, matching the shipping plugin). No
  shipping rule number is assumed any more. Line totals are
  correct in zero-decimal currencies (yen). Searching "0 0" no
  longer errors. Endless or oversized quantities are refused.
  SVG uploads are checked against an element/attribute allowlist.
  Stores with many main categories save without hitting PHP's
  max_input_vars. The configuration group number is chosen by Zen
  Cart instead of fixed at 900 (another plugin's group is never
  hidden or removed). The second-banner button-links setting now
  has a field on the Banner tab. New installs no longer start with
  a shop-specific extra menu category. Storefront pop-up texts
  live in a language file
  (`catalog/includes/languages/english/extra_definitions/lang.zenx_template_settings.php`)
  for translation; a visitor's percent-coupon discount is labelled
  as an estimate until login. The zip now contains `zc_plugins/`.
  Settings page checked in light and dark mode. Use with zenX
  Template v1.0.31; upgrade Template Settings first (see above).
- **v1.0.15** — Hardcoded-audit settings conversion with general defaults and defaults beside fields (see manifest changelog). Use with zenX Template v1.0.31.
- **v1.0.14** — Free-shipping eligibility reads the zenX Shipping tag map (method 1) when zenX Shipping is installed, with Advanced Shipper method 1 as fallback. Use with zenX Template v1.0.30.

- **v1.0.13** — New **Store Rules** tab: flooring category, sold-by-square-foot
  and accessory words, extra menu link, contact EZ-Page, welcome coupon code and
  categories without the free shipping message are now settings. Upgrades keep
  the previous values. Use with zenX Template v1.0.29.

- **v1.0.12** — Security: search text can no longer reach the database as SQL;
  coupon codes are listed only when you choose them (Pop-up cart > coupon
  codes); visitors who may not see prices get none from the search, Quick View
  or pop-up cart. The reCAPTCHA check no longer discards contact messages or new
  accounts. Quick View, suggestions and the pop-up cart use the store's own
  prices and tax. Products priced by attributes can be added. The free shipping
  bar works without Advanced Shipper. Reset no longer leaves a row behind. Long
  accented text no longer breaks a save. New stores start with Roomvo off and a
  newsletter pop-up that promises no discount. Tested on Zen Cart 2.2.3 with
  PHP 8.3.

- **v1.0.11** — Pop-up cart no longer fails on stores without the custom Shipping and ships_from_vendor product columns; settings page now listed under Tools as documented; saving no longer reports a missing catalog category on stores that never picked one; uninstall removes the empty hidden configuration group; minimum-advertised-price message uses the store currency; default newsletter pop-up text no longer promises a coupon code. Free shipping amount for the pop-up cart is now a setting (0 hides the bar); unexpected list input no longer causes PHP errors; direct file requests are refused; calls deprecated in PHP 8.5 removed; help text made store-neutral; settings page stays readable when the computer is in dark mode. Existing settings preserved.

- **v1.0.10** — Shipping estimator note settings on the Cart & Checkout
  tab: `ZENX_TPL_SHIPPING_NOTE_ENABLED` (on by default) turns the
  template's "Shipping look too high?" note off and
  `ZENX_TPL_SHIPPING_NOTE_TEXT` replaces its wording (plain text; HTML
  shows as text; `{phone}` = linked call-us number, `{contact}` =
  linked "contact us"; blank = default wording). These are the
  settings zenX Template v1.0.23 reads. Quick View, pop-up cart and
  search suggestions now show the call-us number (same fallback chain)
  in Call for Price / call messages instead of only the Store phone.
  Installer-seeded Define Pages use the call-us wording. Installer
  seeds the two new settings on install/upgrade; existing settings
  and data are preserved.

- **v1.0.9** — Call-us phone field on the Header & Menu tab
  (`ZENX_TPL_CALL_US_PHONE`, blank by default). The template's
  "call us" sections use it when set; blank falls back to the
  Store phone, then the My Store customer-service/store
  telephone. Validated (digits with + ( ) - . grouping, 7-15
  digits, no letters/extension); invalid input keeps the saved
  value. No other settings or data changes.

- **v1.0.8** — manifest completed to all nine claimed Zen Cart
  releases (2.0.0-2.2.3, including v202/v211/v220) and
  `minZcVersion` 2.0.0 added. No settings or data changes.
