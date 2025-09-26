<?php
/**
 * LumaBlog Theme Functions
 * Professional blog theme with advanced customization options
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Theme constants
define('LUMABLOG_VERSION', '1.0.0');
define('LUMABLOG_THEME_DIR', get_template_directory());
define('LUMABLOG_THEME_URI', get_template_directory_uri());

/**
 * Theme Setup
 */
function lumablog_setup() {
    // Make theme available for translation
    load_theme_textdomain('lumablog', LUMABLOG_THEME_DIR . '/languages');
    
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');
    
    // Let WordPress manage the document title
    add_theme_support('title-tag');
    
    // Enable support for Post Thumbnails
    add_theme_support('post-thumbnails');
    
    // Custom image sizes
    add_image_size('lumablog-featured', 1200, 675, true);      // 16:9 ratio
    add_image_size('lumablog-grid', 600, 400, true);           // Grid layout
    add_image_size('lumablog-list', 400, 300, true);           // List layout
    add_image_size('lumablog-hero', 1600, 900, true);          // Hero image
    add_image_size('lumablog-thumbnail', 300, 200, true);       // Small thumbnail
    
    // Custom logo support
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
        'header-text' => array('site-title', 'site-description'),
    ));
    
    // HTML5 support
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
        'navigation-widgets',
    ));
    
    // Post formats
    add_theme_support('post-formats', array(
        'aside',
        'image',
        'video',
        'quote',
        'link',
        'gallery',
        'audio',
    ));
    
    // Custom background
    add_theme_support('custom-background', array(
        'default-color' => 'ffffff',
    ));
    
    // Custom header
    add_theme_support('custom-header', array(
        'default-image'      => '',
        'default-text-color' => '2c3e50',
        'width'              => 2000,
        'height'             => 1200,
        'flex-height'        => true,
        'flex-width'         => true,
    ));
    
    // Navigation menus
    register_nav_menus(array(
        'primary'   => esc_html__('Primary Menu', 'lumablog'),
        'footer'    => esc_html__('Footer Menu', 'lumablog'),
        'social'    => esc_html__('Social Links', 'lumablog'),
        'mobile'    => esc_html__('Mobile Menu', 'lumablog'),
    ));
    
    // Editor styles
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor-style.css');
    
    // Responsive embeds
    add_theme_support('responsive-embeds');
    
    // Wide alignment
    add_theme_support('align-wide');
    
    // Block editor color palette
    add_theme_support('editor-color-palette', array(
        array(
            'name'  => esc_html__('Primary', 'lumablog'),
            'slug'  => 'primary',
            'color' => get_theme_mod('lumablog_primary_color', '#2c3e50'),
        ),
        array(
            'name'  => esc_html__('Secondary', 'lumablog'),
            'slug'  => 'secondary',
            'color' => get_theme_mod('lumablog_secondary_color', '#3498db'),
        ),
        array(
            'name'  => esc_html__('Accent', 'lumablog'),
            'slug'  => 'accent',
            'color' => get_theme_mod('lumablog_accent_color', '#e67e22'),
        ),
    ));
    
    // Block editor font sizes
    add_theme_support('editor-font-sizes', array(
        array(
            'name' => esc_html__('Small', 'lumablog'),
            'size' => 14,
            'slug' => 'small'
        ),
        array(
            'name' => esc_html__('Normal', 'lumablog'),
            'size' => 18,
            'slug' => 'normal'
        ),
        array(
            'name' => esc_html__('Large', 'lumablog'),
            'size' => 24,
            'slug' => 'large'
        ),
        array(
            'name' => esc_html__('Huge', 'lumablog'),
            'size' => 32,
            'slug' => 'huge'
        ),
    ));
    
    // Content width
    if (!isset($content_width)) {
        $content_width = 800;
    }
}
add_action('after_setup_theme', 'lumablog_setup');

/**
 * Register widget areas
 */
