<?php
/** @license GNU General Public License v2.0 (GPL-2.0) — see LICENSE */
if (!defined('IS_ADMIN_FLAG')) { die('Illegal Access'); }
/** Default homepage hero slides (used until slides are saved in admin). */
function zenx_tpl_home_hero_default_slides(): array {
    return [
        ['enabled' => 1, 'sort' => 10, 'headline' => 'Welcome to Our Store',
         'text' => 'Shop our products and services, or contact us for help choosing the right option.',
         'button' => 'Shop Now', 'link' => '/', 'image' => '', 'alt' => ''],
        ['enabled' => 1, 'sort' => 20, 'headline' => 'Visit Us',
         'text' => 'Stop by or call us — we are happy to help.',
         'button' => 'Contact Us', 'link' => '/index.php?main_page=contact_us', 'image' => '', 'alt' => ''],
    ];
}

/** zenX style variant choices, shared by admin rendering and save validation. */
function zenx_tpl_style_choices(): array {
    return [
        'headerstyle' => [
            'classic' => 'Classic — logo left, search center, account/cart right (default)',
            'centered' => 'Centered — centered logo, search, actions, and menu',
            'compact' => 'Compact — slimmer header for more product space',
            'dark' => 'Dark — dark header and menu bar',
            'minimal' => 'Minimal — clean, borderless, pill search',
            'search-first' => 'Search First — extra-wide search with centered menu',
        ],
        'homelayout' => [
            'classic' => 'Classic — current homepage layout (default)',
            'showcase' => 'Showcase — larger hero, centered headings, section panels',
            'compact' => 'Compact — tighter sections and smaller headings',
            'editorial' => 'Editorial — spacious, serif-style headings, sharp corners',
            'catalog' => 'Catalog — bold heading bars and denser storefront feel',
            'centered' => 'Centered — centered hero and section headings',
        ],
        'footerstyle' => [
            'classic' => 'Classic — multi-column footer (default)',
            'centered' => 'Centered — centered columns and links',
            'compact' => 'Compact — slimmer footer',
            'light' => 'Light — light footer with dark text',
            'minimal' => 'Minimal — quiet footer with small headings',
            'mega' => 'Mega — larger headings, links, and top accent',
        ],
        'categorytilestyle' => [
            'classic' => 'Classic — image card with label below (default)',
            'overlay' => 'Overlay — label over a gradient on the image',
            'circle' => 'Circle — round category image with label below',
            'list' => 'List — horizontal image-and-label rows',
            'minimal' => 'Minimal — borderless image and simple label',
            'editorial' => 'Editorial — wide image, sharp corners, large label',
        ],
        'categorylabelstyle' => [
            'classic' => 'Classic — label below the image (default)',
            'centered' => 'Centered — centered category label',
            'uppercase' => 'Uppercase — spaced uppercase label',
            'pill' => 'Pill — label in a rounded pill',
            'bar' => 'Bar — dark label bar',
            'overlay' => 'Overlay — label over the bottom of the image',
            'accent' => 'Accent — label with an accent underline',
        ],
        'productbadgestyle' => [
            'classic' => 'Classic — small badge on the product image (default)',
            'pill' => 'Pill — rounded uppercase badge with shadow',
            'ribbon' => 'Ribbon — angled ribbon badge',
            'circle' => 'Circle — round badge',
            'corner' => 'Corner — squared corner badge',
            'minimal' => 'Minimal — white badge with border',
            'bottom' => 'Bottom — badge along the bottom of the image',
        ],
        'breadcrumbstyle' => [
            'simple' => 'Simple — plain links with separators (default, current look)',
            'pill' => 'Pill — each step in a rounded pill',
            'chevron' => 'Chevron — arrow-shaped steps',
            'slash' => 'Slash — uppercase links with slash separators',
        ],
        'listingstyle' => [
            'classic' => 'Classic — bordered product cards (default)',
            'compact' => 'Compact — denser cards for large catalogs',
            'borderless' => 'Borderless — clean cards without borders',
            'shadow' => 'Shadow — raised cards with soft shadows',
            'list' => 'List — horizontal rows on category listing pages',
            'editorial' => 'Editorial — sharp corners and larger titles',
        ],
    ];
}
/** Shared setting definitions for Template Settings. key => [title, default, type] */
function zenx_tpl_setting_defs(): array {
    return [
        'ZENX_TPL_LAYOUT_MODE' => ['Site layout', 'wide', 'layout'],
        'ZENX_TPL_HEADER_STYLE' => ['Header style', 'classic', 'headerstyle'],
        'ZENX_TPL_HOME_LAYOUT' => ['Homepage layout', 'classic', 'homelayout'],
        'ZENX_TPL_FOOTER_STYLE' => ['Footer style', 'classic', 'footerstyle'],
        'ZENX_TPL_CATEGORY_TILE_STYLE' => ['Category tile style', 'classic', 'categorytilestyle'],
        'ZENX_TPL_CATEGORY_LABEL_STYLE' => ['Category label style', 'classic', 'categorylabelstyle'],
        'ZENX_TPL_PRODUCT_BADGE_STYLE' => ['Product image label / badge style', 'classic', 'productbadgestyle'],
        'ZENX_TPL_LISTING_STYLE' => ['Product card / category listing style', 'classic', 'listingstyle'],
        'ZENX_TPL_BREADCRUMB_STYLE' => ['Breadcrumb style', 'simple', 'breadcrumbstyle'],
        'ZENX_TPL_BREADCRUMB_COLOR_LINK' => ['Breadcrumb link color', '#1f6fb2', 'color'],
        'ZENX_TPL_BREADCRUMB_COLOR_TEXT' => ['Breadcrumb current-page text color', '#6c757d', 'color'],
        'ZENX_TPL_BREADCRUMB_COLOR_BG' => ['Breadcrumb pill / chevron background', '#eef4fa', 'color'],
        'ZENX_TPL_BREADCRUMB_COLOR_SEPARATOR' => ['Breadcrumb separator color', '#adb5bd', 'color'],
        'ZENX_TPL_BREADCRUMB_SIZE' => ['Breadcrumb text size (px)', '14', 'int'],
        'ZENX_TPL_BREADCRUMB_SEPARATOR' => ['Breadcrumb separator', 'auto', 'breadcrumbseparator'],
        'ZENX_TPL_BREADCRUMB_HOME_ICON' => ['Breadcrumb: show home icon', '0', 'toggle'],
        'ZENX_TPL_PAGE_LOADER_MODE' => ['Page loader', 'default', 'pageloader'],
        'ZENX_TPL_PAGE_LOADER_TEXT' => ['Page loader text', 'Loading…', 'text'],
        'ZENX_TPL_PAGE_LOADER_IMAGE' => ['Page loader custom image', '', 'loaderfile'],
        'ZENX_TPL_PAGE_LOADER_USE_LOGO' => ['Page loader: show uploaded logo', '1', 'toggle'],
        'ZENX_TPL_PAGE_LOADER_COLOR' => ['Page loader spinner / text color', '#1f6fb2', 'color'],
        'ZENX_TPL_PAGE_LOADER_BG' => ['Page loader background', '#ffffff', 'color'],
        'ZENX_TPL_PAGE_LOADER_TIMEOUT' => ['Page loader maximum time (seconds)', '4', 'int'],
        'ZENX_TPL_FONT_HEADING' => ['Heading font', 'system', 'font'],
        'ZENX_TPL_FONT_BODY' => ['Body font', 'system', 'font'],
        'ZENX_TPL_FONT_SIZE_BASE' => ['Base font size (px)', '16', 'int'],
        'ZENX_TPL_COLOR_PRIMARY' => ['Primary color', '#1f6fb2', 'color'],
        'ZENX_TPL_COLOR_ACCENT' => ['Accent color — product brand names & logo highlight', '#e8871e', 'color'],
        'ZENX_TPL_COLOR_HEADER_BG' => ['Header background', '#ffffff', 'color'],
        'ZENX_TPL_COLOR_HEADER_TEXT' => ['Header text', '#17365d', 'color'],
        'ZENX_TPL_COLOR_MEGA_MENU_BG' => ['Mega menu bar background', '#f7f3ec', 'color'],
        'ZENX_TPL_COLOR_MEGA_MENU_TEXT' => ['Mega menu bar text', '#17365d', 'color'],
        'ZENX_TPL_COLOR_FOOTER_BG' => ['Footer background', '#0f2745', 'color'],
        'ZENX_TPL_COLOR_FOOTER_TEXT' => ['Footer text', '#dbe7f3', 'color'],
        'ZENX_TPL_COLOR_BUTTON_BG' => ['Add to Cart button background', '#1f6fb2', 'color'],
        'ZENX_TPL_COLOR_BUTTON_TEXT' => ['Button text', '#ffffff', 'color'],
        'ZENX_TPL_COLOR_LINK' => ['Link color', '#1f6fb2', 'color'],
        'ZENX_TPL_COLOR_SALE_BADGE' => ['Sale badge / sale price color', '#dc3545', 'color'],
        'ZENX_TPL_IMG_STYLE' => ['Product image style', 'slider-zoom-lightbox', 'imagestyle'],
        'ZENX_TPL_IMG_THUMB_POSITION' => ['Additional picture thumbnails position', 'bottom', 'thumbposition'],
        'ZENX_TPL_IMG_HOVER_SWAP' => ['Listing hover image swap', '1', 'toggle'],
        'ZENX_TPL_STICKY_HEADER' => ['Sticky header on scroll', '1', 'toggle'],
        'ZENX_TPL_SEARCH_PLACEHOLDER_ROTATE' => ['Rotating search placeholder text', '1', 'toggle'],
        'ZENX_TPL_SEARCH_PLACEHOLDER_PHRASES' => ['Search placeholder phrases (one per line)', "Search entire store here..\nSearch products...\nSearch services...\nSearch brands...\nSearch by keyword...\nSearch by SKU, Brand or Model#...", 'textarea'],
        'ZENX_TPL_SEARCH_PLACEHOLDER_SPEED' => ['Search placeholder typing speed (ms per character)', '85', 'int'],
        'ZENX_TPL_SEARCH_SUGGESTIONS' => ['Instant search suggestions', '1', 'toggle'],
        'ZENX_TPL_SEARCH_SUGGESTIONS_MIN_CHARS' => ['Instant search: minimum characters', '2', 'int'],
        'ZENX_TPL_SEARCH_SUGGESTIONS_MAX_RESULTS' => ['Instant search: maximum products shown', '8', 'int'],
        'ZENX_TPL_MEGA_MENU' => ['Mega menu', '1', 'toggle'],
        'ZENX_TPL_MEGA_MENU_STYLE' => ['Header menu style', 'full', 'megastyle'],
        'ZENX_TPL_MEGA_MENU_PICTURES' => ['Mega menu category pictures', '1', 'toggle'],
        'ZENX_TPL_MEGA_MENU_COUNTS' => ['Mega menu product counts', '0', 'toggle'],
        'ZENX_TPL_MEGA_MENU_COLUMNS' => ['Mega menu columns', '4', 'int'],
        'ZENX_TPL_NAV_HIDDEN_CATEGORIES' => ['Hidden main menu categories', '', 'navcategories'],
        'ZENX_TPL_MEGA_BANNER_POSITION' => ['Mega menu banner position', 'off', 'megabannerpos'],
        'ZENX_TPL_MEGA_BANNER_TITLE' => ['Mega menu banner title', '', 'text'],
        'ZENX_TPL_MEGA_BANNER_TEXT' => ['Mega menu banner text', '', 'text'],
        'ZENX_TPL_MEGA_BANNER_LINK' => ['Mega menu banner link', '', 'text'],
        'ZENX_TPL_MEGA_BANNER_IMAGE' => ['Mega menu banner image', '', 'bannerfile'],
        'ZENX_TPL_MEGA_BANNER_OVERRIDES' => ['Mega menu banner per-category overrides', '', 'megabanneroverrides'],
        'ZENX_TPL_FREE_SHIPPING_THRESHOLD' => ['Free shipping amount for the pop-up cart progress bar (0 = hide the bar)', zenx_tpl_free_shipping_default(), 'money'],
        'ZENX_TPL_FREE_SHIPPING_TAGS' => ['Free shipping: product "Shipping" field values (tags) that count toward the amount, separated by commas (blank = every item counts, unless a shipping plugin is installed, when the bar stays hidden until you name the tags that ship free). The bar only follows this amount and these tags, so also check in your shipping plugin that its free-shipping rule is on, its amount matches the one above, and no item is over its length limit', '', 'text'],
        'ZENX_TPL_POPUP_CART' => ['Pop-up cart (Ajax add to cart)', '1', 'toggle'],
        'ZENX_TPL_CART_COUPON_CODES' => ['Coupon codes the pop-up cart may list, separated by commas (blank = list none; customers can still type a code)', '', 'text'],
        'ZENX_TPL_NO_FREE_SHIP_CATEGORIES' => ['Category IDs that never show the product-page free shipping message, separated by commas (includes their subcategories)', '', 'text'],
        'ZENX_TPL_FLOORING_CATEGORY' => ['Name of your main area-priced category (blank = none)', '', 'text'],
        'ZENX_TPL_ROOMVO_CATEGORIES' => ['Category names that can show the optional visualizer (comma separated, blank = none)', '', 'text'],
        'ZENX_TPL_CARPET_WORDS' => ['Category name words for area calculator mode 1 (priced per sq ft)', '', 'text'],
        'ZENX_TPL_SHEET_WORDS' => ['Category name words for area calculator mode 6 (priced per sq ft)', '', 'text'],
        'ZENX_TPL_PLANK_WORDS' => ['Other category name words priced per sq ft', '', 'text'],
        'ZENX_TPL_PER_ROLL_WORDS' => ['Category name words that are never priced per sq ft', '', 'text'],
        'ZENX_TPL_ACCESSORY_CATEGORY_WORDS' => ['Category name words for accessories (no color swatches or calculator)', '', 'text'],
        'ZENX_TPL_ACCESSORY_PRODUCT_WORDS' => ['Product name words for accessories (no color swatches or calculator)', '', 'text'],
        'ZENX_TPL_PARTS_CATEGORY' => ['Category name that gets its own extra main menu link (blank = none)', '', 'text'],
        'ZENX_TPL_PARTS_LABEL' => ['Label for that extra menu link', 'Parts', 'text'],
        'ZENX_TPL_CONTACT_EZPAGE' => ['EZ-Page number that also counts as your contact page, for the map (0 = none)', '0', 'int'],
        'ZENX_TPL_WELCOME_COUPON_CODE' => ['Welcome coupon code, listed only to shoppers who may use it (needs zenX Welcome Coupon; blank = none)', '', 'text'],
        'ZENX_TPL_STOCK_VALUE' => ['Only if your products have a "Shipping" field: the word in it that means the item is on your own shelf', 'Stock', 'text'],
        'ZENX_TPL_DROPSHIP_VALUES' => ['Only if your products have a "Shipping" field: words in it for items your supplier ships, which never show the free shipping message', 'DropShips, DropShip, Drop Ships, Drop Ship', 'text'],
        'ZENX_TPL_LABEL_IN_STORE' => ['Product page wording for an item on your own shelf', 'In Store — Ships from our store', 'text'],
        'ZENX_TPL_SWATCH_EXCLUDE_CATEGORY_IDS' => ['Category IDs (trees) that never show color swatches, separated by commas (blank = none)', '', 'text'],
        'ZENX_TPL_PER_SQFT_CATEGORY_IDS' => ['Category IDs (trees) priced per sq ft, separated by commas (blank = none)', '', 'text'],
        'ZENX_TPL_AREA_MODE1_CATEGORY_IDS' => ['Category IDs (trees) for area calculator mode 1, separated by commas (blank = none)', '', 'text'],
        'ZENX_TPL_AREA_MODE6_CATEGORY_IDS' => ['Category IDs (trees) for area calculator mode 6, separated by commas (blank = none)', '', 'text'],
        'ZENX_TPL_VISUALIZER_CATEGORY_IDS' => ['Category IDs (trees) that can show the optional visualizer, separated by commas (blank = none)', '', 'text'],
        'ZENX_TPL_SEARCH_PRICE_RANGES' => ['Search price filter ranges, separated by commas (for example 0-25,25-100,100-500,500+)', '0-25,25-100,100-500,500+', 'text'],
        'ZENX_TPL_FREE_SHIPPING_BANNER_TEXT' => ['Pop-up cart free shipping banner heading ({amount} = the free shipping amount)', 'FREE shipping on eligible orders over {amount}', 'text'],
        'ZENX_TPL_FREE_SHIPPING_BANNER_NOTE' => ['Pop-up cart free shipping banner note ({amount} = the free shipping amount; blank = no note)', 'FREE shipping applies to eligible items on orders over {amount}. Items that do not count toward the threshold have their shipping calculated at checkout.', 'textarea'],
        'ZENX_TPL_SHIPPING_NOTE_ENABLED' => ['Shipping estimator note ("Shipping look too high?")', '1', 'toggle'],
        'ZENX_TPL_SHIPPING_NOTE_TEXT' => ['Shipping estimator note wording (blank = default)', '', 'textarea'],
        'ZENX_TPL_CALCULATOR_MODE' => ['Product calculators', 'auto', 'calculator'],
        'ZENX_TPL_CALCULATOR_WASTE' => ['Optional quantity calculator default waste %', '0', 'int'],
        'ZENX_TPL_COVERAGE_OVERAGE' => ['Optional coverage calculator default overage %', '0', 'int'],
        'ZENX_TPL_UNDERLAYMENT_ROLL_SQFT' => ['Optional calculator: coverage per roll (sq ft) for the roll estimate', '100', 'int'],
        'ZENX_TPL_CALC_TILE_LENGTH' => ['Optional calculator: starting item length (in)', '12', 'text'],
        'ZENX_TPL_CALC_TILE_WIDTH' => ['Optional calculator: starting item width (in)', '12', 'text'],
        'ZENX_TPL_CALC_TILE_THICKNESS' => ['Optional calculator: starting item thickness (in)', '0.375', 'text'],
        'ZENX_TPL_PRODUCT_TABS_STYLE' => ['Product information tabs style', 'bottom', 'producttabs'],
        'ZENX_TPL_PREV_NEXT_POSITION' => ['Previous / Next product links position', 'both', 'prevnextposition'],
        'ZENX_TPL_QUICKVIEW' => ['Product Quick View', '1', 'toggle'],
        'ZENX_TPL_SHORT_DESCRIPTION' => ['Brief / short description in buy box', '1', 'toggle'],
        'ZENX_TPL_PRODUCT_COUNTDOWN_ENABLED' => ['Product page sale countdown in buy box', '1', 'toggle'],
        'ZENX_TPL_PRODUCT_COUNTDOWN_HEADING' => ['Product page sale countdown heading', 'Sale ends soon', 'text'],
        'ZENX_TPL_PRODUCT_COUNTDOWN_WINDOW_DAYS' => ['Product page sale countdown: show when this product\'s special ends within (days)', '30', 'int'],
        'ZENX_TPL_ROOMVO_ENABLED' => ['Optional visualizer module', '0', 'toggle'],
        'ZENX_TPL_ROOMVO_POSITION' => ['Optional visualizer button position', 'middle-left', 'roomvoposition'],
        'ZENX_TPL_ROOMVO_LOCALE' => ['Optional visualizer locale', 'en-us', 'text'],
        'ZENX_TPL_BANNER_ENABLED' => ['Top banner enabled', '1', 'toggle'],
        'ZENX_TPL_BANNER_TEXT' => ['Top banner text', 'Welcome — shop online or contact us for help', 'text'],
        'ZENX_TPL_HOME_HERO_MODE' => ['Homepage hero', 'static', 'heromode'],
        'ZENX_TPL_HOME_HERO_AUTOPLAY' => ['Homepage slideshow: auto-play', '1', 'toggle'],
        'ZENX_TPL_HOME_HERO_INTERVAL' => ['Homepage slideshow: seconds per slide', '6', 'int'],
        'ZENX_TPL_HOME_HERO_ARROWS' => ['Homepage slideshow: show arrows', '1', 'toggle'],
        'ZENX_TPL_HOME_HERO_DOTS' => ['Homepage slideshow: show dots', '1', 'toggle'],
        'ZENX_TPL_HOME_HERO_SLIDES' => ['Homepage hero slides', json_encode(zenx_tpl_home_hero_default_slides()), 'heroslides'],
        'ZENX_TPL_UTILITY_ENABLED' => ['Second top banner (welcome / Resources / Customer Services)', '1', 'toggle'],
        'ZENX_TPL_UTILITY_POSITION' => ['Second top banner position', 'below-banner', 'utilityposition'],
        'ZENX_TPL_UTILITY_MESSAGES' => ['Second top banner welcome messages (one per line)', "Welcome to our store\nShop products and services online\nContact us for help", 'textarea'],
        'ZENX_TPL_UTILITY_ROTATE' => ['Second top banner: rotate welcome messages', '1', 'toggle'],
        'ZENX_TPL_UTILITY_RESOURCES_ENABLED' => ['Second top banner: Resources dropdown', '1', 'toggle'],
        'ZENX_TPL_UTILITY_RESOURCES_LABEL' => ['Second top banner: Resources label', 'Resources', 'text'],
        'ZENX_TPL_UTILITY_RESOURCES_LINKS' => ['Second top banner: extra Resources links (Label | URL, one per line)', '', 'textarea'],
        'ZENX_TPL_UTILITY_BUTTON_LINKS' => ['Second top banner: button links before Resources (Label | URL, one per line)', '', 'textarea'],
        'ZENX_TPL_UTILITY_CUSTOMER_ENABLED' => ['Second top banner: Customer Services dropdown', '1', 'toggle'],
        'ZENX_TPL_UTILITY_CUSTOMER_LABEL' => ['Second top banner: Customer Services label', 'Customer Services', 'text'],
        'ZENX_TPL_UTILITY_CUSTOMER_LINKS' => ['Second top banner: extra Customer Services links (Label | URL, one per line)', '', 'textarea'],
        'ZENX_TPL_UTILITY_SHOW_PHONE' => ['Second top banner: show phone', '0', 'toggle'],
        'ZENX_TPL_UTILITY_SHOW_HOURS' => ['Second top banner: show hours', '0', 'toggle'],
        'ZENX_TPL_UTILITY_SHOW_ACCOUNT' => ['Second top banner: show account link', '0', 'toggle'],
        'ZENX_TPL_UTILITY_BG' => ['Second top banner background', '#0f2745', 'color'],
        'ZENX_TPL_UTILITY_TEXT' => ['Second top banner text', '#ffffff', 'color'],
        'ZENX_TPL_HEADER_PHONE_ENABLED' => ['Show header phone', '1', 'toggle'],
        'ZENX_TPL_HEADER_PHONE' => ['Store phone', '', 'text'],
        'ZENX_TPL_CALL_US_PHONE' => ['Call-us phone (optional)', '', 'phone'],
        'ZENX_TPL_HEADER_HOURS_ENABLED' => ['Show header hours', '1', 'toggle'],
        'ZENX_TPL_HEADER_HOURS' => ['Store hours', '', 'text'],
        'ZENX_TPL_HEADER_ADDRESS_ENABLED' => ['Show header address', '1', 'toggle'],
        'ZENX_TPL_HEADER_ADDRESS' => ['Store address', '', 'text'],
        'ZENX_TPL_NEWSLETTER_ENABLED' => ['Footer newsletter form', '1', 'toggle'],
        'ZENX_TPL_NEWSLETTER_POPUP_ENABLED' => ['Homepage newsletter pop-up', '1', 'toggle'],
        'ZENX_TPL_NEWSLETTER_POPUP_DELAY' => ['Newsletter pop-up delay (seconds)', '8', 'int'],
        'ZENX_TPL_NEWSLETTER_POPUP_EXIT_INTENT' => ['Newsletter pop-up: also show on exit intent', '1', 'toggle'],
        'ZENX_TPL_NEWSLETTER_POPUP_HEADLINE' => ['Newsletter pop-up headline', 'Join our mailing list', 'text'],
        'ZENX_TPL_NEWSLETTER_POPUP_TEXT' => ['Newsletter pop-up text', 'Get specials and new products by email.', 'textarea'],
        'ZENX_TPL_NEWSLETTER_POPUP_BUTTON' => ['Newsletter pop-up button text', 'Sign Up', 'text'],
        'ZENX_TPL_NEWSLETTER_POPUP_CLOSE_DAYS' => ['Newsletter pop-up: remember a close for (days)', '30', 'int'],
        'ZENX_TPL_RECAPTCHA_ENABLED' => ['Google reCAPTCHA enabled', '0', 'toggle'],
        'ZENX_TPL_RECAPTCHA_SITE_KEY' => ['reCAPTCHA site key', '', 'text'],
        'ZENX_TPL_RECAPTCHA_SECRET_KEY' => ['reCAPTCHA secret key', '', 'secret'],
        'ZENX_TPL_RECAPTCHA_CREATE_ACCOUNT' => ['reCAPTCHA on Create Account', '1', 'toggle'],
        'ZENX_TPL_RECAPTCHA_CONTACT' => ['reCAPTCHA on Contact Us', '1', 'toggle'],
        'ZENX_TPL_MAP_ENABLED' => ['Google Map enabled', '1', 'toggle'],
        'ZENX_TPL_MAP_EMBED_URL' => ['Google Map embed URL', '', 'mapurl'],
        'ZENX_TPL_MAP_HEIGHT' => ['Google Map height (px)', '350', 'int'],
        'ZENX_TPL_MAP_ON_CONTACT' => ['Map on Contact page', '1', 'toggle'],
        'ZENX_TPL_MAP_ON_FOOTER' => ['Map in Footer', '0', 'toggle'],
        'ZENX_TPL_MAP_ON_HOMEPAGE' => ['Map on Homepage', '0', 'toggle'],
        'ZENX_TPL_MAP_TITLE' => ['Map title (accessibility label)', 'Map to our store', 'text'],
        'ZENX_TPL_MAPS_API_KEY' => ['Google Maps API key (optional)', '', 'secret'],
        'ZENX_TPL_LOGO_FILE' => ['Uploaded logo file', '', 'logofile'],
        'ZENX_TPL_LOGO_ALT' => ['Logo alt text', 'Store logo', 'text'],
        'ZENX_TPL_LOGO_WIDTH' => ['Logo width (px)', '300', 'int'],
        'ZENX_TPL_LOGO_HEIGHT' => ['Logo height (px, 0 = auto)', '0', 'int'],
        'ZENX_TPL_LOGO_ON_HEADER' => ['Use uploaded logo in header', '1', 'toggle'],
        'ZENX_TPL_LOGO_ON_FOOTER' => ['Use uploaded logo in footer', '1', 'toggle'],
        'ZENX_TPL_FAVICON_FILE' => ['Uploaded favicon file', '', 'faviconfile'],
        'ZENX_TPL_BRANDS_FEATURED_SECTION' => ['Brands page: Featured Manufacturers section', '1', 'toggle'],
        'ZENX_TPL_BRANDS_OTHER_SECTION' => ['Brands page: Other Brands section', '1', 'toggle'],
        'ZENX_TPL_BRANDS_COUNTS' => ['Brands page: show product counts', '1', 'toggle'],
        'ZENX_TPL_BRANDS_URL' => ['Brands page: show manufacturer website link', '1', 'toggle'],
        'ZENX_TPL_BRANDS_URL_LABEL' => ['Brands page: manufacturer website link label (blank = Manufacturer website)', 'Manufacturer website', 'text'],
        'ZENX_TPL_BRANDS_LOGOS' => ['Brands page: show brand logos', '1', 'toggle'],
        'ZENX_TPL_BRANDS_NAMES' => ['Brands page: show brand names', '1', 'toggle'],
        'ZENX_TPL_BRANDS_TOTAL' => ['Brands page: show total / featured count line', '1', 'toggle'],
        'ZENX_TPL_BRANDS_SEARCH' => ['Brands page: show find-a-brand filter box', '1', 'toggle'],
        'ZENX_TPL_BRANDS_EMPTY' => ['Brands page: show brands with no products', '0', 'toggle'],
        'ZENX_TPL_BRANDS_COLUMNS' => ['Brands page: columns on desktop (2-6)', '4', 'int'],
        'ZENX_TPL_BRANDS_SORT' => ['Brands page: sort order', 'featured', 'brandssort'],
        'ZENX_TPL_BRANDS_FEATURED_HEADING' => ['Brands page: Featured section heading (blank = Featured Manufacturers)', 'Featured Manufacturers', 'text'],
        'ZENX_TPL_BRANDS_OTHER_HEADING' => ['Brands page: Other section heading (blank = Other Brands)', 'Other Brands', 'text'],
        'ZENX_TPL_BRANDS_HIDDEN' => ['Brands: hide manufacturer IDs (comma list, also hides from homepage scroller)', '', 'text'],
        'ZENX_TPL_HOME_BRANDS_ENABLED' => ['Homepage brand logo scroller', '1', 'toggle'],
        'ZENX_TPL_HOME_BRANDS_SOURCE' => ['Homepage scroller brands', 'featured', 'brandssource'],
        'ZENX_TPL_HOME_BRANDS_AUTOSCROLL' => ['Homepage scroller auto-scroll', '1', 'toggle'],
        'ZENX_TPL_HOME_BRANDS_SPEED' => ['Homepage scroller speed (pixels per second)', '40', 'int'],
        'ZENX_TPL_HOME_BRANDS_LIMIT' => ['Homepage scroller maximum brands', '52', 'int'],
        'ZENX_TPL_GA4_ENABLED' => ['Google Analytics 4 enabled', '0', 'toggle'],
        'ZENX_TPL_GA4_MEASUREMENT_ID' => ['GA4 Measurement ID (G-...)', '', 'ga4id'],
        'ZENX_TPL_GA4_EVENT_VIEW_ITEM' => ['GA4 event: view_item (product page)', '1', 'toggle'],
        'ZENX_TPL_GA4_EVENT_ADD_TO_CART' => ['GA4 event: add_to_cart', '1', 'toggle'],
        'ZENX_TPL_GA4_EVENT_BEGIN_CHECKOUT' => ['GA4 event: begin_checkout', '1', 'toggle'],
        'ZENX_TPL_GA4_EVENT_PURCHASE' => ['GA4 event: purchase (checkout success)', '1', 'toggle'],
        'ZENX_TPL_GA4_EVENT_SEARCH' => ['GA4 event: search', '1', 'toggle'],
        'ZENX_TPL_CATALOG_DOWNLOADS_ENABLED' => ['Catalog downloads (Resources dropdown link, catalog page, and PDFs)', '1', 'toggle'],
        'ZENX_TPL_CATALOG_HOMEPAGE_ENABLED' => ['Show catalog download section on homepage', '0', 'toggle'],
        'ZENX_TPL_CATALOG_HEADING' => ['Catalog download heading', 'Download Our Catalog', 'text'],
        'ZENX_TPL_CATALOG_TEXT' => ['Catalog download text', 'Browse our products offline. Pick a category and download its catalog PDF — pictures, model numbers, and prices as of the date shown. Large categories are split into parts so each file stays a reasonable size.', 'textarea'],
        'ZENX_TPL_CATALOG_CATEGORIES' => ['Catalog download categories', '', 'catalogcategories'],
        'ZENX_TPL_CATALOG_CHUNK_SIZE' => ['Catalog PDF products per part', '250', 'catalogchunk'],
        'ZENX_TPL_CATALOG_SHOW_PICTURES' => ['Catalog PDFs: show pictures', '1', 'toggle'],
        'ZENX_TPL_CATALOG_SHOW_PRICES' => ['Catalog PDFs: show prices', '1', 'toggle'],
        'ZENX_TPL_CATALOG_SHOW_MODEL' => ['Catalog PDFs: show model numbers', '1', 'toggle'],
        'ZENX_TPL_CATALOG_GENERATED' => ['Catalog PDFs prices as of (YYYY-MM-DD)', '', 'cataloggenerated'],
        'ZENX_TPL_BACK_TO_TOP_ENABLED' => ['Back-to-top button', '1', 'toggle'],
        'ZENX_TPL_BACK_TO_TOP_THRESHOLD' => ['Back-to-top: show after scrolling (px)', '600', 'int'],
        'ZENX_TPL_RECENTLY_VIEWED_ENABLED' => ['Homepage Recently Viewed section', '1', 'toggle'],
        'ZENX_TPL_RECENTLY_VIEWED_LIMIT' => ['Recently Viewed maximum products', '8', 'int'],
        'ZENX_TPL_RECENTLY_VIEWED_DAYS' => ['Recently Viewed: remember viewed products for (days)', '30', 'int'],
        'ZENX_TPL_COOKIE_NOTICE_ENABLED' => ['Cookie notice', '1', 'toggle'],
        'ZENX_TPL_COOKIE_NOTICE_TEXT' => ['Cookie notice text', 'We use cookies to keep your cart, remember products you viewed, and improve the store.', 'textarea'],
        'ZENX_TPL_COOKIE_NOTICE_DAYS' => ['Cookie notice: remember dismissal for (days)', '180', 'int'],
        'ZENX_TPL_COUNTDOWN_ENABLED' => ['Homepage sale countdown', '1', 'toggle'],
        'ZENX_TPL_COUNTDOWN_HEADING' => ['Sale countdown heading', 'Sale ends soon', 'text'],
        'ZENX_TPL_COUNTDOWN_WINDOW_DAYS' => ['Sale countdown: show when a special/coupon ends within (days)', '30', 'int'],
        'ZENX_TPL_COUNTDOWN_MANUAL_END' => ['Sale countdown manual end (YYYY-MM-DD HH:MM, blank = automatic)', '', 'text'],
        'ZENX_TPL_SHOP_ROOM_ENABLED' => ['Homepage category showcase section', '1', 'toggle'],
        'ZENX_TPL_SHOP_ROOM_HEADING' => ['Category showcase heading', 'Shop by Category', 'text'],
        'ZENX_TPL_SHOP_ROOM_TILES' => ['Category showcase tiles, one per line as Label | Subtitle | Category ID (blank = your first top categories)', '', 'textarea'],
        'ZENX_TPL_HOME_FEATURED_LAYOUT' => ['Homepage Featured Products layout', 'grid', 'sectionlayout'],
        'ZENX_TPL_HOME_SPECIALS_LAYOUT' => ['Homepage Specials layout', 'grid', 'sectionlayout'],
        'ZENX_TPL_HOME_NEW_LAYOUT' => ['Homepage New Arrivals layout', 'grid', 'sectionlayout'],
        'ZENX_TPL_HOME_BESTSELLERS_ENABLED' => ['Homepage Best Sellers section', '0', 'toggle'],
        'ZENX_TPL_HOME_BESTSELLERS_LAYOUT' => ['Homepage Best Sellers layout', 'grid', 'sectionlayout'],
        'ZENX_TPL_HOME_BESTSELLERS_LIMIT' => ['Best Sellers maximum products', '8', 'int'],
        'ZENX_TPL_HOME_RECENT_LAYOUT' => ['Homepage Recently Viewed layout', 'grid', 'sectionlayout'],
        'ZENX_TPL_HOME_CATEGORY_LAYOUT' => ['Homepage Shop by Category layout', 'grid', 'sectionlayout'],
        'ZENX_TPL_CAROUSEL_AUTOPLAY' => ['Homepage carousels: auto-play', '1', 'toggle'],
        'ZENX_TPL_CAROUSEL_INTERVAL' => ['Homepage carousels: seconds between moves', '5', 'int'],
        'ZENX_TPL_CAROUSEL_ARROWS' => ['Homepage carousels: show arrows', '1', 'toggle'],
        'ZENX_TPL_CAROUSEL_DOTS' => ['Homepage carousels: show dots', '1', 'toggle'],
        'ZENX_TPL_CAROUSEL_PAUSE_HOVER' => ['Homepage carousels: pause on hover / focus / touch', '1', 'toggle'],
        'ZENX_TPL_LABEL_COLOR_OPTIONS' => ['Color options label', 'Color Options', 'text'],
        'ZENX_TPL_LABEL_CALCULATOR' => ['Optional calculator label', 'Quantity Calculator', 'text'],
        'ZENX_TPL_LABEL_IN_STOCK' => ['In-stock badge label', 'In Stock', 'text'],
        'ZENX_TPL_LABEL_SHIPS_FROM_VENDOR' => ['Ships-from-vendor badge label', 'Ships from Vendor', 'text'],
        'ZENX_TPL_LABEL_SPECIAL_ORDER' => ['Special-order badge label', 'Special Order', 'text'],
        'ZENX_TPL_LABEL_VISIT_HEADING' => ['Visit heading', 'Visit Us', 'text'],
        'ZENX_TPL_HEADER_TEXT_PHONE' => ['Text-message phone (optional)', '', 'text'],
        'ZENX_TPL_SERVICE_AREA_TEXT' => ['Footer service-area text (optional)', '', 'textarea'],
    ];
}
/**
 * Main menu items shared by the admin checklist and banner overrides.
 * Every top-level category is listed dynamically in category sort order,
 * including inactive categories (third value is categories_status), so a
 * category such as Rentals can be ticked before it is enabled; it will not
 * appear storefront until the category itself is active. The legacy Parts
 * shortcut (the category named in Template Settings) and Brands (id 0) are preserved.
 */
