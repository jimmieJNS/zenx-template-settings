<?php
/** Default homepage hero slides (used until slides are saved in admin). */
function jns_tpl_home_hero_default_slides(): array {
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
function jns_tpl_style_choices(): array {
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
function jns_tpl_setting_defs(): array {
    return [
        'JNS_TPL_LAYOUT_MODE' => ['Site layout', 'wide', 'layout'],
        'JNS_TPL_HEADER_STYLE' => ['Header style', 'classic', 'headerstyle'],
        'JNS_TPL_HOME_LAYOUT' => ['Homepage layout', 'classic', 'homelayout'],
        'JNS_TPL_FOOTER_STYLE' => ['Footer style', 'classic', 'footerstyle'],
        'JNS_TPL_CATEGORY_TILE_STYLE' => ['Category tile style', 'classic', 'categorytilestyle'],
        'JNS_TPL_CATEGORY_LABEL_STYLE' => ['Category label style', 'classic', 'categorylabelstyle'],
        'JNS_TPL_PRODUCT_BADGE_STYLE' => ['Product image label / badge style', 'classic', 'productbadgestyle'],
        'JNS_TPL_LISTING_STYLE' => ['Product card / category listing style', 'classic', 'listingstyle'],
        'JNS_TPL_PAGE_LOADER_MODE' => ['Page loader', 'default', 'pageloader'],
        'JNS_TPL_PAGE_LOADER_TEXT' => ['Page loader text', 'Loading…', 'text'],
        'JNS_TPL_PAGE_LOADER_IMAGE' => ['Page loader custom image', '', 'loaderfile'],
        'JNS_TPL_PAGE_LOADER_USE_LOGO' => ['Page loader: show uploaded logo', '1', 'toggle'],
        'JNS_TPL_PAGE_LOADER_COLOR' => ['Page loader spinner / text color', '#1f6fb2', 'color'],
        'JNS_TPL_PAGE_LOADER_BG' => ['Page loader background', '#ffffff', 'color'],
        'JNS_TPL_PAGE_LOADER_TIMEOUT' => ['Page loader maximum time (seconds)', '4', 'int'],
        'JNS_TPL_FONT_HEADING' => ['Heading font', 'system', 'font'],
        'JNS_TPL_FONT_BODY' => ['Body font', 'system', 'font'],
        'JNS_TPL_FONT_SIZE_BASE' => ['Base font size (px)', '16', 'int'],
        'JNS_TPL_COLOR_PRIMARY' => ['Primary color', '#1f6fb2', 'color'],
        'JNS_TPL_COLOR_ACCENT' => ['Accent color — product brand names & logo highlight', '#e8871e', 'color'],
        'JNS_TPL_COLOR_HEADER_BG' => ['Header background', '#ffffff', 'color'],
        'JNS_TPL_COLOR_HEADER_TEXT' => ['Header text', '#17365d', 'color'],
        'JNS_TPL_COLOR_MEGA_MENU_BG' => ['Mega menu bar background', '#f7f3ec', 'color'],
        'JNS_TPL_COLOR_MEGA_MENU_TEXT' => ['Mega menu bar text', '#17365d', 'color'],
        'JNS_TPL_COLOR_FOOTER_BG' => ['Footer background', '#0f2745', 'color'],
        'JNS_TPL_COLOR_FOOTER_TEXT' => ['Footer text', '#dbe7f3', 'color'],
        'JNS_TPL_COLOR_BUTTON_BG' => ['Add to Cart button background', '#1f6fb2', 'color'],
        'JNS_TPL_COLOR_BUTTON_TEXT' => ['Button text', '#ffffff', 'color'],
        'JNS_TPL_COLOR_LINK' => ['Link color', '#1f6fb2', 'color'],
        'JNS_TPL_COLOR_SALE_BADGE' => ['Sale badge / sale price color', '#dc3545', 'color'],
        'JNS_TPL_IMG_STYLE' => ['Product image style', 'slider-zoom-lightbox', 'imagestyle'],
        'JNS_TPL_IMG_THUMB_POSITION' => ['Additional picture thumbnails position', 'bottom', 'thumbposition'],
        'JNS_TPL_IMG_HOVER_SWAP' => ['Listing hover image swap', '1', 'toggle'],
        'JNS_TPL_STICKY_HEADER' => ['Sticky header on scroll', '1', 'toggle'],
        'JNS_TPL_SEARCH_PLACEHOLDER_ROTATE' => ['Rotating search placeholder text', '1', 'toggle'],
        'JNS_TPL_SEARCH_PLACEHOLDER_PHRASES' => ['Search placeholder phrases (one per line)', "Search entire store here..\nSearch products...\nSearch services...\nSearch brands...\nSearch by keyword...\nSearch by SKU, Brand or Model#...", 'textarea'],
        'JNS_TPL_SEARCH_PLACEHOLDER_SPEED' => ['Search placeholder typing speed (ms per character)', '85', 'int'],
        'JNS_TPL_SEARCH_SUGGESTIONS' => ['Instant search suggestions', '1', 'toggle'],
        'JNS_TPL_SEARCH_SUGGESTIONS_MIN_CHARS' => ['Instant search: minimum characters', '2', 'int'],
        'JNS_TPL_SEARCH_SUGGESTIONS_MAX_RESULTS' => ['Instant search: maximum products shown', '8', 'int'],
        'JNS_TPL_MEGA_MENU' => ['Mega menu', '1', 'toggle'],
        'JNS_TPL_MEGA_MENU_STYLE' => ['Header menu style', 'full', 'megastyle'],
        'JNS_TPL_MEGA_MENU_PICTURES' => ['Mega menu category pictures', '1', 'toggle'],
        'JNS_TPL_MEGA_MENU_COUNTS' => ['Mega menu product counts', '0', 'toggle'],
        'JNS_TPL_MEGA_MENU_COLUMNS' => ['Mega menu columns', '4', 'int'],
        'JNS_TPL_NAV_HIDDEN_CATEGORIES' => ['Hidden main menu categories', '', 'navcategories'],
        'JNS_TPL_MEGA_BANNER_POSITION' => ['Mega menu banner position', 'off', 'megabannerpos'],
        'JNS_TPL_MEGA_BANNER_TITLE' => ['Mega menu banner title', '', 'text'],
        'JNS_TPL_MEGA_BANNER_TEXT' => ['Mega menu banner text', '', 'text'],
        'JNS_TPL_MEGA_BANNER_LINK' => ['Mega menu banner link', '', 'text'],
        'JNS_TPL_MEGA_BANNER_IMAGE' => ['Mega menu banner image', '', 'bannerfile'],
        'JNS_TPL_MEGA_BANNER_OVERRIDES' => ['Mega menu banner per-category overrides', '', 'megabanneroverrides'],
        'JNS_TPL_POPUP_CART' => ['Pop-up cart (Ajax add to cart)', '1', 'toggle'],
        'JNS_TPL_CALCULATOR_MODE' => ['Product calculators', 'auto', 'calculator'],
        'JNS_TPL_CALCULATOR_WASTE' => ['Optional quantity calculator default waste %', '0', 'int'],
        'JNS_TPL_COVERAGE_OVERAGE' => ['Optional coverage calculator default overage %', '10', 'int'],
        'JNS_TPL_PRODUCT_TABS_STYLE' => ['Product information tabs style', 'bottom', 'producttabs'],
        'JNS_TPL_PREV_NEXT_POSITION' => ['Previous / Next product links position', 'both', 'prevnextposition'],
        'JNS_TPL_QUICKVIEW' => ['Product Quick View', '1', 'toggle'],
        'JNS_TPL_SHORT_DESCRIPTION' => ['Brief / short description in buy box', '1', 'toggle'],
        'JNS_TPL_PRODUCT_COUNTDOWN_ENABLED' => ['Product page sale countdown in buy box', '1', 'toggle'],
        'JNS_TPL_PRODUCT_COUNTDOWN_HEADING' => ['Product page sale countdown heading', 'Sale ends soon', 'text'],
        'JNS_TPL_PRODUCT_COUNTDOWN_WINDOW_DAYS' => ['Product page sale countdown: show when this product\'s special ends within (days)', '30', 'int'],
        'JNS_TPL_ROOMVO_ENABLED' => ['Optional Roomvo visualizer module', '1', 'toggle'],
        'JNS_TPL_ROOMVO_POSITION' => ['Optional visualizer button position', 'middle-left', 'roomvoposition'],
        'JNS_TPL_ROOMVO_LOCALE' => ['Optional visualizer locale', 'en-us', 'text'],
        'JNS_TPL_BANNER_ENABLED' => ['Top banner enabled', '1', 'toggle'],
        'JNS_TPL_BANNER_TEXT' => ['Top banner text', 'Welcome — shop online or contact us for help', 'text'],
        'JNS_TPL_HOME_HERO_MODE' => ['Homepage hero', 'static', 'heromode'],
        'JNS_TPL_HOME_HERO_AUTOPLAY' => ['Homepage slideshow: auto-play', '1', 'toggle'],
        'JNS_TPL_HOME_HERO_INTERVAL' => ['Homepage slideshow: seconds per slide', '6', 'int'],
        'JNS_TPL_HOME_HERO_ARROWS' => ['Homepage slideshow: show arrows', '1', 'toggle'],
        'JNS_TPL_HOME_HERO_DOTS' => ['Homepage slideshow: show dots', '1', 'toggle'],
        'JNS_TPL_HOME_HERO_SLIDES' => ['Homepage hero slides', json_encode(jns_tpl_home_hero_default_slides()), 'heroslides'],
        'JNS_TPL_UTILITY_ENABLED' => ['Second top banner (welcome / Resources / Customer Services)', '1', 'toggle'],
        'JNS_TPL_UTILITY_POSITION' => ['Second top banner position', 'below-banner', 'utilityposition'],
        'JNS_TPL_UTILITY_MESSAGES' => ['Second top banner welcome messages (one per line)', "Welcome to our store\nShop products and services online\nContact us for help", 'textarea'],
        'JNS_TPL_UTILITY_ROTATE' => ['Second top banner: rotate welcome messages', '1', 'toggle'],
        'JNS_TPL_UTILITY_RESOURCES_ENABLED' => ['Second top banner: Resources dropdown', '1', 'toggle'],
        'JNS_TPL_UTILITY_RESOURCES_LABEL' => ['Second top banner: Resources label', 'Resources', 'text'],
        'JNS_TPL_UTILITY_RESOURCES_LINKS' => ['Second top banner: extra Resources links (Label | URL, one per line)', '', 'textarea'],
        'JNS_TPL_UTILITY_CUSTOMER_ENABLED' => ['Second top banner: Customer Services dropdown', '1', 'toggle'],
        'JNS_TPL_UTILITY_CUSTOMER_LABEL' => ['Second top banner: Customer Services label', 'Customer Services', 'text'],
        'JNS_TPL_UTILITY_CUSTOMER_LINKS' => ['Second top banner: extra Customer Services links (Label | URL, one per line)', '', 'textarea'],
        'JNS_TPL_UTILITY_SHOW_PHONE' => ['Second top banner: show phone', '0', 'toggle'],
        'JNS_TPL_UTILITY_SHOW_HOURS' => ['Second top banner: show hours', '0', 'toggle'],
        'JNS_TPL_UTILITY_SHOW_ACCOUNT' => ['Second top banner: show account link', '0', 'toggle'],
        'JNS_TPL_UTILITY_BG' => ['Second top banner background', '#0f2745', 'color'],
        'JNS_TPL_UTILITY_TEXT' => ['Second top banner text', '#ffffff', 'color'],
        'JNS_TPL_HEADER_PHONE_ENABLED' => ['Show header phone', '1', 'toggle'],
        'JNS_TPL_HEADER_PHONE' => ['Store phone', '', 'text'],
        'JNS_TPL_HEADER_HOURS_ENABLED' => ['Show header hours', '1', 'toggle'],
        'JNS_TPL_HEADER_HOURS' => ['Store hours', '', 'text'],
        'JNS_TPL_HEADER_ADDRESS_ENABLED' => ['Show header address', '1', 'toggle'],
        'JNS_TPL_HEADER_ADDRESS' => ['Store address', '', 'text'],
        'JNS_TPL_NEWSLETTER_ENABLED' => ['Footer newsletter form', '1', 'toggle'],
        'JNS_TPL_NEWSLETTER_POPUP_ENABLED' => ['Homepage newsletter pop-up', '1', 'toggle'],
        'JNS_TPL_NEWSLETTER_POPUP_DELAY' => ['Newsletter pop-up delay (seconds)', '8', 'int'],
        'JNS_TPL_NEWSLETTER_POPUP_EXIT_INTENT' => ['Newsletter pop-up: also show on exit intent', '1', 'toggle'],
        'JNS_TPL_NEWSLETTER_POPUP_HEADLINE' => ['Newsletter pop-up headline', 'Join our list and get 5% off', 'text'],
        'JNS_TPL_NEWSLETTER_POPUP_TEXT' => ['Newsletter pop-up text', 'Get specials and new products by email. New subscribers get 5% off with code WELCOME5.', 'textarea'],
        'JNS_TPL_NEWSLETTER_POPUP_BUTTON' => ['Newsletter pop-up button text', 'Get My 5% Off', 'text'],
        'JNS_TPL_NEWSLETTER_POPUP_CLOSE_DAYS' => ['Newsletter pop-up: remember a close for (days)', '30', 'int'],
        'JNS_TPL_RECAPTCHA_ENABLED' => ['Google reCAPTCHA enabled', '0', 'toggle'],
        'JNS_TPL_RECAPTCHA_SITE_KEY' => ['reCAPTCHA site key', '', 'text'],
        'JNS_TPL_RECAPTCHA_SECRET_KEY' => ['reCAPTCHA secret key', '', 'secret'],
        'JNS_TPL_RECAPTCHA_CREATE_ACCOUNT' => ['reCAPTCHA on Create Account', '1', 'toggle'],
        'JNS_TPL_RECAPTCHA_CONTACT' => ['reCAPTCHA on Contact Us', '1', 'toggle'],
        'JNS_TPL_MAP_ENABLED' => ['Google Map enabled', '1', 'toggle'],
        'JNS_TPL_MAP_EMBED_URL' => ['Google Map embed URL', '', 'mapurl'],
        'JNS_TPL_MAP_HEIGHT' => ['Google Map height (px)', '350', 'int'],
        'JNS_TPL_MAP_ON_CONTACT' => ['Map on Contact page', '1', 'toggle'],
        'JNS_TPL_MAP_ON_FOOTER' => ['Map in Footer', '0', 'toggle'],
        'JNS_TPL_MAP_ON_HOMEPAGE' => ['Map on Homepage', '0', 'toggle'],
        'JNS_TPL_MAP_TITLE' => ['Map title (accessibility label)', 'Map to our store', 'text'],
        'JNS_TPL_MAPS_API_KEY' => ['Google Maps API key (optional)', '', 'secret'],
        'JNS_TPL_LOGO_FILE' => ['Uploaded logo file', '', 'logofile'],
        'JNS_TPL_LOGO_ALT' => ['Logo alt text', 'Store logo', 'text'],
        'JNS_TPL_LOGO_WIDTH' => ['Logo width (px)', '300', 'int'],
        'JNS_TPL_LOGO_HEIGHT' => ['Logo height (px, 0 = auto)', '0', 'int'],
        'JNS_TPL_LOGO_ON_HEADER' => ['Use uploaded logo in header', '1', 'toggle'],
        'JNS_TPL_LOGO_ON_FOOTER' => ['Use uploaded logo in footer', '1', 'toggle'],
        'JNS_TPL_FAVICON_FILE' => ['Uploaded favicon file', '', 'faviconfile'],
        'JNS_TPL_BRANDS_FEATURED_SECTION' => ['Brands page: Featured Manufacturers section', '1', 'toggle'],
        'JNS_TPL_BRANDS_OTHER_SECTION' => ['Brands page: Other Brands section', '1', 'toggle'],
        'JNS_TPL_BRANDS_COUNTS' => ['Brands page: show product counts', '1', 'toggle'],
        'JNS_TPL_HOME_BRANDS_ENABLED' => ['Homepage brand logo scroller', '1', 'toggle'],
        'JNS_TPL_HOME_BRANDS_SOURCE' => ['Homepage scroller brands', 'featured', 'brandssource'],
        'JNS_TPL_HOME_BRANDS_AUTOSCROLL' => ['Homepage scroller auto-scroll', '1', 'toggle'],
        'JNS_TPL_HOME_BRANDS_SPEED' => ['Homepage scroller speed (pixels per second)', '40', 'int'],
        'JNS_TPL_HOME_BRANDS_LIMIT' => ['Homepage scroller maximum brands', '52', 'int'],
        'JNS_TPL_GREVIEWS_ENABLED' => ['Homepage Google reviews section', '1', 'toggle'],
        'JNS_TPL_GREVIEWS_HEADING' => ['Google reviews heading', 'What Our Customers Say on Google', 'text'],
        'JNS_TPL_GREVIEWS_STYLE' => ['Google reviews display style', 'scroller', 'greviewsstyle'],
        'JNS_TPL_GREVIEWS_MERCHANT_ID' => ['Google Customer Reviews merchant ID', '', 'text'],
        'JNS_TPL_GREVIEWS_PLACE_ID' => ['Google Place ID (for review refresh)', '', 'text'],
        'JNS_TPL_GREVIEWS_PLACES_API_KEY' => ['Google Places API key (review refresh, optional)', '', 'secret'],
        'JNS_TPL_GREVIEWS_MIN_RATING' => ['Google reviews minimum stars to show', '4', 'int'],
        'JNS_TPL_GREVIEWS_LIMIT' => ['Google reviews maximum to show', '8', 'int'],
        'JNS_TPL_GREVIEWS_AUTOSCROLL' => ['Google reviews scroller auto-scroll (Scroller style only)', '1', 'toggle'],
        'JNS_TPL_GREVIEWS_SPEED' => ['Google reviews scroller speed (pixels per second, Scroller style only)', '20', 'int'],
        'JNS_TPL_GREVIEWS_URL' => ['Read more reviews on Google link', '', 'text'],
        'JNS_TPL_GREVIEWS_BADGE_ENABLED' => ['Google Customer Reviews rating badge', '1', 'toggle'],
        'JNS_TPL_GREVIEWS_BADGE_POSITION' => ['Google rating badge position', 'bottom-left', 'badgeposition'],
        'JNS_TPL_GREVIEWS_OPTIN_ENABLED' => ['Google Customer Reviews opt-in on checkout success (Google may email the customer)', '0', 'toggle'],
        'JNS_TPL_GREVIEWS_DELIVERY_DAYS' => ['Google opt-in estimated delivery days', '4', 'int'],
        'JNS_TPL_GA4_ENABLED' => ['Google Analytics 4 enabled', '0', 'toggle'],
        'JNS_TPL_GA4_MEASUREMENT_ID' => ['GA4 Measurement ID (G-...)', '', 'ga4id'],
        'JNS_TPL_GA4_EVENT_VIEW_ITEM' => ['GA4 event: view_item (product page)', '1', 'toggle'],
        'JNS_TPL_GA4_EVENT_ADD_TO_CART' => ['GA4 event: add_to_cart', '1', 'toggle'],
        'JNS_TPL_GA4_EVENT_BEGIN_CHECKOUT' => ['GA4 event: begin_checkout', '1', 'toggle'],
        'JNS_TPL_GA4_EVENT_PURCHASE' => ['GA4 event: purchase (checkout success)', '1', 'toggle'],
        'JNS_TPL_GA4_EVENT_SEARCH' => ['GA4 event: search', '1', 'toggle'],
        'JNS_TPL_CATALOG_DOWNLOADS_ENABLED' => ['Catalog downloads (Resources dropdown link, catalog page, and PDFs)', '1', 'toggle'],
        'JNS_TPL_CATALOG_HOMEPAGE_ENABLED' => ['Show catalog download section on homepage', '0', 'toggle'],
        'JNS_TPL_CATALOG_HEADING' => ['Catalog download heading', 'Download Our Catalog', 'text'],
        'JNS_TPL_CATALOG_TEXT' => ['Catalog download text', 'Browse our products offline. Pick a category and download its catalog PDF — pictures, model numbers, and prices as of the date shown. Large categories are split into parts so each file stays a reasonable size.', 'textarea'],
        'JNS_TPL_CATALOG_CATEGORIES' => ['Catalog download categories', '', 'catalogcategories'],
        'JNS_TPL_CATALOG_CHUNK_SIZE' => ['Catalog PDF products per part', '250', 'catalogchunk'],
        'JNS_TPL_CATALOG_SHOW_PICTURES' => ['Catalog PDFs: show pictures', '1', 'toggle'],
        'JNS_TPL_CATALOG_SHOW_PRICES' => ['Catalog PDFs: show prices', '1', 'toggle'],
        'JNS_TPL_CATALOG_SHOW_MODEL' => ['Catalog PDFs: show model numbers', '1', 'toggle'],
        'JNS_TPL_CATALOG_GENERATED' => ['Catalog PDFs prices as of (YYYY-MM-DD)', '', 'cataloggenerated'],
        'JNS_TPL_BACK_TO_TOP_ENABLED' => ['Back-to-top button', '1', 'toggle'],
        'JNS_TPL_BACK_TO_TOP_THRESHOLD' => ['Back-to-top: show after scrolling (px)', '600', 'int'],
        'JNS_TPL_RECENTLY_VIEWED_ENABLED' => ['Homepage Recently Viewed section', '1', 'toggle'],
        'JNS_TPL_RECENTLY_VIEWED_LIMIT' => ['Recently Viewed maximum products', '8', 'int'],
        'JNS_TPL_COOKIE_NOTICE_ENABLED' => ['Cookie notice', '1', 'toggle'],
        'JNS_TPL_COOKIE_NOTICE_TEXT' => ['Cookie notice text', 'We use cookies to keep your cart, remember products you viewed, and improve the store.', 'textarea'],
        'JNS_TPL_COUNTDOWN_ENABLED' => ['Homepage sale countdown', '1', 'toggle'],
        'JNS_TPL_COUNTDOWN_HEADING' => ['Sale countdown heading', 'Sale ends soon', 'text'],
        'JNS_TPL_COUNTDOWN_WINDOW_DAYS' => ['Sale countdown: show when a special/coupon ends within (days)', '30', 'int'],
        'JNS_TPL_COUNTDOWN_MANUAL_END' => ['Sale countdown manual end (YYYY-MM-DD HH:MM, blank = automatic)', '', 'text'],
        'JNS_TPL_SHOP_ROOM_ENABLED' => ['Homepage category showcase section', '1', 'toggle'],
        'JNS_TPL_SHOP_ROOM_HEADING' => ['Category showcase heading', 'Shop by Category', 'text'],
        'JNS_TPL_HOME_FEATURED_LAYOUT' => ['Homepage Featured Products layout', 'grid', 'sectionlayout'],
        'JNS_TPL_HOME_SPECIALS_LAYOUT' => ['Homepage Specials layout', 'grid', 'sectionlayout'],
        'JNS_TPL_HOME_NEW_LAYOUT' => ['Homepage New Arrivals layout', 'grid', 'sectionlayout'],
        'JNS_TPL_HOME_BESTSELLERS_ENABLED' => ['Homepage Best Sellers section', '0', 'toggle'],
        'JNS_TPL_HOME_BESTSELLERS_LAYOUT' => ['Homepage Best Sellers layout', 'grid', 'sectionlayout'],
        'JNS_TPL_HOME_BESTSELLERS_LIMIT' => ['Best Sellers maximum products', '8', 'int'],
        'JNS_TPL_HOME_RECENT_LAYOUT' => ['Homepage Recently Viewed layout', 'grid', 'sectionlayout'],
        'JNS_TPL_HOME_CATEGORY_LAYOUT' => ['Homepage Shop by Category layout', 'grid', 'sectionlayout'],
        'JNS_TPL_CAROUSEL_AUTOPLAY' => ['Homepage carousels: auto-play', '1', 'toggle'],
        'JNS_TPL_CAROUSEL_INTERVAL' => ['Homepage carousels: seconds between moves', '5', 'int'],
        'JNS_TPL_CAROUSEL_ARROWS' => ['Homepage carousels: show arrows', '1', 'toggle'],
        'JNS_TPL_CAROUSEL_DOTS' => ['Homepage carousels: show dots', '1', 'toggle'],
        'JNS_TPL_CAROUSEL_PAUSE_HOVER' => ['Homepage carousels: pause on hover / focus / touch', '1', 'toggle'],
        'JNS_TPL_TESTIMONIALS_ENABLED' => ['Homepage testimonials section', '0', 'toggle'],
        'JNS_TPL_TESTIMONIALS_HEADING' => ['Testimonials heading', 'What Our Customers Say', 'text'],
        'JNS_TPL_TESTIMONIALS_LAYOUT' => ['Testimonials layout', 'slider', 'testimoniallayout'],
        'JNS_TPL_TESTIMONIALS_ENTRIES' => ['Testimonials (Quote | Name | Detail, one per line)', '', 'testimonials'],
        'JNS_TPL_LABEL_COLOR_OPTIONS' => ['Color options label', 'Color Options', 'text'],
        'JNS_TPL_LABEL_CALCULATOR' => ['Optional calculator label', 'Quantity Calculator', 'text'],
        'JNS_TPL_LABEL_SHIPS_FROM_VENDOR' => ['Ships-from-vendor label', 'Ships from Vendor', 'text'],
        'JNS_TPL_LABEL_VISIT_HEADING' => ['Visit heading', 'Visit Us', 'text'],
        'JNS_TPL_HEADER_TEXT_PHONE' => ['Text-message phone (optional)', '', 'text'],
        'JNS_TPL_SERVICE_AREA_TEXT' => ['Footer service-area text (optional)', '', 'textarea'],
    ];
}
/**
 * Main menu items shared by the admin checklist and banner overrides.
 * Every top-level category is listed dynamically in category sort order,
 * including inactive categories (third value is categories_status), so a
 * category such as Rentals can be ticked before it is enabled; it will not
 * appear storefront until the category itself is active. The legacy Parts
 * shortcut (Replacement Parts, id 220) and Brands (id 0) are preserved.
 */
function jns_tpl_nav_items(): array {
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
        if (!in_array(220, $ids, true)) {
            $result = $db->Execute("SELECT c.categories_id, c.categories_status, cd.categories_name
                FROM " . TABLE_CATEGORIES . " c
                LEFT JOIN " . TABLE_CATEGORIES_DESCRIPTION . " cd
                  ON cd.categories_id = c.categories_id AND cd.language_id = " . $language_id . "
                WHERE c.categories_id = 220
                LIMIT 1");
            if (!$result->EOF && stripos((string)($result->fields['categories_name'] ?? ''), 'Replacement Parts') !== false) {
                $items[] = ['Parts', 220, (int)$result->fields['categories_status']];
            }
        }
    }
    if (!$items) {
        $items = [['Shop', 0, 1]];
    }
    $items[] = ['Brands', 0, 1];
    return $items;
}
function jns_tpl_font_choices(): array {
    return ['system' => 'System default', 'Inter' => 'Inter', 'Roboto' => 'Roboto',
        'Open Sans' => 'Open Sans', 'Lato' => 'Lato', 'Montserrat' => 'Montserrat',
        'Oswald' => 'Oswald', 'Playfair Display' => 'Playfair Display',
        'Source Sans 3' => 'Source Sans 3', 'Work Sans' => 'Work Sans'];
}
/** Validate a Google Maps embed URL; extract src from pasted iframe. Returns clean URL or ''. */
function jns_tpl_clean_map_url(string $input): string {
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
