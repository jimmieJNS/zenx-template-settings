<?php
/** @license GNU General Public License v2.0 (GPL-2.0) — see LICENSE */
if (!defined('IS_ADMIN_FLAG')) { die('Illegal Access'); }
// Before breakpoint 70 (init_sanitize) so the map-embed field exception registers.
$autoLoadConfig[69][] = [
    'autoType' => 'init_script',
    'loadFile' => 'init_zenx_template_settings.php',
];
