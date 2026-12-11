<?php
/** Allow pasted Google Maps iframe code to reach our validator intact.
 *  The admin page extracts only a validated Google embed src and stores
 *  nothing else; raw HTML is never stored or rendered. */
if (!defined('IS_ADMIN_FLAG')) { die('Illegal Access'); }
if (class_exists('AdminRequestSanitizer')) {
    $sanitizer = AdminRequestSanitizer::getInstance();
    $sanitizer->addComplexSanitization([
        'JNS_TPL_MAP_EMBED_URL' => ['sanitizerType' => 'NULL_ACTION', 'method' => 'post', 'pages' => ['jns_template_settings']],
        // Mega menu arrays are whitelist-validated in jns_template_settings.php.
        'jns_mega_banner_override' => ['sanitizerType' => 'NULL_ACTION', 'method' => 'post', 'pages' => ['jns_template_settings']],
        'jns_nav_visible' => ['sanitizerType' => 'NULL_ACTION', 'method' => 'post', 'pages' => ['jns_template_settings']],
    ]);
}
