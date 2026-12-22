<?php
/**
 * @license GNU General Public License v2.0 (GPL-2.0) — see LICENSE
 */
return [
    'pluginVersion' => 'v1.0.3',
    'pluginName' => 'zenX Template Settings',
    'pluginDescription' => 'Admin settings for the zenX commerce template: branding, fonts, colors, labels, feature toggles, optional calculators/visualizer, reCAPTCHA, map, and Ajax pop-up cart.',
    'pluginAuthor' => 'zenX',
    'pluginId' => 0,
    'zcVersions' => ['v220', 'v221', 'v222'],
     'changelog' => 'v1.0.3 2026-12-21: breadcrumb styles in Styles tab - Simple/Pill/Chevron/Slash with link, current-page, background and separator colors, text size, separator character (auto/chevron/slash/arrow/dot/pipe/none), optional home icon, and a live preview that updates before saving; defaults keep the current Simple look, SEO BreadcrumbList structured data untouched. v1.0.2 2026-12-21: fix admin warning banners squeezed into a narrow column on Template Settings - page grid class renamed zenx-layout to zenx-tpl-layout so it no longer collides with the Admin Skin body.zenx-layout class; messageStack banners render full width above the settings again. v1.0.1 2026-12-17: renamed to zenX (ZenxTemplateSettings folder, zenx_template_settings admin page, zcZenxCart/zcZenxQuickview/zcZenxSearchSuggestions Ajax classes (act=zenxCart etc.), zenx-* classes/ids; ZENX_TPL_* settings dual-read legacy JNS_TPL_ keys), with installer migration from the pre-rename registration, admin page and stored setting helpers - settings, tables and data preserved, delete the old plugin folder after installing; v1.0.0 initial release 2026-12-09; Ajax pop-up cart added 2026-12-09; tabbed settings page moved to Tools menu 2026-12-09',
    'pluginGroups' => [],
];
