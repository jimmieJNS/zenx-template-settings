# zenX Template Settings — Instructions

Version v1.0.0 · Requires Zen Cart 2.2.2 (see note below) · Author: zenX

## What it does

Admin settings for the **zenX commerce template**: branding, fonts, colours, labels, feature toggles, optional calculators/visualizer, reCAPTCHA, map, and Ajax pop-up cart. The settings live in configuration group 900 ("zenX Template") and are edited on **Tools > zenX Template Settings**.

## Requirements

**Requires the zenX template (`jns_bootstrap5`) — this plugin is the settings panel for that template, not a standalone feature.** Without the zenX template installed, the settings have nothing to control. Zen Cart 2.2.2. The template itself is not included in this package.

## Install

1. In your Zen Cart admin, go to **Modules > Plugin Manager**.
2. If the plugin is already listed, skip to step 4. Otherwise, upload the
   plugin folder (`JnsTemplateSettings`) into your store's
   `zc_plugins/` directory, keeping the version folder inside it
   (`zc_plugins/JnsTemplateSettings/v1.0.0/`).
3. In **Modules > Plugin Manager**, find the plugin in the list and click
   **Install**. The installer creates the tables and settings it needs.
4. If your admin profile does not see the new menu item, go to
   **Admin > Admins > Admin Profiles**, edit your profile, and tick the
   new page.
5. Test on a copy of your store first if you can, and take a backup
   (files + database) before installing any plugin.

## Uninstall

Go to **Modules > Plugin Manager**, select the plugin and click
**Uninstall**. Uninstalling removes the plugin's files from the store
and its admin pages. Check the plugin's own notes below for anything
it stores in the database that uninstalling does or does not remove.

## Configure

Settings live on **Tools > zenX Template Settings**, in sections including: Your Store (logo and favicon upload, store details), Site layout (Wide or Boxed), Homepage hero slides (headline, text, button text/link, picture, static banner or slideshow), colours and fonts, header and menu, product page features (including Product Quick View), pop-up cart, calculators, Google reCAPTCHA and Google Map. Each section has its own fields; change a value and save, then check the storefront.

## How to use it

1. Install the zenX template first, then install this plugin.
2. Go to **Tools > zenX Template Settings** and work through the sections.
3. Upload your logo and favicon, set your colours and layout, and turn features on or off.
4. Check the storefront after each section — the settings apply immediately on save.

Day to day: use it whenever you rebrand, change a banner, or turn a feature on or off. There is no per-order work.

## Notes and conflicts

Do not edit the secret keys in Configuration > zenX Template directly — use the settings page, which keeps secrets masked. If you stop using the zenX template, uninstall this plugin too.
## Tested on a clean store

Test-installed Dec 11, 2026 on a fresh Zen Cart 2.2.2 store with only the demo catalog, with the zenX template installed. Fixed a small warning on the settings page (an undefined `position` key when a category banner override had none saved). Verified: changing the accent colour on the settings page saved and showed on the storefront.

---
*zenX plugin for Zen Cart. Install on a test copy of your store first, and keep a backup.*
