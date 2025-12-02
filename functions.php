<?php
/**
 * CreativeMicroInk WordPress Theme Functions
 * 
 * @package CreativeMicroInk
 * @version 1.0.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup
 */
function creativemicroink_theme_setup() {
    // Add theme support for various features
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script'
    ));
    
    // Add support for responsive embeds
    add_theme_support('responsive-embeds');
    
    // Add support for wide and full width blocks
    add_theme_support('align-wide');
    
    // Add support for custom line height
    add_theme_support('custom-line-height');
    
    // Add support for custom spacing
    add_theme_support('custom-spacing');
    
    // Add support for custom units
    add_theme_support('custom-units');
    
    // Add support for editor color palette
    add_theme_support('editor-color-palette', array(
        array(
            'name' => 'Primary Cream',
            'slug' => 'primary-cream',
            'color' => '#FAF7F2',
        ),
        array(
            'name' => 'Secondary Gray',
            'slug' => 'secondary-gray',
            'color' => '#F5F3F0',
        ),
        array(
            'name' => 'Light Gray',
            'slug' => 'light-gray',
            'color' => '#E8E5E1',
        ),
        array(
            'name' => 'Medium Gray',
            'slug' => 'medium-gray',
            'color' => '#9B9B9B',
        ),
        array(
            'name' => 'Dark Gray',
            'slug' => 'dark-gray',
            'color' => '#4A4A4A',
        ),
        array(
            'name' => 'Accent Rose',
            'slug' => 'accent-rose',
            'color' => '#D4A574',
        ),
        array(
            'name' => 'Accent Mauve',
            'slug' => 'accent-mauve',
            'color' => '#C8A2A2',
        ),
        array(
            'name' => 'Text Dark',
            'slug' => 'text-dark',
            'color' => '#2D2D2D',
        ),
        array(
            'name' => 'White',
            'slug' => 'white',
            'color' => '#FFFFFF',
        ),
    ));
    
    // Add support for custom font sizes
    add_theme_support('editor-font-sizes', array(
        array(
            'name' => 'Small',
            'slug' => 'small',
            'size' => 14,
        ),
        array(
            'name' => 'Normal',
            'slug' => 'normal',
            'size' => 16,
        ),
        array(
            'name' => 'Medium',
            'slug' => 'medium',
            'size' => 20,
        ),
        array(
            'name' => 'Large',
            'slug' => 'large',
            'size' => 24,
        ),
        array(
            'name' => 'Extra Large',
            'slug' => 'extra-large',
            'size' => 32,
        ),
        array(
            'name' => 'Huge',
            'slug' => 'huge',
            'size' => 48,
        ),
    ));
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => 'Primary Navigation',
        'footer' => 'Footer Navigation',
    ));
    
    // Add support for automatic feed links
    add_theme_support('automatic-feed-links');
}
add_action('after_setup_theme', 'creativemicroink_theme_setup');

/**
 * Enqueue scripts and styles
 */
