<?php
/**
 * @license GNU General Public License v2.0 (GPL-2.0) — see LICENSE
 */
return [
    'pluginVersion' => 'v1.0.15',
    'pluginName' => 'zenX Template Settings',
    'pluginDescription' => 'Admin settings for the zenX commerce template: branding, fonts, colors, labels, feature toggles, optional calculators/visualizer, reCAPTCHA, map, and Ajax pop-up cart.',
    'pluginAuthor' => 'zenX',
    'pluginId' => 0,
    'minZcVersion' => '2.0.0',
    'zcVersions' => ['v200', 'v201', 'v202', 'v210', 'v211', 'v220', 'v221', 'v222', 'v223'],
     'changelog' => 'v1.0.15 2026-12-30: hardcoded-audit: general (blank) package defaults for trade category/word rules, welcome coupon and visualizer categories; new settings for swatch/per-square-foot/area-mode/visualizer category IDs, search price ranges, free-shipping banner wording, shop showcase tiles, calculator tile/underlayment starting values and recently-viewed/cookie-notice days; defaults shown beside fields; upgrades keep saved shop values and no longer seed store-specific category/page IDs. Use with Template v1.0.31. v1.0.14 2026-12-30: free-shipping eligibility reads the zenX Shipping tag map (method 1) when zenX Shipping is installed, Advanced Shipper method 1 as fallback. v1.0.13 2026-12-30: built-in category, page, menu and coupon values are now settings (new Store Rules tab). v1.0.12 2026-12-30: security fixes for search suggestions, coupon listing and login-to-see-prices stores; reCAPTCHA no longer loses messages or accounts; store prices and tax in Quick View, suggestions and pop-up cart; attribute-priced products can be added. See README.md.',
    'pluginGroups' => [],
];
