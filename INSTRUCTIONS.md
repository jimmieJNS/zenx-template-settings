# zenX Template Settings — Instructions

This is the settings panel for the **zenX commerce template** and is
meant to be installed together with that template. Without the zenX
template its settings have nothing to control, and its Ajax endpoints
(pop-up cart, Quick View, search suggestions) are called by the
template.

## Install
1. Install the zenX template first and select it in
   Admin > Tools > Template Selection.
2. Copy `ZenxTemplateSettings` into `zc_plugins/` so the plugin lives
   at `zc_plugins/ZenxTemplateSettings/v1.0.14/`.
3. Admin > Modules > Plugin Manager > install **zenX Template Settings**.
4. Admin > Tools > zenX Template Settings (tabbed; Save Settings saves
   every tab together): branding (logo/favicon), fonts, colors,
   labels, header/footer/homepage layouts, mega menu, feature
   toggles, breadcrumb styles (Styles tab, with live preview), optional calculators/visualizer, reCAPTCHA, contact map,
   Header & Menu > Call-us phone (optional; blank uses the Store
   phone, then the My Store telephone), Cart & Checkout > Shipping
   estimator note on/off and wording (plain text; `{phone}` and
   `{contact}` placeholders; blank wording = default),
   the free shipping amount shown in the pop-up cart (Cart & Checkout;
   0 hides the bar), instant search suggestions, Quick View and the Ajax pop-up cart.
   Logo/favicon/banner uploads go to the active template's `images/`
   folder. Footer/product-help text blocks are Define Pages
   (`define_zenx_footer_message.php`, `define_zenx_product_help.php`)
   edited in Tools > Define Pages Editor.

## Uninstall / purge
Uninstall removes the settings and admin page. Uploaded logo/banner
images and edited Define Pages files are left in place; delete them
manually if you want a complete purge.

## License
GPL-2.0 — see LICENSE.
