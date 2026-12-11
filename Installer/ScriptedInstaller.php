<?php
use Zencart\PluginSupport\ScriptedInstaller as ScriptedInstallBase;

class ScriptedInstaller extends ScriptedInstallBase
{
    protected function executeInstall()
    {
        global $db;
        require_once dirname(__DIR__) . '/admin/includes/jns_tpl_defs.php';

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
        foreach (jns_tpl_setting_defs() as $key => [$title, $default, $type]) {
            $this->addConfigurationKey($key, [
                'configuration_title' => $title,
                'configuration_value' => $default,
                'configuration_description' => 'Managed on Tools > zenX Template Settings. Do not edit the secret keys here.',
                'configuration_group_id' => 900,
                'sort_order' => $sort++,
            ]);
        }

        // Editable text blocks live in Define Pages, not Template Settings.
        $db->Execute("DELETE FROM " . TABLE_CONFIGURATION . " WHERE configuration_key = 'JNS_TPL_PRODUCT_HELP_MESSAGE'");
        $definePages = [
            'define_jns_product_help.php' => "<!-- Product page help message. Edit in Tools > Define Pages Editor. Use {phone} to insert the linked Header phone number. Leave blank to hide it. -->\nQuestions about this product? Call us — we're happy to help.\n",
            'define_jns_footer_message.php' => "<!-- Footer message. Edit in Tools > Define Pages Editor. Use {phone} to insert the linked Header phone number. Leave blank to hide it. -->\nFree installation estimates — call {phone}.\n",
        ];
        $catalogRoot = defined('DIR_FS_CATALOG') ? DIR_FS_CATALOG : dirname(__DIR__, 4) . '/';
        foreach (['', 'jns_bootstrap5/'] as $override) {
            $dir = $catalogRoot . 'includes/languages/english/html_includes/' . $override;
            if (!is_dir($dir)) @mkdir($dir, 0755, true);
            foreach ($definePages as $file => $contents) {
                if (!file_exists($dir . $file)) @file_put_contents($dir . $file, $contents);
            }
        }

        // Move the page from Configuration to Tools, preserving any profile
        // permissions granted under the old page key.
        $db->Execute("INSERT IGNORE INTO " . TABLE_ADMIN_PAGES_TO_PROFILES . " (profile_id, page_key)
            SELECT profile_id, 'toolsJnsTemplateSettings' FROM " . TABLE_ADMIN_PAGES_TO_PROFILES . "
            WHERE page_key = 'configJnsTemplateSettings'");
        $db->Execute("DELETE FROM " . TABLE_ADMIN_PAGES_TO_PROFILES . "
            WHERE page_key = 'configJnsTemplateSettings'");
        zen_deregister_admin_pages(['configJnsTemplateSettings', 'toolsJnsTemplateSettings']);
        zen_register_admin_page('toolsJnsTemplateSettings', 'BOX_TOOLS_JNS_TEMPLATE_SETTINGS',
            'FILENAME_JNS_TEMPLATE_SETTINGS', '', 'tools', 'Y', 15);

        parent::executeInstall();
    }

    protected function executeUninstall()
    {
        require_once dirname(__DIR__) . '/admin/includes/jns_tpl_defs.php';
        zen_deregister_admin_pages(['configJnsTemplateSettings', 'toolsJnsTemplateSettings']);
        $this->deleteConfigurationKeys(array_keys(jns_tpl_setting_defs()));
        parent::executeUninstall();
    }
}