function zenx_tpl_nav_items(): array {
    static $items = null;
    if ($items !== null) return $items;
    global $db;
    $items = [];
    if (!empty($db) && defined('TABLE_CATEGORIES') && defined('TABLE_CATEGORIES_DESCRIPTION')) {
        $language_id = (int)($_SESSION['languages_id'] ?? 1);
        if ($language_id <= 0) $language_id = 1;
        $result = $db->Execute("SELECT c.categories_id, c.categories_status, cd.categories_name
            FROM " . TABLE_CATEGORIES . " c
            LEFT JOIN " . TABLE_CATEGORIES_DESCRIPTION . " cd
              ON cd.categories_id = c.categories_id AND cd.language_id = " . $language_id . "
            WHERE c.parent_id = 0
            ORDER BY c.sort_order, cd.categories_name, c.categories_id");
        while (!$result->EOF) {
            $id = (int)$result->fields['categories_id'];
            $label = trim((string)($result->fields['categories_name'] ?? ''));
            $items[] = [$label !== '' ? $label : 'Category #' . $id, $id,
                (int)$result->fields['categories_status']];
            $result->MoveNext();
        }
        $ids = array_map(function ($item) { return (int)$item[1]; }, $items);
        $partsName = defined('ZENX_TPL_PARTS_CATEGORY') ? trim((string)ZENX_TPL_PARTS_CATEGORY) : '';
        if ($partsName !== '') {
            $result = $db->Execute("SELECT c.categories_id, c.categories_status, cd.categories_name
                FROM " . TABLE_CATEGORIES . " c
                LEFT JOIN " . TABLE_CATEGORIES_DESCRIPTION . " cd
                  ON cd.categories_id = c.categories_id AND cd.language_id = " . $language_id . "
                WHERE cd.categories_name = '" . $db->prepare_input($partsName) . "'
                ORDER BY c.categories_id LIMIT 1");
            if (!$result->EOF && !in_array((int)$result->fields['categories_id'], $ids, true)) {
                $items[] = [defined('ZENX_TPL_PARTS_LABEL') && trim((string)ZENX_TPL_PARTS_LABEL) !== '' ? (string)ZENX_TPL_PARTS_LABEL : 'Parts',
                    (int)$result->fields['categories_id'], (int)$result->fields['categories_status']];
            }
        }
    }
    if (!$items) {
        $items = [['Shop', 0, 1]];
    }
    $items[] = ['Brands', 0, 1];
    return $items;
}
function zenx_tpl_font_choices(): array {
    return ['system' => 'System default', 'Inter' => 'Inter', 'Roboto' => 'Roboto',
        'Open Sans' => 'Open Sans', 'Lato' => 'Lato', 'Montserrat' => 'Montserrat',
        'Oswald' => 'Oswald', 'Playfair Display' => 'Playfair Display',
        'Source Sans 3' => 'Source Sans 3', 'Work Sans' => 'Work Sans'];
}
/**
 * Clean a merchant-entered phone number for display + tel: links.
 * Returns '' for blank (meaning: fall back), the cleaned number, or
 * null when the value is not a usable phone number. Letters (including
 * vanity numbers and extensions) are rejected because the template
 * builds the tel: link from the digits alone, so an extension would
 * silently corrupt the dialled number. No number is hard-coded.
 */
function zenx_tpl_clean_phone(string $input): ?string {
    $phone = trim(preg_replace('/\s+/u', ' ', strip_tags($input)) ?? '');
    if ($phone === '') return '';
    if (strlen($phone) > 32) return null;
    // Optional leading +, then digits with space / - / . / ( ) grouping.
    if (!preg_match('/^\+?[0-9(][0-9 .()\-]*[0-9)]$/', $phone)) return null;
    $depth = 0;
    foreach (str_split($phone) as $char) {
        if ($char === '(') $depth++;
        if ($char === ')' && --$depth < 0) return null;
    }
    if ($depth !== 0 || strpos($phone, '()') !== false) return null;
    $digits = preg_replace('/\D+/', '', $phone) ?? '';
    $count = strlen($digits);
    if ($count < 7 || $count > 15) return null; // E.164 maximum is 15
    return $phone;
}

/** Validate a Google Maps embed URL; extract src from pasted iframe. Returns clean URL or ''. */
function zenx_tpl_clean_map_url(string $input): string {
    $input = trim($input);
    if ($input === '') return '';
    if (stripos($input, '<iframe') !== false) {
        if (!preg_match('/\bsrc\s*=\s*["\']([^"\']+)["\']/i', $input, $m)) return '';
        $input = html_entity_decode($m[1], ENT_QUOTES, 'UTF-8');
    }
    $p = parse_url($input);
    if (!$p || ($p['scheme'] ?? '') !== 'https') return '';
    $host = strtolower($p['host'] ?? '');
    $path = $p['path'] ?? '';
    $ok = ($host === 'www.google.com' && strpos($path, '/maps/embed') === 0)
        || ($host === 'maps.google.com' && ($path === '/maps' || strpos($path, '/maps/embed') === 0));
    if (!$ok) return '';
    // Rebuild from validated parts only; drop fragments and any user/pass/port.
    $url = 'https://' . $host . $path;
    if (!empty($p['query'])) $url .= '?' . $p['query'];
    return $url;
}

/** Fresh installs start with the free shipping bar hidden (0);
 *  the shop sets its own amount in Template Settings. No shipping
 *  table is consulted for the starting amount, so a table prefix
 *  cannot change it. */
function zenx_tpl_free_shipping_default(): string {
    return '0';
}

/**
 * The configuration group that stores these settings, letting Zen
 * Cart choose its number. An existing group is found through our
 * own configuration rows first, then by its title; a new group is
 * inserted without an id so the database assigns one (a fixed
 * number such as 900 can already belong to another plugin, whose
 * group must not be hidden or removed). Returns 0 when no group
 * exists yet and $create is false.
 */
function zenx_tpl_config_group_id(bool $create = false): int {
    global $db;
    if (empty($db) || !defined('TABLE_CONFIGURATION') || !defined('TABLE_CONFIGURATION_GROUP')) return 0;
    $r = $db->Execute("SELECT configuration_group_id FROM " . TABLE_CONFIGURATION
        . " WHERE configuration_key LIKE 'ZENX\\_TPL\\_%' OR configuration_key LIKE 'JNS\\_TPL\\_%'"
        . " ORDER BY configuration_id LIMIT 1");
    if (!$r->EOF && (int)$r->fields['configuration_group_id'] > 0) {
        $groupId = (int)$r->fields['configuration_group_id'];
        // Rows left in another plugin's group by the old fixed number:
        // only reuse the group when it is ours (or unclaimed by title).
        $g = $db->Execute("SELECT configuration_group_title FROM " . TABLE_CONFIGURATION_GROUP
            . " WHERE configuration_group_id = " . $groupId . " LIMIT 1");
        if ($g->EOF || (string)$g->fields['configuration_group_title'] === 'zenX Template') {
            return $groupId;
        }
        if (!$create) return $groupId;
        // fall through: create our own group and move our rows below
    } else {
        $g = $db->Execute("SELECT configuration_group_id FROM " . TABLE_CONFIGURATION_GROUP
            . " WHERE configuration_group_title = 'zenX Template' ORDER BY configuration_group_id LIMIT 1");
        if (!$g->EOF) return (int)$g->fields['configuration_group_id'];
        if (!$create) return 0;
    }
    $db->Execute("INSERT INTO " . TABLE_CONFIGURATION_GROUP
        . " (configuration_group_title, configuration_group_description, sort_order, visible)"
        . " VALUES ('zenX Template', 'zenX template settings', 900, 0)");
    $groupId = (int)$db->insert_ID();
    if ($groupId > 0) {
        // Move any of our rows that sat in another plugin's group.
        $db->Execute("UPDATE " . TABLE_CONFIGURATION . " SET configuration_group_id = " . $groupId
            . " WHERE configuration_key LIKE 'ZENX\\_TPL\\_%' OR configuration_key LIKE 'JNS\\_TPL\\_%'");
    }
    return $groupId;
}
