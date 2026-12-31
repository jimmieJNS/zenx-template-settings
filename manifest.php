<?php
/**
 * @license GNU General Public License v2.0 (GPL-2.0) — see LICENSE
 */
return [
    'pluginVersion' => 'v1.0.16',
    'pluginName' => 'zenX Template Settings',
    'pluginDescription' => 'Admin settings for the zenX commerce template: branding, fonts, colors, labels, feature toggles, optional calculators/visualizer, reCAPTCHA, map, and Ajax pop-up cart.',
    'pluginAuthor' => 'zenX',
    'pluginId' => 0,
    'minZcVersion' => '2.0.0',
    'zcVersions' => ['v200', 'v201', 'v202', 'v210', 'v211', 'v220', 'v221', 'v222', 'v223'],
     'changelog' => 'v1.0.16 2026-12-31: showcase/showroom stores and customers who may not buy can no longer buy through Quick View or the pop-up cart (prices still show where core shows them); pop-up cart coupons now check the minimum purchase and log no warnings on Zen Cart 2.0.x; free-shipping bar counts only the owner-named Shipping tags (new setting, blank by default; hidden with a shipping plugin until tags are named) and qualifies strictly over the amount with a shipping plugin; pop-up line totals correct in zero-decimal currencies; search for "0 0" no longer errors; endless/oversized quantities refused; SVG uploads checked against an allowlist; many-category stores save without hitting max_input_vars; configuration group number is chosen by Zen Cart, not fixed; second-banner button links setting now has a field; storefront texts moved to a language file; zip now contains zc_plugins/. Use with Template v1.0.31. v1.0.15 2026-12-30: hardcoded-audit settings conversion, general defaults, defaults beside fields. See README.md',
    'pluginGroups' => [],
];
