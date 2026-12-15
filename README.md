# zenX Template Settings (v1.0.0)

Admin settings for the zenX commerce template (`jns_bootstrap5`): branding/logo/favicon uploads, fonts, colors, style variants, header/footer/homepage sections, labels, feature toggles, Ajax pop-up cart, Quick View, instant search suggestions, optional calculators/visualizer toggles, reCAPTCHA, Google Map, GA4 and Google reviews settings. Most visual settings only take effect with the zenX template; the pop-up cart/Quick View/search Ajax endpoints and reCAPTCHA/map observer also work with other templates that call them. Optional data (cross-sell `products_xsell`, Advanced Shipper custom-field table, MAP/barcode/Shipping product columns, template helper functions) is used only when present.

Requirements: Zen Cart 2.2.0–2.2.2, PHP 8.x. Encapsulated plugin — no core files are edited.

## Install

1. Back up your store files and database.
2. Unzip the package and copy the `JnsTemplateSettings` folder into your store so the plugin files sit at exactly `zc_plugins/JnsTemplateSettings/v1.0.0/` (i.e. `zc_plugins/JnsTemplateSettings/v1.0.0/manifest.php` must exist). Do not copy the `admin/` or `catalog/` folders into your store root — encapsulated plugins load from `zc_plugins/` only.
3. In Zen Cart admin go to **Modules > Plugin Manager**, find **zenX Template Settings** (v1.0.0), and click **Install**, then make sure it shows as enabled/installed.
4. Grant the plugin's admin page (if any) to other admin profiles under Admin Access if needed; the superuser profile is granted automatically.

## Configure

Tools > zenX Template Settings. 200 keys, all `JNS_TPL_*` in hidden group `zenX Template`. Defaults are generic: phone/hours/address blank, newsletter pop-up text has no discount code, Roomvo/Google reviews/catalog downloads/map/reCAPTCHA/GA4 off or blank until you configure them, pop-up-cart free-shipping progress threshold 0 (disabled — set `JNS_TPL_FREE_SHIPPING_THRESHOLD` to your threshold to show it). Logo/favicon/banner uploads are written into `includes/templates/jns_bootstrap5/images/`; install the zenX template first for uploads and visual settings. On install, `define_jns_product_help.php`/`define_jns_footer_message.php` are created only inside html_includes directories that already exist and only if absent (edit via Tools > Define Pages Editor).

## Upgrade

1. Back up files and database.
2. Copy the new version folder alongside the old one (`zc_plugins/JnsTemplateSettings/<new-version>/`), then in **Modules > Plugin Manager** install/upgrade to the new version. Do not uninstall first — uninstalling removes settings (see below).
3. After Plugin Manager shows the new version installed, the old version folder may be deleted.
4. Reinstalling this same version (v1.0.0): replace the files in `zc_plugins/JnsTemplateSettings/v1.0.0/` and re-run Install in Plugin Manager if prompted; existing data and settings are preserved (installers are idempotent and never overwrite existing configuration values).

## Uninstall

In **Modules > Plugin Manager**, click **Uninstall** for zenX Template Settings, then optionally delete the `zc_plugins/JnsTemplateSettings/v1.0.0/` folder. No core files were edited, so nothing else needs reverting.

### Data retained on uninstall

No plugin tables. Retained: the `zenX Template` configuration group, uploaded logo/favicon/banner/loader images in the template images folder, and any `define_jns_*.php` Define Pages files created. All `JNS_TPL_*` keys (including stored reCAPTCHA/Maps/Places secrets and GA4 ID) and the admin page registration are removed.

## Purge (delete retained data permanently)

Only do this after uninstalling, with a fresh database backup. In the SQL below replace `<DB_PREFIX>` with your store's table prefix from `includes/configure.php` (`DB_PREFIX`, often empty — then just remove the placeholder).

```sql
DELETE FROM `<DB_PREFIX>configuration` WHERE configuration_key LIKE 'JNS_TPL_%';
DELETE FROM `<DB_PREFIX>configuration_group` WHERE configuration_group_title = 'zenX Template';
-- Then delete uploaded images from includes/templates/jns_bootstrap5/images/ and
-- define_jns_product_help.php / define_jns_footer_message.php from your html_includes folders if unwanted.
```

Also remove any leftover admin-page rows if present: `DELETE FROM `<DB_PREFIX>admin_pages` WHERE page_key LIKE 'toolsJns%';` — only for this plugin's page key, and only if you are sure no other zenX plugin uses it.

## External services

Only services you enable and configure, all off/blank by default: Google reCAPTCHA (`www.google.com/recaptcha/api.js` in the browser and server-side `siteverify` with your secret + customer token/IP), Google Maps embed iframe (`www.google.com/maps/embed` or `maps.google.com`, URL you paste; optional Maps API key stored for template use), Google Analytics 4 / Google Customer Reviews / Google Places (IDs/keys you enter are used by the zenX template; this plugin itself makes no GA/Places call), Roomvo visualizer (toggle/position/locale stored for the template; no call from this plugin), and Google Fonts if the template loads a selected font. No other external service.

## Notes

No core files are edited. Ajax endpoints: `ajax.php?act=jnsCart`, `act=jnsQuickview`, `act=jnsSearchSuggestions` (POST + securityToken).

## License

GPL-2.0 — see LICENSE.
