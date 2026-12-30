<?php
/** @license GNU General Public License v2.0 (GPL-2.0) — see LICENSE */
if (!defined('IS_ADMIN_FLAG')) { die('Illegal Access'); }
use Zencart\PluginSupport\ScriptedInstaller as ScriptedInstallBase;

class ScriptedInstaller extends ScriptedInstallBase
{

    /**
     * Rename migration: releases before this version shipped under the
     * legacy plugin folder/identity named in $legacy below; this release
     * ships as ZenxTemplateSettings with zenx_* names throughout. Configuration keys,
     * tables, settings, data and tokens are preserved (dual-read where
     * a stored key still carries the legacy prefix). This removes the
     * legacy plugin registration (plugin_control + versions), moves
     * admin-profile access to the new page key(s), deregisters the
     * legacy admin page(s), and rewrites any stored set_function
     * strings that named legacy helpers. The legacy strings in this
     * one method exist solely to find and migrate them. After
     * installing this version the old plugin folder can be deleted.
     */
    private function migrateRenamedPlugin(): void
    {
        global $db;
        $legacy = ['unique_key' => 'JnsTemplateSettings', 'page_keys' => ['toolsJnsTemplateSettings' => 'toolsZenxTemplateSettings', 'configJnsTemplateSettings' => 'toolsZenxTemplateSettings'], 'set_function' => []];
        $prefix = defined('DB_PREFIX') ? (string)DB_PREFIX : '';
        $tableExists = function (string $t) use ($db): bool {
            $r = $db->Execute("SELECT COUNT(*) AS c FROM information_schema.TABLES"
                . " WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='" . $db->prepare_input($t) . "'");
            return (int)$r->fields['c'] > 0;
        };
        foreach (['plugin_control', 'plugin_control_versions'] as $suffix) {
            $table = $prefix . $suffix;
            if ($tableExists($table)) {
                $db->Execute("DELETE FROM " . $table
                    . " WHERE unique_key = '" . $db->prepare_input($legacy['unique_key']) . "'");
            }
        }
        $profilesTable = defined('TABLE_ADMIN_PAGES_TO_PROFILES')
            ? TABLE_ADMIN_PAGES_TO_PROFILES : $prefix . 'admin_pages_to_profiles';
        foreach ($legacy['page_keys'] as $oldKey => $newKey) {
            if ($tableExists($profilesTable)) {
                if ($newKey !== '') {
                    $db->Execute("INSERT IGNORE INTO " . $profilesTable . " (profile_id, page_key)"
                        . " SELECT profile_id, '" . $db->prepare_input($newKey) . "' FROM " . $profilesTable
                        . " WHERE page_key = '" . $db->prepare_input($oldKey) . "'");
                }
                $db->Execute("DELETE FROM " . $profilesTable
                    . " WHERE page_key = '" . $db->prepare_input($oldKey) . "'");
            }
            if (function_exists('zen_deregister_admin_pages')) {
                zen_deregister_admin_pages([$oldKey]);
            }
        }
        if (!empty($legacy['set_function'])) {
            $configTable = defined('TABLE_CONFIGURATION')
                ? TABLE_CONFIGURATION : $prefix . 'configuration';
            $rows = $db->Execute("SELECT configuration_id, set_function FROM " . $configTable
                . " WHERE set_function LIKE '%jns%'");
            while (!$rows->EOF) {
                $sf = str_replace(array_keys($legacy['set_function']),
                    array_values($legacy['set_function']),
                    (string)$rows->fields['set_function']);
                if ($sf !== (string)$rows->fields['set_function']) {
                    $db->Execute("UPDATE " . $configTable . " SET set_function = '"
                        . $db->prepare_input($sf) . "' WHERE configuration_id = "
                        . (int)$rows->fields['configuration_id']);
                }
                $rows->MoveNext();
            }
        }
    }