function lumablog_widgets_init() {
    // Primary sidebar
    register_sidebar(array(
        'name'          => esc_html__('Primary Sidebar', 'lumablog'),
        'id'            => 'sidebar-1',
        'description'   => esc_html__('Add widgets here to appear in your primary sidebar.', 'lumablog'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    // Footer widgets
    register_sidebar(array(
        'name'          => esc_html__('Footer Widget 1', 'lumablog'),
        'id'            => 'footer-1',
        'description'   => esc_html__('First footer widget area.', 'lumablog'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => esc_html__('Footer Widget 2', 'lumablog'),
        'id'            => 'footer-2',
        'description'   => esc_html__('Second footer widget area.', 'lumablog'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ));
    
    register_sidebar(array(
        'name'          => esc_html__('Footer Widget 3', 'lumablog'),
        'id'            => 'footer-3',
        'description'   => esc_html__('Third footer widget area.', 'lumablog'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="footer-widget-title">',
        'after_title'   => '</h4>',
    ));
    
    // Header widget (for ads, etc.)
    register_sidebar(array(
        'name'          => esc_html__('Header Widget', 'lumablog'),
        'id'            => 'header-widget',
        'description'   => esc_html__('Widget area in the header, perfect for ads or announcements.', 'lumablog'),
        'before_widget' => '<div id="%1$s" class="header-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4 class="header-widget-title">',
        'after_title'   => '</h4>',
    ));
}
add_action('widgets_init', 'lumablog_widgets_init');

/**
 * Enqueue scripts and styles
 */
function lumablog_scripts() {
    // Main stylesheet
    wp_enqueue_style('lumablog-style', get_stylesheet_uri(), array(), LUMABLOG_VERSION);
    
    // Google Fonts (if enabled in customizer)
    $google_fonts = get_theme_mod('lumablog_google_fonts', true);
    if ($google_fonts) {
        $font_url = lumablog_get_google_fonts_url();
        if (!empty($font_url)) {
            wp_enqueue_style('lumablog-google-fonts', $font_url, array(), null);
        }
    }
    
    // Main theme JavaScript
    wp_enqueue_script('lumablog-script', LUMABLOG_THEME_URI . '/assets/js/theme.js', array('jquery'), LUMABLOG_VERSION, true);
    
    // Localize script
    wp_localize_script('lumablog-script', 'lumablogAjax', array(
        'ajaxurl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('lumablog_nonce'),
    ));
    
    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
    
    // Customizer styles
    if (is_customize_preview()) {
        wp_enqueue_style('lumablog-customizer', LUMABLOG_THEME_URI . '/assets/css/customizer.css', array('lumablog-style'), LUMABLOG_VERSION);
        wp_enqueue_script('lumablog-customizer', LUMABLOG_THEME_URI . '/assets/js/customizer.js', array('jquery', 'customize-preview'), LUMABLOG_VERSION, true);
    }
}
add_action('wp_enqueue_scripts', 'lumablog_scripts');

/**
 * Add custom CSS from theme options
 */
function lumablog_custom_css() {
    $custom_css = '';
    
    // Primary color
    $primary_color = get_theme_mod('lumablog_primary_color', '#2c3e50');
    if ($primary_color !== '#2c3e50') {
        $custom_css .= ':root { --color-primary: ' . esc_attr($primary_color) . '; }' . "\n";
    }
    
    // Secondary color
    $secondary_color = get_theme_mod('lumablog_secondary_color', '#3498db');
    if ($secondary_color !== '#3498db') {
        $custom_css .= ':root { --color-secondary: ' . esc_attr($secondary_color) . '; }' . "\n";
    }
    
    // Accent color
    $accent_color = get_theme_mod('lumablog_accent_color', '#e67e22');
    if ($accent_color !== '#e67e22') {
        $custom_css .= ':root { --color-accent: ' . esc_attr($accent_color) . '; }' . "\n";
    }
    
    // Typography
    $body_font = get_theme_mod('lumablog_body_font', 'system');
    $heading_font = get_theme_mod('lumablog_heading_font', 'serif');
    
    if ($body_font !== 'system') {
        $custom_css .= ':root { --font-primary: "' . esc_attr($body_font) . '", sans-serif; }' . "\n";
    }
    
    if ($heading_font !== 'serif') {
        $custom_css .= ':root { --font-secondary: "' . esc_attr($heading_font) . '", serif; }' . "\n";
    }
    
    // Font sizes
    $body_font_size = get_theme_mod('lumablog_body_font_size', 18);
    if ($body_font_size !== 18) {
        $custom_css .= ':root { --font-size-md: ' . esc_attr($body_font_size) . 'px; }' . "\n";
    }
    
    // Line height
    $line_height = get_theme_mod('lumablog_line_height', 1.75);
    if ($line_height !== 1.75) {
        $custom_css .= ':root { --line-height-relaxed: ' . esc_attr($line_height) . '; }' . "\n";
    }
    
    // Container width
    $container_width = get_theme_mod('lumablog_container_width', 1200);
    if ($container_width !== 1200) {
        $custom_css .= ':root { --container-max-width: ' . esc_attr($container_width) . 'px; }' . "\n";
    }
    
    // Output custom CSS
    if (!empty($custom_css)) {
        echo '<style type="text/css" id="lumablog-custom-css">' . $custom_css . '</style>' . "\n";
    }
}
add_action('wp_head', 'lumablog_custom_css', 15);

/**
 * Get Google Fonts URL
 */
function lumablog_get_google_fonts_url() {
    $fonts = array();
    
    $body_font = get_theme_mod('lumablog_body_font', 'system');
    $heading_font = get_theme_mod('lumablog_heading_font', 'serif');
    
    // Popular font combinations
    $google_fonts = array(
        'inter' => 'Inter:300,400,500,600,700',
        'roboto' => 'Roboto:300,400,500,700',
        'open-sans' => 'Open+Sans:300,400,600,700',
        'lato' => 'Lato:300,400,700',
        'source-sans' => 'Source+Sans+Pro:300,400,600,700',
        'poppins' => 'Poppins:300,400,500,600,700',
        'nunito' => 'Nunito:300,400,600,700',
        'playfair' => 'Playfair+Display:400,700',
        'merriweather' => 'Merriweather:300,400,700',
        'lora' => 'Lora:400,500,600,700',
        'crimson' => 'Crimson+Text:400,600,700',
    );
    
    if (isset($google_fonts[$body_font])) {
        $fonts[] = $google_fonts[$body_font];
    }
    
    if (isset($google_fonts[$heading_font]) && $heading_font !== $body_font) {
        $fonts[] = $google_fonts[$heading_font];
    }
    
    if (!empty($fonts)) {
        return 'https://fonts.googleapis.com/css2?family=' . implode('&family=', $fonts) . '&display=swap';
    }
    
    return '';
}

/**
 * Custom excerpt length
 */
function lumablog_excerpt_length($length) {
    $excerpt_length = get_theme_mod('lumablog_excerpt_length', 25);
    return absint($excerpt_length);
}
add_filter('excerpt_length', 'lumablog_excerpt_length');

/**
 * Custom excerpt more
 */
function lumablog_excerpt_more($more) {
    if (is_admin()) {
        return $more;
    }
    return '&hellip;';
}
add_filter('excerpt_more', 'lumablog_excerpt_more');

/**
 * Add read more link to excerpt
 */
function lumablog_excerpt_read_more_link($excerpt) {
    if (is_admin()) {
        return $excerpt;
    }
    
    $read_more_text = get_theme_mod('lumablog_read_more_text', __('Continue Reading', 'lumablog'));
    $link = ' <a href="' . esc_url(get_permalink()) . '" class="read-more-link">' . esc_html($read_more_text) . ' →</a>';
    
    return $excerpt . $link;
}
add_filter('the_excerpt', 'lumablog_excerpt_read_more_link');

/**
 * Custom post navigation
 */
function lumablog_post_navigation() {
    the_posts_pagination(array(
        'mid_size'  => 2,
        'prev_text' => '← ' . __('Previous', 'lumablog'),
        'next_text' => __('Next', 'lumablog') . ' →',
        'class'     => 'lumablog-pagination',
    ));
}

/**
 * Reading time calculation
 */
function lumablog_reading_time() {
    $content = get_post_field('post_content', get_the_ID());
    $word_count = str_word_count(strip_tags($content));
    $reading_time = ceil($word_count / 200); // 200 words per minute
    
    return max(1, $reading_time);
}

/**
 * Get post layout from customizer or meta
 */
function lumablog_get_post_layout() {
    $layout = get_post_meta(get_the_ID(), '_lumablog_post_layout', true);
    
    if (empty($layout)) {
        $layout = get_theme_mod('lumablog_blog_layout', 'grid');
    }
    
    return $layout;
}

/**
 * Get sidebar layout
 */
function lumablog_get_sidebar_layout() {
    if (is_singular()) {
        $layout = get_post_meta(get_the_ID(), '_lumablog_sidebar_layout', true);
        if (!empty($layout)) {
            return $layout;
        }
    }
    
    if (is_home() || is_archive()) {
        return get_theme_mod('lumablog_archive_sidebar', 'right');
    }
    
    if (is_singular('post')) {
        return get_theme_mod('lumablog_single_sidebar', 'right');
    }
    
    if (is_page()) {
        return get_theme_mod('lumablog_page_sidebar', 'none');
    }
    
    return 'right';
}

/**
 * Body classes
 */
function lumablog_body_classes($classes) {
    // Blog layout
    if (is_home() || is_archive()) {
        $blog_layout = get_theme_mod('lumablog_blog_layout', 'grid');
        $classes[] = 'blog-layout-' . $blog_layout;
    }
    
    // Sidebar layout
    $sidebar_layout = lumablog_get_sidebar_layout();
    $classes[] = 'sidebar-' . $sidebar_layout;
    
    // Header style
    $header_style = get_theme_mod('lumablog_header_style', 'default');
    $classes[] = 'header-style-' . $header_style;
    
    // Typography
    $body_font = get_theme_mod('lumablog_body_font', 'system');
    $classes[] = 'font-body-' . $body_font;
    
    return $classes;
}
add_filter('body_class', 'lumablog_body_classes');

/**
 * Performance optimizations
 */
function lumablog_performance_optimizations() {
    // Remove unnecessary WordPress features
    if (get_theme_mod('lumablog_remove_emoji', true)) {
        remove_action('wp_head', 'print_emoji_detection_script', 7);
        remove_action('wp_print_styles', 'print_emoji_styles');
        remove_action('admin_print_scripts', 'print_emoji_detection_script');
        remove_action('admin_print_styles', 'print_emoji_styles');
        remove_filter('the_content_feed', 'wp_staticize_emoji');
        remove_filter('comment_text_rss', 'wp_staticize_emoji');
        remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
    }
    
    if (get_theme_mod('lumablog_remove_version', true)) {
        remove_action('wp_head', 'wp_generator');
    }
    
    if (get_theme_mod('lumablog_remove_rsd', true)) {
        remove_action('wp_head', 'rsd_link');
        remove_action('wp_head', 'wlwmanifest_link');
    }
}
add_action('init', 'lumablog_performance_optimizations');

/**
 * Add lazy loading to images
 */
function lumablog_add_lazy_loading($attr, $attachment, $size) {
    if (!is_admin() && get_theme_mod('lumablog_lazy_loading', true)) {
        $attr['loading'] = 'lazy';
    }
    return $attr;
}
add_filter('wp_get_attachment_image_attributes', 'lumablog_add_lazy_loading', 10, 3);

/**
 * Custom meta boxes for posts
 */
function lumablog_add_meta_boxes() {
    add_meta_box(
        'lumablog-post-options',
        __('Post Options', 'lumablog'),
        'lumablog_post_options_callback',
        'post',
        'side',
        'default'
    );
    
    add_meta_box(
        'lumablog-page-options',
        __('Page Options', 'lumablog'),
        'lumablog_page_options_callback',
        'page',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'lumablog_add_meta_boxes');

/**
 * Post options meta box callback
 */
function lumablog_post_options_callback($post) {
    wp_nonce_field('lumablog_save_meta', 'lumablog_meta_nonce');
    
    $post_layout = get_post_meta($post->ID, '_lumablog_post_layout', true);
    $sidebar_layout = get_post_meta($post->ID, '_lumablog_sidebar_layout', true);
    $featured_post = get_post_meta($post->ID, '_lumablog_featured_post', true);
    ?>
    <p>
        <label for="lumablog_post_layout"><strong><?php _e('Post Layout', 'lumablog'); ?></strong></label><br>
        <select id="lumablog_post_layout" name="lumablog_post_layout" style="width: 100%;">
            <option value=""><?php _e('Default', 'lumablog'); ?></option>
            <option value="grid" <?php selected($post_layout, 'grid'); ?>><?php _e('Grid', 'lumablog'); ?></option>
            <option value="list" <?php selected($post_layout, 'list'); ?>><?php _e('List', 'lumablog'); ?></option>
            <option value="masonry" <?php selected($post_layout, 'masonry'); ?>><?php _e('Masonry', 'lumablog'); ?></option>
        </select>
    </p>
    
    <p>
        <label for="lumablog_sidebar_layout"><strong><?php _e('Sidebar Layout', 'lumablog'); ?></strong></label><br>
        <select id="lumablog_sidebar_layout" name="lumablog_sidebar_layout" style="width: 100%;">
            <option value=""><?php _e('Default', 'lumablog'); ?></option>
            <option value="none" <?php selected($sidebar_layout, 'none'); ?>><?php _e('No Sidebar', 'lumablog'); ?></option>
            <option value="left" <?php selected($sidebar_layout, 'left'); ?>><?php _e('Left Sidebar', 'lumablog'); ?></option>
            <option value="right" <?php selected($sidebar_layout, 'right'); ?>><?php _e('Right Sidebar', 'lumablog'); ?></option>
        </select>
    </p>
    
    <p>
        <label>
            <input type="checkbox" name="lumablog_featured_post" value="1" <?php checked($featured_post, '1'); ?>>
            <strong><?php _e('Featured Post', 'lumablog'); ?></strong>
        </label><br>
        <small><?php _e('Mark this post as featured to highlight it.', 'lumablog'); ?></small>
    </p>
    <?php
}

/**
 * Page options meta box callback
 */
function lumablog_page_options_callback($post) {
    wp_nonce_field('lumablog_save_meta', 'lumablog_meta_nonce');
    
    $sidebar_layout = get_post_meta($post->ID, '_lumablog_sidebar_layout', true);
    $full_width = get_post_meta($post->ID, '_lumablog_full_width', true);
    ?>
    <p>
        <label for="lumablog_sidebar_layout"><strong><?php _e('Sidebar Layout', 'lumablog'); ?></strong></label><br>
        <select id="lumablog_sidebar_layout" name="lumablog_sidebar_layout" style="width: 100%;">
            <option value=""><?php _e('Default', 'lumablog'); ?></option>
            <option value="none" <?php selected($sidebar_layout, 'none'); ?>><?php _e('No Sidebar', 'lumablog'); ?></option>
            <option value="left" <?php selected($sidebar_layout, 'left'); ?>><?php _e('Left Sidebar', 'lumablog'); ?></option>
            <option value="right" <?php selected($sidebar_layout, 'right'); ?>><?php _e('Right Sidebar', 'lumablog'); ?></option>
        </select>
    </p>
    
    <p>
        <label>
            <input type="checkbox" name="lumablog_full_width" value="1" <?php checked($full_width, '1'); ?>>
            <strong><?php _e('Full Width', 'lumablog'); ?></strong>
        </label><br>
        <small><?php _e('Remove container padding for full width layouts.', 'lumablog'); ?></small>
    </p>
    <?php
}
/**
 * Social links helper functions
 */
function lumablog_has_social_links() {
    $social_platforms = array('facebook', 'twitter', 'instagram', 'linkedin', 'youtube', 'tiktok', 'pinterest', 'github');
    
    foreach ($social_platforms as $platform) {
        if (get_theme_mod("lumablog_social_{$platform}")) {
            return true;
        }
    }
    
    return false;
}

function lumablog_social_links() {
    $social_platforms = array(
        'facebook'  => 'Facebook',
        'twitter'   => 'Twitter',
        'instagram' => 'Instagram',
        'linkedin'  => 'LinkedIn',
        'youtube'   => 'YouTube',
        'tiktok'    => 'TikTok',
        'pinterest' => 'Pinterest',
        'github'    => 'GitHub',
    );
    
    echo '<div class="social-links">';
    
    foreach ($social_platforms as $platform => $label) {
        $url = get_theme_mod("lumablog_social_{$platform}");
        if ($url) {
            echo '<a href="' . esc_url($url) . '" class="social-link social-' . esc_attr($platform) . '" target="_blank" rel="noopener" aria-label="' . esc_attr($label) . '">';
            echo '<span class="screen-reader-text">' . esc_html($label) . '</span>';
            echo '</a>';
        }
    }
    
    echo '</div>';
}

/**
 * Get related posts
 */
function lumablog_get_related_posts($post_id, $count = 3) {
    $categories = get_the_category($post_id);
    $category_ids = array();
    
    if ($categories) {
        foreach ($categories as $category) {
            $category_ids[] = $category->term_id;
        }
    }
    
    return new WP_Query(array(
        'post_type' => 'post',
        'posts_per_page' => $count,
        'post__not_in' => array($post_id),
        'category__in' => $category_ids,
        'orderby' => 'rand',
    ));
}

/**
 * Custom Walker for Navigation Menu
 */
class LumaBlog_Walker_Nav_Menu extends Walker_Nav_Menu {
    
    // Add classes to li elements
    function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $output .= "\n$indent<ul class=\"sub-menu\">\n";
    }

    function end_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $output .= "$indent</ul>\n";
    }

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $indent = ($depth) ? str_repeat("\t", $depth) : '';

        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $classes[] = 'menu-item-' . $item->ID;

        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';

        $id = apply_filters('nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args);
        $id = $id ? ' id="' . esc_attr($id) . '"' : '';

        $output .= $indent . '<li' . $id . $class_names .'>';

        $attributes = ! empty($item->attr_title) ? ' title="'  . esc_attr($item->attr_title) .'"' : '';
        $attributes .= ! empty($item->target)     ? ' target="' . esc_attr($item->target     ) .'"' : '';
        $attributes .= ! empty($item->xfn)        ? ' rel="'    . esc_attr($item->xfn        ) .'"' : '';
        $attributes .= ! empty($item->url)        ? ' href="'   . esc_attr($item->url        ) .'"' : '';

        $item_output = isset($args->before) ? $args->before : '';
        $item_output .= '<a' . $attributes .'>';
        $item_output .= (isset($args->link_before) ? $args->link_before : '') . apply_filters('the_title', $item->title, $item->ID) . (isset($args->link_after) ? $args->link_after : '');
        $item_output .= '</a>';
        $item_output .= isset($args->after) ? $args->after : '';

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }

    function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= "</li>\n";
    }
}
/**
 * Save meta box data
 */
function lumablog_save_meta($post_id) {
    if (!isset($_POST['lumablog_meta_nonce']) || 
        !wp_verify_nonce($_POST['lumablog_meta_nonce'], 'lumablog_save_meta')) {
        return;
    }
    
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    
    $fields = array(
        'lumablog_post_layout',
        'lumablog_sidebar_layout',
        'lumablog_featured_post',
        'lumablog_full_width'
    );
    
    foreach ($fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta($post_id, '_' . $field, sanitize_text_field($_POST[$field]));
        } else {
            delete_post_meta($post_id, '_' . $field);
        }
    }
}
add_action('save_post', 'lumablog_save_meta');

/**
 * Include theme files
 */
require LUMABLOG_THEME_DIR . '/inc/customizer/customizer.php';

// Include demo content if in admin
if (is_admin()) {
    require LUMABLOG_THEME_DIR . '/inc/demo-content.php';
}