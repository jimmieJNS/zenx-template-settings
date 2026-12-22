# zenX Template Settings v1.0.3

Admin settings for the zenX commerce template: branding (logo/favicon),
fonts, colors, labels, header/footer/homepage layouts, mega menu,
feature toggles, breadcrumb styles (Simple/Pill/Chevron/Slash with colors, size, separator, home icon, and live preview in the Styles tab), optional calculators/visualizer, reCAPTCHA, contact
map, instant search suggestions, Quick View, and the Ajax pop-up cart.

- Admin: Tools > zenX Template Settings (tabbed; Save Settings saves
  every tab together).
- Settings are stored in hidden configuration group 900 as
  `ZENX_TPL_*` keys on fresh installs. Pre-rename stores keep their
  `JNS_TPL_*` rows: they are dual-read (ZENX_ wins when both exist),
  dual-written on save, and never deleted by the installer, so no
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
  (Tools > Define Pages Editor; `{phone}` inserts the linked header
  phone). The installer copies any merchant-edited pre-rename
  `define_jns_*` content across and never overwrites existing files.
- Logo/favicon/banner/loader uploads go to the active template's
  `images/` folder (`zenx_bootstrap5/images/` when present, with the
  pre-rename template folder as fallback).

Install via Tools > Plugin Manager. Upgrading from the pre-rename
release: install this version, then delete the old plugin folder.
Uninstall removes the settings and admin page.
