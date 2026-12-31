<?php
/** @license GNU General Public License v2.0 (GPL-2.0) — see LICENSE */
if (!defined('IS_ADMIN_FLAG')) { die('Illegal Access'); }
/** Template Settings catalog observer: reCAPTCHA widget+validation, contact-page map. */
class zcObserverZenxTemplateSettings extends base
{
    public function __construct()
    {
        $this->attach($this, [
            'NOTIFY_HTML_HEAD_END',
            'NOTIFY_CREATE_ACCOUNT_CAPTCHA_CHECK',
            'NOTIFY_CONTACT_US_CAPTCHA_CHECK',
            'NOTIFY_FOOTER_END',
        ]);
    }
    private function setting($key, $default = '') {
        if (defined($key)) return constant($key);
        // Dual-read legacy JNS_TPL_ keys on pre-rename stores.
        if (strpos((string)$key, 'ZENX_') === 0) {
            $legacy = 'JNS_' . substr((string)$key, 5);
            if (defined($legacy)) return constant($legacy);
        }
        return $default;
    }
    private function recaptchaActive($pageKey)
    {
        return $this->setting('ZENX_TPL_RECAPTCHA_ENABLED', '0') === '1'
            && $this->setting($pageKey, '1') === '1'
            && $this->setting('ZENX_TPL_RECAPTCHA_SITE_KEY') !== ''
            && $this->setting('ZENX_TPL_RECAPTCHA_SECRET_KEY') !== '';
    }
    /**
     * With a shipping plugin installed (zenX Shipping or Advanced
     * Shipper) the free-shipping bar/banner only counts the tags
     * the owner named; blank tags hide it rather than promise free
     * shipping on items that do not ship free.
     */
    private function freeShippingTagsMissing()
    {
        if (trim((string)$this->setting('ZENX_TPL_FREE_SHIPPING_TAGS', '')) !== '') return false;
        global $db;
        if (empty($db)) return false;
        $prefix = defined('DB_PREFIX') ? (string)DB_PREFIX : '';
        foreach (['zenx_shipping_tag_methods', 'advshipper_method_custom_product_field_values'] as $table) {
            $name = $prefix . $table;
            $r = $db->Execute("SHOW TABLES LIKE '" . str_replace('_', '\\_', $name) . "'");
            if ($r->RecordCount() > 0) return true;
        }
        return false;
    }
    private function page()
    {
        return $_GET['main_page'] ?? 'index';
    }
    public function updateNotifyHtmlHeadEnd(&$class, $eventID, $paramsArray)
    {
        if ((float)$this->setting('ZENX_TPL_FREE_SHIPPING_THRESHOLD', '0') <= 0
            || $this->freeShippingTagsMissing()) {
            echo '<style>#zenxFreeShippingBanner{display:none!important}</style>' . "\n";
        }
        $page = $this->page();
        $active = ($page === 'create_account' && $this->recaptchaActive('ZENX_TPL_RECAPTCHA_CREATE_ACCOUNT'))
            || ($page === 'contact_us' && $this->recaptchaActive('ZENX_TPL_RECAPTCHA_CONTACT'));
        if (!$active) return;
        $site = htmlspecialchars($this->setting('ZENX_TPL_RECAPTCHA_SITE_KEY'), ENT_QUOTES, 'UTF-8');
        echo '<script src="https://www.google.com/recaptcha/api.js" async defer></script>' . "\n";
        // Insert inside the form flow: into the template's #zenxRecaptchaSlot
        // when present (contact form, under Message), otherwise before the
        // submit button's .buttonRow. Zen Cart submits are often
        // input[type=image], and appending to the form end left the widget
        // floating beside/over the footer after the floated button rows.
        echo '<script>document.addEventListener("DOMContentLoaded",function(){'
            . 'var f=document.querySelector("form[name=create_account],form[name=contact_us]")||document.querySelector(".centerColumn form");'
            . 'if(!f||f.querySelector(".g-recaptcha"))return;'
            . 'var d=document.createElement("div");d.className="g-recaptcha";d.setAttribute("data-sitekey","' . $site . '");'
            . 'var slot=f.querySelector("#zenxRecaptchaSlot");'
            . 'if(slot){slot.appendChild(d);return;}'
            . 'var wrap=document.createElement("div");wrap.className="zenx-recaptcha-wrap";wrap.appendChild(d);'
            . 'var b=f.querySelector("[type=submit],[type=image],button[type=submit]");'
            . 'var row=b&&b.closest?b.closest(".buttonRow"):null;'
            . 'if(row&&row.parentNode){row.parentNode.insertBefore(wrap,row);}'
            . 'else if(b&&b.parentNode){b.parentNode.insertBefore(wrap,b);}'
            . 'else{var fs=f.querySelector("fieldset:last-of-type");(fs||f).appendChild(wrap);}'
            . '});</script>' . "\n";
    }
    public function updateNotifyFooterEnd(&$class, $eventID, $paramsArray)
    {
        // Contact-page Google Map fallback (footer/homepage maps render in template).
        // The zenX template renders it inside <main> and sets this flag;
        // only fall back to after-footer output for other templates.
        if (!empty($GLOBALS['zenx_map_rendered']) || !empty($GLOBALS['jns_map_rendered'])) return; // legacy flag dual-read
        $isContact = $this->page() === 'contact_us'
            || ($this->page() === 'page' && (int)($_GET['id'] ?? 0) > 0
                && (int)$_GET['id'] === (int)$this->setting('ZENX_TPL_CONTACT_EZPAGE', '0'));
        if (!$isContact) return;
        if ($this->setting('ZENX_TPL_MAP_ENABLED', '1') !== '1' || $this->setting('ZENX_TPL_MAP_ON_CONTACT', '1') !== '1') return;
        $url = $this->setting('ZENX_TPL_MAP_EMBED_URL');
        // Re-validate at render time; never output stored raw HTML.
        $p = parse_url($url);
        $host = strtolower($p['host'] ?? '');
        $path = $p['path'] ?? '';
        $ok = ($p['scheme'] ?? '') === 'https' && (($host === 'www.google.com' && strpos($path, '/maps/embed') === 0)
            || ($host === 'maps.google.com' && ($path === '/maps' || strpos($path, '/maps/embed') === 0)));
        if (!$ok) return;
        $h = max(150, min(900, (int)$this->setting('ZENX_TPL_MAP_HEIGHT', '350')));
        $title = htmlspecialchars($this->setting('ZENX_TPL_MAP_TITLE', 'Map to our store'), ENT_QUOTES, 'UTF-8');
        echo '<div class="container-xl pb-4"><div class="ratio" style="--bs-aspect-ratio:0;height:' . $h . 'px">'
            . '<iframe src="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" title="' . $title . '" '
            . 'style="border:0;width:100%;height:100%" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>'
            . '</div></div>' . "\n";
    }
    public function updateNotifyCreateAccountCaptchaCheck(&$class, $eventID, $paramsArray)
    {
        if ($this->recaptchaActive('ZENX_TPL_RECAPTCHA_CREATE_ACCOUNT')) $this->verify('create_account');
    }
    public function updateNotifyContactUsCaptchaCheck(&$class, $eventID, $paramsArray)
    {
        if ($this->recaptchaActive('ZENX_TPL_RECAPTCHA_CONTACT')) $this->verify('contact');
    }
    private function verify(string $stack)
    {
        // $error is the page's own flag: the form comes back with the message.
        // (Marking it as spam would tell a real customer it was sent.)
        global $messageStack, $error;
        $token = is_string($_POST['g-recaptcha-response'] ?? null) ? $_POST['g-recaptcha-response'] : '';
        $ok = false;
        if ($token !== '') {
            $ch = curl_init('https://www.google.com/recaptcha/api/siteverify');
            curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 8,
                CURLOPT_POSTFIELDS => http_build_query([
                    'secret' => $this->setting('ZENX_TPL_RECAPTCHA_SECRET_KEY'),
                    'response' => $token,
                    'remoteip' => $_SERVER['REMOTE_ADDR'] ?? '',
                ])]);
            $resp = curl_exec($ch);
            $data = json_decode((string)$resp, true);
            $ok = !empty($data['success']);
            // Fail safe: if Google is unreachable, do not block real customers.
            if ($resp === false) $ok = true;
        }
        if (!$ok) {
            $error = true;
            if (isset($messageStack)) {
                $messageStack->add($stack, (defined('ZENX_TPL_TEXT_RECAPTCHA') ? (string)ZENX_TPL_TEXT_RECAPTCHA : 'Please complete the reCAPTCHA check and try again.'), 'error');
            }
        }
    }
}