    /** True when a pre-rename legacy JNS_ configuration row exists, so
     *  the installer must not insert a ZENX_ default that would shadow
     *  the merchant's preserved value (dual-read handles the rest). */
    private function zenxLegacyConfigExists(string $key): bool
    {
        global $db;
        if (strpos($key, 'ZENX_') !== 0) return false;
        $legacy = 'JNS_' . substr($key, 5);
        $configTable = defined('TABLE_CONFIGURATION')
            ? TABLE_CONFIGURATION
            : (defined('DB_PREFIX') ? (string)DB_PREFIX : '') . 'configuration';
        $r = $db->Execute("SELECT configuration_id FROM " . $configTable
            . " WHERE configuration_key = '" . $db->prepare_input($legacy) . "' LIMIT 1");
        return !$r->EOF;
    }

    /** ScriptedInstallHelpers (addConfigurationKey/deleteConfigurationKeys)
     *  arrived in Zen Cart 2.0.1; on 2.0.0 do the same work directly. */
    private function zenxAddConfigurationKey(string $key, array $properties): void
    {
        if (method_exists($this, 'addConfigurationKey')) {
            $this->addConfigurationKey($key, $properties);
            return;
        }
        global $db;
        $exists = $db->Execute("SELECT configuration_id FROM " . TABLE_CONFIGURATION
            . " WHERE configuration_key = '" . $db->prepare_input($key) . "' LIMIT 1");
        if (!$exists->EOF) return;
        $data = ['configuration_key' => $key, 'date_added' => 'now()'];
        foreach (['configuration_title', 'configuration_value', 'configuration_description',
                  'configuration_group_id', 'sort_order', 'use_function', 'set_function',
                  'val_function'] as $field) {
            if (isset($properties[$field])) $data[$field] = $properties[$field];
        }
        zen_db_perform(TABLE_CONFIGURATION, $data);
    }

    private function zenxDeleteConfigurationKeys(array $keys): void
    {
        if (method_exists($this, 'deleteConfigurationKeys')) {
            $this->deleteConfigurationKeys($keys);
            return;
        }
        if (empty($keys)) return;
        global $db;
        $list = implode("','", array_map(static fn ($v) => $db->prepare_input((string)$v), $keys));
        $db->Execute("DELETE FROM " . TABLE_CONFIGURATION
            . " WHERE configuration_key IN ('" . $list . "')");
    }