function creativemicroink_scripts() {
    // Enqueue Google Fonts
    wp_enqueue_style(
        'creativemicroink-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap',
        array(),
        null
    );

    // Enqueue main stylesheet (main.css has all the styles)
    wp_enqueue_style(
        'creativemicroink-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array('creativemicroink-fonts'),
        wp_get_theme()->get('Version')
    );

    // Enqueue required stylesheet (style.css for theme metadata)
    wp_enqueue_style(
        'creativemicroink-style',
        get_stylesheet_uri(),
        array('creativemicroink-main'),
        wp_get_theme()->get('Version')
    );

    // Enqueue theme JavaScript
    wp_enqueue_script(
        'creativemicroink-script',
        get_template_directory_uri() . '/assets/js/theme.js',
        array(),
        wp_get_theme()->get('Version'),
        true
    );

    // Enqueue mobile menu JavaScript
    wp_enqueue_script(
        'creativemicroink-mobile-menu',
        get_template_directory_uri() . '/assets/js/mobile-menu.js',
        array(),
        wp_get_theme()->get('Version'),
        true
    );

    // Enqueue gallery filter JavaScript only on gallery page
    if (is_page_template('page-gallery.html') || is_page('gallery')) {
        wp_enqueue_script(
            'creativemicroink-gallery-filter',
            get_template_directory_uri() . '/assets/js/gallery-filter.js',
            array(),
            wp_get_theme()->get('Version'),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'creativemicroink_scripts');

/**
 * Add editor styles
 */
function creativemicroink_editor_styles() {
    add_theme_support('editor-styles');
    // Editor styles are handled by theme.json in FSE themes
}
add_action('after_setup_theme', 'creativemicroink_editor_styles');

/**
 * Register block patterns
 */
function creativemicroink_register_block_patterns() {
    // Hero section pattern
    register_block_pattern(
        'creativemicroink/hero-section',
        array(
            'title' => 'Hero Section',
            'description' => 'A large hero section with title, subtitle and call-to-action button',
            'content' => '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"6rem","bottom":"6rem","left":"1.5rem","right":"1.5rem"}}},"backgroundColor":"primary-cream","className":"hero-section"} -->
<div class="wp-block-group alignfull hero-section has-primary-cream-background-color has-background" style="padding-top:6rem;padding-right:1.5rem;padding-bottom:6rem;padding-left:1.5rem"><!-- wp:group {"layout":{"type":"constrained","contentSize":"800px"}} -->
<div class="wp-block-group"><!-- wp:heading {"textAlign":"center","level":1,"fontSize":"huge","className":"hero-title"} -->
<h1 class="wp-block-heading has-text-align-center hero-title has-huge-font-size">Enhance Your Natural Beauty</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","fontSize":"large","className":"hero-subtitle"} -->
<p class="has-text-align-center hero-subtitle has-large-font-size">Professional permanent makeup services to give you confidence and save you time every day.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"2.5rem"}}}} -->
<div class="wp-block-buttons" style="margin-top:2.5rem"><!-- wp:button {"backgroundColor":"accent-rose","textColor":"white","className":"btn btn-primary btn-large"} -->
<div class="wp-block-button btn btn-primary btn-large"><a class="wp-block-button__link has-white-color has-accent-rose-background-color has-text-color has-background wp-element-button" href="/booking-page">Book Your Consultation</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->',
            'categories' => array('creativemicroink'),
        )
    );
    
    // Service card pattern
    register_block_pattern(
        'creativemicroink/service-card',
        array(
            'title' => 'Service Card',
            'description' => 'A service card with icon, title, description, price and duration',
            'content' => '<!-- wp:group {"style":{"spacing":{"padding":{"top":"2.5rem","bottom":"2.5rem","left":"2.5rem","right":"2.5rem"},"border":{"radius":"20px"}},"border":{"radius":"20px"}},"backgroundColor":"white","className":"service-card"} -->
<div class="wp-block-group service-card has-white-background-color has-background" style="border-radius:20px;padding-top:2.5rem;padding-right:2.5rem;padding-bottom:2.5rem;padding-left:2.5rem"><!-- wp:group {"layout":{"type":"constrained","contentSize":"80px"},"className":"service-icon"} -->
<div class="wp-block-group service-icon"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"2rem"}},"textColor":"white"} -->
<p class="has-text-align-center has-white-color has-text-color" style="font-size:2rem">✨</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:heading {"textAlign":"center","level":3,"className":"service-title"} -->
<h3 class="wp-block-heading has-text-align-center service-title">Eyebrow Microblading</h3>
<!-- /wp:heading -->

<!-- wp:paragraph {"align":"center","className":"service-description"} -->
<p class="has-text-align-center service-description">Natural-looking hair strokes that enhance your eyebrow shape and fullness.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600"}},"textColor":"accent-rose","fontSize":"medium","className":"service-price"} -->
<p class="has-text-align-center service-price has-accent-rose-color has-text-color has-medium-font-size" style="font-weight:600">From $350</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontStyle":"italic"}},"textColor":"medium-gray","fontSize":"small","className":"service-duration"} -->
<p class="has-text-align-center service-duration has-medium-gray-color has-text-color has-small-font-size" style="font-style:italic">2-3 hours</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->',
            'categories' => array('creativemicroink'),
        )
    );
    
    // Testimonial pattern
    register_block_pattern(
        'creativemicroink/testimonial',
        array(
            'title' => 'Testimonial',
            'description' => 'A testimonial card with quote, author and rating',
            'content' => '<!-- wp:group {"style":{"spacing":{"padding":{"top":"2.5rem","bottom":"2.5rem","left":"2.5rem","right":"2.5rem"},"border":{"radius":"20px"}},"border":{"radius":"20px"}},"backgroundColor":"white","className":"testimonial-card"} -->
<div class="wp-block-group testimonial-card has-white-background-color has-background" style="border-radius:20px;padding-top:2.5rem;padding-right:2.5rem;padding-bottom:2.5rem;padding-left:2.5rem"><!-- wp:paragraph {"align":"center","style":{"typography":{"fontStyle":"italic","fontSize":"1.25rem"}},"textColor":"dark-gray","className":"testimonial-quote"} -->
<p class="has-text-align-center testimonial-quote has-dark-gray-color has-text-color" style="font-style:italic;font-size:1.25rem">"The results exceeded my expectations! My eyebrows look so natural and I save so much time each morning."</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","style":{"typography":{"fontWeight":"600"}},"textColor":"text-dark","className":"testimonial-author"} -->
<p class="has-text-align-center testimonial-author has-text-dark-color has-text-color" style="font-weight:600">Sarah M.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"align":"center","className":"testimonial-rating"} -->
<p class="has-text-align-center testimonial-rating">⭐⭐⭐⭐⭐</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->',
            'categories' => array('creativemicroink'),
        )
    );
}
add_action('init', 'creativemicroink_register_block_patterns');

