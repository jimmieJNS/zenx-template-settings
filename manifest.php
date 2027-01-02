<?php
/**
 * @license GNU General Public License v2.0 (GPL-2.0) — see LICENSE
 */
return [
    'pluginVersion' => 'v1.0.17',
    'pluginName' => 'zenX Template Settings',
    'pluginDescription' => 'Admin settings for the zenX commerce template: branding, fonts, colors, labels, feature toggles, optional calculators/visualizer, reCAPTCHA, map, and Ajax pop-up cart.',
    'pluginAuthor' => 'zenX',
    'pluginId' => 3107,
    'minZcVersion' => '2.0.0',
    'zcVersions' => ['v200', 'v201', 'v202', 'v210', 'v211', 'v220', 'v221', 'v222', 'v223'],
     'changelog' => 'v1.0.17 2027-01-02: an HTML code such as &quot; typed in a homepage slide or category banner no longer wipes them all (and deletes the slide pictures) on save, and a packed group that cannot be read stops the save with an error and keeps the stored settings and pictures; ordinary SVG logos from Illustrator, Inkscape, Figma and Canva are accepted again (XML declaration, plain DOCTYPE, editor notes, internal gradient references) while script-bearing SVGs are still refused, including UTF-16 files, scripts inside editor-note elements, and external url()/image-set/CSS-escape references in any attribute; product-card button wording fix from the live store included (tile reads Choose Options again, the long wording is only the pop-up message); free-shipping bar never says $0.00 away when the cart has not qualified; too-large quantity gets its own message; the even-lower-price text moved to the language file; a coupon for a customer with no address is refused with a message instead of a PHP error. Use with Template v1.0.32 or newer. v1.0.16 2026-12-31: showcase/showroom stores and customers who may not buy can no longer buy through Quick View or the pop-up cart (prices still show where core shows them); pop-up cart coupons now check the minimum purchase and log no warnings on Zen Cart 2.0.x; free-shipping bar counts only the owner-named Shipping tags (new setting, blank by default; hidden with a shipping plugin until tags are named) and qualifies strictly over the amount with a shipping plugin; pop-up line totals correct in zero-decimal currencies; search for "0 0" no longer errors; endless/oversized quantities refused; SVG uploads checked against an allowlist; many-category stores save without hitting max_input_vars; configuration group number is chosen by Zen Cart, not fixed; second-banner button links setting now has a field; storefront texts moved to a language file; zip now contains zc_plugins/. Use with Template v1.0.31. v1.0.15 2026-12-30: hardcoded-audit settings conversion, general defaults, defaults beside fields. See README.md',
    'pluginGroups' => [],
];