    protected function executeInstall()
    {
        $this->migrateRenamedPlugin();
        global $db;
        require_once dirname(__DIR__) . '/admin/includes/zenx_tpl_defs.php';

        // Configuration group 900 "zenX Template" stores the values, but stays
        // hidden from the Configuration menu: the settings page lives in Tools.
        $check = $db->Execute("SELECT configuration_group_id FROM " . TABLE_CONFIGURATION_GROUP . " WHERE configuration_group_id = 900");
        if ($check->EOF) {
            $db->Execute("INSERT INTO " . TABLE_CONFIGURATION_GROUP . "
                (configuration_group_id, configuration_group_title, configuration_group_description, sort_order, visible)
                VALUES (900, 'zenX Template', 'zenX template settings', 900, 0)");
        } else {
            $db->Execute("UPDATE " . TABLE_CONFIGURATION_GROUP . " SET visible = 0 WHERE configuration_group_id = 900");
        }

        $sort = 10;
        foreach (zenx_tpl_setting_defs() as $key => [$title, $default, $type]) {
            if ($this->zenxLegacyConfigExists($key)) { $sort++; continue; }
            $this->zenxAddConfigurationKey($key, [
                'configuration_title' => $title,
                'configuration_value' => $default,
                'configuration_description' => 'Managed on Tools > zenX Template Settings. Do not edit the secret keys here.',
                'configuration_group_id' => 900,
                'sort_order' => $sort++,
            ]);
        }

        // Left behind by the reset option in earlier versions.
        $db->Execute("DELETE FROM " . TABLE_CONFIGURATION . " WHERE configuration_key = 'ZENX_TPL_GREVIEWS_PLACES_API_KEY'");

        // Editable text blocks live in Define Pages, not Template Settings.
        $db->Execute("DELETE FROM " . TABLE_CONFIGURATION
            . " WHERE configuration_key IN ('ZENX_TPL_PRODUCT_HELP_MESSAGE', 'JNS_TPL_PRODUCT_HELP_MESSAGE')");
        $definePages = [
            'define_zenx_product_help.php' => "<!-- Product page help message. Edit in Tools > Define Pages Editor. Use {phone} to insert the linked call-us phone number. Leave blank to hide it. -->\nQuestions about this product? Call us at {phone} — we're happy to help.\n",
            'define_zenx_footer_message.php' => "<!-- Footer message. Edit in Tools > Define Pages Editor. Use {phone} to insert the linked call-us phone number. Leave blank to hide it. -->\nQuestions? Call {phone}.\n",
        ];
        $catalogRoot = defined('DIR_FS_CATALOG') ? DIR_FS_CATALOG : dirname(__DIR__, 4) . '/';
        foreach (['', 'zenx_bootstrap5/'] as $override) {
            $dir = $catalogRoot . 'includes/languages/english/html_includes/' . $override;
            if (!is_dir($dir)) @mkdir($dir, 0755, true);
            foreach ($definePages as $file => $contents) {
                if (!file_exists($dir . $file)) {
                    // Preserve merchant-edited legacy define page content.
                    $legacyFile = $dir . str_replace('define_zenx_', 'define_jns_', $file);
                    if (is_file($legacyFile)) {
                        @copy($legacyFile, $dir . $file);
                    } else {
                        @file_put_contents($dir . $file, $contents);
                    }
                }
            }
        }

        // Move the page from Configuration to Tools, preserving any profile
        // permissions granted under the old page key.
        $db->Execute("INSERT IGNORE INTO " . TABLE_ADMIN_PAGES_TO_PROFILES . " (profile_id, page_key)
            SELECT profile_id, 'toolsZenxTemplateSettings' FROM " . TABLE_ADMIN_PAGES_TO_PROFILES . "
            WHERE page_key = 'configZenxTemplateSettings'");
        $db->Execute("DELETE FROM " . TABLE_ADMIN_PAGES_TO_PROFILES . "
            WHERE page_key = 'configZenxTemplateSettings'");
        zen_deregister_admin_pages(['configZenxTemplateSettings', 'toolsZenxTemplateSettings']);
        zen_register_admin_page('toolsZenxTemplateSettings', 'BOX_TOOLS_ZENX_TEMPLATE_SETTINGS',
            'FILENAME_ZENX_TEMPLATE_SETTINGS', '', 'tools', 'Y', 910);

        parent::executeInstall();
    }

    protected function executeUpgrade($oldVersion = null)
    {
        // Stores that already ran an earlier version keep the category and
        // page numbers that used to be built in; new installs start empty.
        foreach (['ZENX_TPL_NO_FREE_SHIP_CATEGORIES' => ['No free shipping message categories', '9'],
                  'ZENX_TPL_CONTACT_EZPAGE' => ['Contact EZ-Page number', '17']] as $key => [$title, $value]) {
            $this->zenxAddConfigurationKey($key, [
                'configuration_title' => $title,
                'configuration_value' => $value,
                'configuration_description' => 'Managed on Tools > zenX Template Settings.',
                'configuration_group_id' => 900,
                'sort_order' => 900,
            ]);
        }
        // Idempotent full install (see executeInstall).
        $this->executeInstall();
        parent::executeUpgrade($oldVersion);
    }

    protected function executeUninstall()
    {
        require_once dirname(__DIR__) . '/admin/includes/zenx_tpl_defs.php';
        zen_deregister_admin_pages(['configZenxTemplateSettings', 'toolsZenxTemplateSettings']);
        $zenxKeys = array_keys(zenx_tpl_setting_defs());
        $this->zenxDeleteConfigurationKeys(array_merge($zenxKeys, ['ZENX_TPL_GREVIEWS_PLACES_API_KEY'],
            array_map(static fn($k) => 'JNS_' . substr((string)$k, 5), $zenxKeys)));
        // Remove the hidden configuration group too, unless something else still uses it.
        global $db;
        $left = $db->Execute("SELECT configuration_id FROM " . TABLE_CONFIGURATION . " WHERE configuration_group_id = 900 LIMIT 1");
        if ($left->EOF) {
            $db->Execute("DELETE FROM " . TABLE_CONFIGURATION_GROUP . " WHERE configuration_group_id = 900");
        }
        parent::executeUninstall();
    }
}