/**
 * Register pattern categories
 */
function creativemicroink_register_pattern_categories() {
    register_block_pattern_category(
        'creativemicroink',
        array(
            'label' => 'CreativeMicroInk',
            'description' => 'Patterns for the CreativeMicroInk theme',
        )
    );
}
add_action('init', 'creativemicroink_register_pattern_categories');

/**
 * Customize the excerpt
 */
function creativemicroink_custom_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'creativemicroink_custom_excerpt_length', 999);

/**
 * Add custom body classes
 */
function creativemicroink_body_classes($classes) {
    return $classes;
}
add_filter('body_class', 'creativemicroink_body_classes');

/**
 * Add inline SVG support for admin
 */
function creativemicroink_mime_types($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'creativemicroink_mime_types');

/**
 * Enqueue block editor assets
 */
function creativemicroink_block_editor_assets() {
    // Block editor styles are handled by theme.json in FSE themes
}
add_action('enqueue_block_editor_assets', 'creativemicroink_block_editor_assets');

/**
 * Add custom image sizes
 */
function creativemicroink_image_sizes() {
    add_image_size('service-thumbnail', 400, 300, true);
    add_image_size('gallery-square', 600, 600, true);
    add_image_size('hero-background', 1920, 1080, true);
}
add_action('after_setup_theme', 'creativemicroink_image_sizes');

/**
 * Customize the WordPress admin
 */
function creativemicroink_admin_customizations() {
    // Add custom CSS for admin
    echo '<style>
        .block-editor-page .editor-styles-wrapper {
            font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }
        
        .components-color-palette__item[aria-label*="Accent rose"] .components-color-palette__color {
            background: #D4A574 !important;
        }
        
        .components-color-palette__item[aria-label*="Accent mauve"] .components-color-palette__color {
            background: #C8A2A2 !important;
        }
    </style>';
}
add_action('admin_head', 'creativemicroink_admin_customizations');

/**
 * Security enhancements
 */
function creativemicroink_security_headers() {
    if (!is_admin()) {
        header('X-Content-Type-Options: nosniff');
        header('X-Frame-Options: SAMEORIGIN');
        header('X-XSS-Protection: 1; mode=block');
        header('Referrer-Policy: strict-origin-when-cross-origin');
    }
}
add_action('send_headers', 'creativemicroink_security_headers');

/**
 * Remove WordPress version from head
 */
remove_action('wp_head', 'wp_generator');

/**
 * Disable XML-RPC
 */
add_filter('xmlrpc_enabled', '__return_false');

/**
 * Performance optimizations
 */
function creativemicroink_performance_optimizations() {
    // Remove emoji scripts if not needed
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('admin_print_styles', 'print_emoji_styles');

    // Remove unnecessary head elements
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');

    // Remove REST API links from head
    remove_action('wp_head', 'rest_output_link_wp_head');
    remove_action('wp_head', 'wp_oembed_add_discovery_links');
}
add_action('init', 'creativemicroink_performance_optimizations');

/**
 * Add SEO meta tags
 */
