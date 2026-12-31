<?php
/** @license GNU General Public License v2.0 (GPL-2.0) — see LICENSE */
/** Allow pasted Google Maps iframe code to reach our validator intact.
 *  The admin page extracts only a validated Google embed src and stores
 *  nothing else; raw HTML is never stored or rendered. */
if (!defined('IS_ADMIN_FLAG')) { die('Illegal Access'); }
if (class_exists('AdminRequestSanitizer')) {
    $sanitizer = AdminRequestSanitizer::getInstance();
    $sanitizer->addComplexSanitization([
        'ZENX_TPL_MAP_EMBED_URL' => ['sanitizerType' => 'NULL_ACTION', 'method' => 'post', 'pages' => ['zenx_template_settings']],
        // Mega menu arrays are whitelist-validated in zenx_template_settings.php.
        'zenx_mega_banner_override' => ['sanitizerType' => 'NULL_ACTION', 'method' => 'post', 'pages' => ['zenx_template_settings']],
        'zenx_nav_visible' => ['sanitizerType' => 'NULL_ACTION', 'method' => 'post', 'pages' => ['zenx_template_settings']],
        // Packed JSON for category-sized groups (max_input_vars):
        // whitelist-validated in zenx_template_settings.php.
        'zenx_nav_visible_json' => ['sanitizerType' => 'NULL_ACTION', 'method' => 'post', 'pages' => ['zenx_template_settings']],
        'zenx_catalog_categories_json' => ['sanitizerType' => 'NULL_ACTION', 'method' => 'post', 'pages' => ['zenx_template_settings']],
        'zenx_mega_banner_override_json' => ['sanitizerType' => 'NULL_ACTION', 'method' => 'post', 'pages' => ['zenx_template_settings']],
        'zenx_home_slides_json' => ['sanitizerType' => 'NULL_ACTION', 'method' => 'post', 'pages' => ['zenx_template_settings']],
    ]);
}