function creativemicroink_seo_meta_tags() {
    // Get current page info
    $site_name = get_bloginfo('name');
    $site_description = get_bloginfo('description');
    $page_title = wp_get_document_title();

    // Default meta description
    $meta_description = 'Professional permanent makeup services in Tampa, FL. Specializing in microblading, eyeliner, and lip blush. Book your consultation with Creative Micro Ink today.';

    // Page-specific descriptions
    if (is_page('services')) {
        $meta_description = 'Explore our permanent makeup services: microblading, powder brows, eyeliner, and lip blush. Natural-looking results that enhance your beauty.';
    } elseif (is_page('gallery')) {
        $meta_description = 'View our portfolio of beautiful permanent makeup transformations. See real results from our eyebrow, eyeliner, and lip services.';
    } elseif (is_page('about')) {
        $meta_description = 'Meet Damariz Roldan, your dedicated permanent makeup artist in Tampa. Passionate about creating natural, beautiful results with personalized care.';
    } elseif (is_page('contact')) {
        $meta_description = 'Get in touch with Creative Micro Ink. Schedule your consultation today. Located at 1612 W Water Ave Ste 103, Tampa, FL 33604.';
    }

    // Output meta tags
    echo "\n<!-- SEO Meta Tags -->\n";
    echo '<meta name="description" content="' . esc_attr($meta_description) . '">' . "\n";
    echo '<meta name="keywords" content="permanent makeup, microblading, Tampa FL, eyebrow tattoo, eyeliner tattoo, lip blush, cosmetic tattooing, permanent cosmetics, beauty services">' . "\n";
    echo '<meta name="author" content="Creative Micro Ink">' . "\n";

    // Get site icon or default image
    $og_image = get_site_icon_url(512);
    if (empty($og_image)) {
        $og_image = get_template_directory_uri() . '/screenshot.png';
    }

    // Open Graph tags for social media
    echo "\n<!-- Open Graph / Facebook -->\n";
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr($site_name) . '">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($page_title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($meta_description) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url(get_permalink()) . '">' . "\n";
    echo '<meta property="og:image" content="' . esc_url($og_image) . '">' . "\n";

    // Twitter Card tags
    echo "\n<!-- Twitter -->\n";
    echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
    echo '<meta name="twitter:title" content="' . esc_attr($page_title) . '">' . "\n";
    echo '<meta name="twitter:description" content="' . esc_attr($meta_description) . '">' . "\n";
    echo '<meta name="twitter:image" content="' . esc_url($og_image) . '">' . "\n";

    // Local Business Schema
    if (is_front_page()) {
        echo "\n<!-- Schema.org JSON-LD -->\n";
        echo '<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BeautySalon",
  "name": "Creative Micro Ink",
  "image": "' . esc_url($og_image) . '",
  "description": "' . esc_js($meta_description) . '",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "1612 W Water Ave Ste 103",
    "addressLocality": "Tampa",
    "addressRegion": "FL",
    "postalCode": "33604",
    "addressCountry": "US"
  },
  "telephone": "+1-718-954-5525",
  "priceRange": "$280-$350",
  "openingHoursSpecification": {
    "@type": "OpeningHoursSpecification",
    "dayOfWeek": [
      "Monday",
      "Tuesday",
      "Wednesday",
      "Thursday",
      "Friday",
      "Saturday",
      "Sunday"
    ],
    "opens": "09:00",
    "closes": "21:00"
  },
  "sameAs": [
    "https://instagram.com/creativemicroink",
    "https://facebook.com/creativemicroink"
  ]
}
</script>' . "\n";
    }
}
add_action('wp_head', 'creativemicroink_seo_meta_tags');


// Disable blog features added by ChatGPT
add_action('init', function () {
    // Hide Posts from admin menu
    remove_menu_page('edit.php');
});


/**
 * Handle contact form submission
 */
function creativemicroink_handle_contact_form() {
    // Verify nonce for security
    if (!isset($_POST['contact_nonce']) || !wp_verify_nonce($_POST['contact_nonce'], 'creative_micro_contact')) {
        wp_die('Security check failed', 'Error', array('response' => 403));
    }

    // Sanitize form inputs
    $name = sanitize_text_field($_POST['contact_name']);
    $email = sanitize_email($_POST['contact_email']);
    $phone = sanitize_text_field($_POST['contact_phone']);
    $birthday = sanitize_text_field($_POST['contact_birthday']);
    $message = sanitize_textarea_field($_POST['contact_message']);

    // Validate required fields
    if (empty($name) || empty($email) || empty($phone) || empty($birthday) || empty($message)) {
        wp_die('All fields are required', 'Error', array('response' => 400));
    }

    // Validate email format
    if (!is_email($email)) {
        wp_die('Invalid email address', 'Error', array('response' => 400));
    }

    // Prepare email
    $to = 'Creativemicroink@gmail.com';
    $subject = 'CREATIVE MICRO INK INQUIRY';

    $email_message = "You have received a new contact form submission:\n\n";
    $email_message .= "Name: " . $name . "\n";
    $email_message .= "Email: " . $email . "\n";
    $email_message .= "Phone: " . $phone . "\n";
    $email_message .= "Birthday: " . $birthday . "\n\n";
    $email_message .= "Message:\n" . $message . "\n";

    // Set headers for HTML email
    $headers = array(
        'Content-Type: text/plain; charset=UTF-8',
        'From: Creative Micro Ink Website <noreply@' . parse_url(home_url(), PHP_URL_HOST) . '>',
        'Reply-To: ' . $name . ' <' . $email . '>'
    );

    // Send email
    $sent = wp_mail($to, $subject, $email_message, $headers);

    if ($sent) {
        // Redirect back to contact page with success message
        wp_redirect(add_query_arg('contact', 'success', wp_get_referer()));
        exit;
    } else {
        // Redirect back with error message
        wp_redirect(add_query_arg('contact', 'error', wp_get_referer()));
        exit;
    }
}
add_action('admin_post_nopriv_creative_micro_contact_form', 'creativemicroink_handle_contact_form');
add_action('admin_post_creative_micro_contact_form', 'creativemicroink_handle_contact_form');


?>