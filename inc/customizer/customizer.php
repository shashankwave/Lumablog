<?php
/**
 * LumaBlog Theme Customizer
 * Advanced customization options for complete control
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add customizer settings
 */
function lumablog_customize_register($wp_customize) {
    
    // ===== COLORS SECTION =====
    $wp_customize->add_section('lumablog_colors', array(
        'title'    => __('Colors', 'lumablog'),
        'priority' => 40,
    ));
    
    // Primary Color
    $wp_customize->add_setting('lumablog_primary_color', array(
        'default'           => '#2c3e50',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'lumablog_primary_color', array(
        'label'    => __('Primary Color', 'lumablog'),
        'section'  => 'lumablog_colors',
        'description' => __('Used for headings, links, and primary elements.', 'lumablog'),
    )));
    
    // Secondary Color
    $wp_customize->add_setting('lumablog_secondary_color', array(
        'default'           => '#3498db',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'lumablog_secondary_color', array(
        'label'    => __('Secondary Color', 'lumablog'),
        'section'  => 'lumablog_colors',
        'description' => __('Used for links and interactive elements.', 'lumablog'),
    )));
    
    // Accent Color
    $wp_customize->add_setting('lumablog_accent_color', array(
        'default'           => '#e67e22',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'lumablog_accent_color', array(
        'label'    => __('Accent Color', 'lumablog'),
        'section'  => 'lumablog_colors',
        'description' => __('Used for highlights and call-to-action elements.', 'lumablog'),
    )));
    
    // ===== TYPOGRAPHY SECTION =====
    $wp_customize->add_section('lumablog_typography', array(
        'title'    => __('Typography', 'lumablog'),
        'priority' => 50,
    ));
    
    // Google Fonts Toggle
    $wp_customize->add_setting('lumablog_google_fonts', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('lumablog_google_fonts', array(
        'label'   => __('Enable Google Fonts', 'lumablog'),
        'section' => 'lumablog_typography',
        'type'    => 'checkbox',
        'description' => __('Load Google Fonts for better typography options.', 'lumablog'),
    ));
    
    // Body Font
    $wp_customize->add_setting('lumablog_body_font', array(
        'default'           => 'system',
        'sanitize_callback' => 'lumablog_sanitize_select',
    ));
    
    $wp_customize->add_control('lumablog_body_font', array(
        'label'   => __('Body Font', 'lumablog'),
        'section' => 'lumablog_typography',
        'type'    => 'select',
        'choices' => array(
            'system'     => __('System Font', 'lumablog'),
            'inter'      => __('Inter', 'lumablog'),
            'roboto'     => __('Roboto', 'lumablog'),
            'open-sans'  => __('Open Sans', 'lumablog'),
            'lato'       => __('Lato', 'lumablog'),
            'source-sans' => __('Source Sans Pro', 'lumablog'),
            'poppins'    => __('Poppins', 'lumablog'),
            'nunito'     => __('Nunito', 'lumablog'),
        ),
    ));
    
    // Heading Font
    $wp_customize->add_setting('lumablog_heading_font', array(
        'default'           => 'serif',
        'sanitize_callback' => 'lumablog_sanitize_select',
    ));
    
    $wp_customize->add_control('lumablog_heading_font', array(
        'label'   => __('Heading Font', 'lumablog'),
        'section' => 'lumablog_typography',
        'type'    => 'select',
        'choices' => array(
            'serif'         => __('System Serif', 'lumablog'),
            'playfair'      => __('Playfair Display', 'lumablog'),
            'merriweather'  => __('Merriweather', 'lumablog'),
            'lora'          => __('Lora', 'lumablog'),
            'crimson'       => __('Crimson Text', 'lumablog'),
            'inter'         => __('Inter', 'lumablog'),
            'roboto'        => __('Roboto', 'lumablog'),
            'poppins'       => __('Poppins', 'lumablog'),
        ),
    ));
    
    // Body Font Size
    $wp_customize->add_setting('lumablog_body_font_size', array(
        'default'           => 18,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ));
    
    $wp_customize->add_control('lumablog_body_font_size', array(
        'label'       => __('Body Font Size (px)', 'lumablog'),
        'section'     => 'lumablog_typography',
        'type'        => 'range',
        'input_attrs' => array(
            'min'  => 14,
            'max'  => 24,
            'step' => 1,
        ),
    ));
    
    // Line Height
    $wp_customize->add_setting('lumablog_line_height', array(
        'default'           => 1.75,
        'sanitize_callback' => 'lumablog_sanitize_float',
        'transport'         => 'postMessage',
    ));
    
    $wp_customize->add_control('lumablog_line_height', array(
        'label'       => __('Line Height', 'lumablog'),
        'section'     => 'lumablog_typography',
        'type'        => 'range',
        'input_attrs' => array(
            'min'  => 1.2,
            'max'  => 2.5,
            'step' => 0.05,
        ),
    ));
    
    // ===== LAYOUT SECTION =====
    $wp_customize->add_section('lumablog_layout', array(
        'title'    => __('Layout Options', 'lumablog'),
        'priority' => 60,
    ));
    
    // Container Width
    $wp_customize->add_setting('lumablog_container_width', array(
        'default'           => 1200,
        'sanitize_callback' => 'absint',
        'transport'         => 'postMessage',
    ));
    
    $wp_customize->add_control('lumablog_container_width', array(
        'label'       => __('Container Max Width (px)', 'lumablog'),
        'section'     => 'lumablog_layout',
        'type'        => 'range',
        'input_attrs' => array(
            'min'  => 960,
            'max'  => 1920,
            'step' => 60,
        ),
    ));
    
    // Blog Layout
    $wp_customize->add_setting('lumablog_blog_layout', array(
        'default'           => 'grid',
        'sanitize_callback' => 'lumablog_sanitize_select',
    ));
    
    $wp_customize->add_control('lumablog_blog_layout', array(
        'label'   => __('Blog Layout', 'lumablog'),
        'section' => 'lumablog_layout',
        'type'    => 'select',
        'choices' => array(
            'grid'    => __('Grid Layout', 'lumablog'),
            'list'    => __('List Layout', 'lumablog'),
            'masonry' => __('Masonry Layout', 'lumablog'),
            'classic' => __('Classic Layout', 'lumablog'),
        ),
    ));
    
    // Posts per Row (Grid Layout)
    $wp_customize->add_setting('lumablog_posts_per_row', array(
        'default'           => 2,
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('lumablog_posts_per_row', array(
        'label'       => __('Posts per Row (Grid)', 'lumablog'),
        'section'     => 'lumablog_layout',
        'type'        => 'select',
        'choices'     => array(
            1 => __('1 Column', 'lumablog'),
            2 => __('2 Columns', 'lumablog'),
            3 => __('3 Columns', 'lumablog'),
            4 => __('4 Columns', 'lumablog'),
        ),
        'active_callback' => 'lumablog_is_grid_layout',
    ));
    
    // Sidebar Layouts
    $wp_customize->add_setting('lumablog_archive_sidebar', array(
        'default'           => 'right',
        'sanitize_callback' => 'lumablog_sanitize_select',
    ));
    
    $wp_customize->add_control('lumablog_archive_sidebar', array(
        'label'   => __('Archive Sidebar', 'lumablog'),
        'section' => 'lumablog_layout',
        'type'    => 'select',
        'choices' => array(
            'none'  => __('No Sidebar', 'lumablog'),
            'left'  => __('Left Sidebar', 'lumablog'),
            'right' => __('Right Sidebar', 'lumablog'),
        ),
    ));
    
    $wp_customize->add_setting('lumablog_single_sidebar', array(
        'default'           => 'right',
        'sanitize_callback' => 'lumablog_sanitize_select',
    ));
    
    $wp_customize->add_control('lumablog_single_sidebar', array(
        'label'   => __('Single Post Sidebar', 'lumablog'),
        'section' => 'lumablog_layout',
        'type'    => 'select',
        'choices' => array(
            'none'  => __('No Sidebar', 'lumablog'),
            'left'  => __('Left Sidebar', 'lumablog'),
            'right' => __('Right Sidebar', 'lumablog'),
        ),
    ));
    
    $wp_customize->add_setting('lumablog_page_sidebar', array(
        'default'           => 'none',
        'sanitize_callback' => 'lumablog_sanitize_select',
    ));
    
    $wp_customize->add_control('lumablog_page_sidebar', array(
        'label'   => __('Page Sidebar', 'lumablog'),
        'section' => 'lumablog_layout',
        'type'    => 'select',
        'choices' => array(
            'none'  => __('No Sidebar', 'lumablog'),
            'left'  => __('Left Sidebar', 'lumablog'),
            'right' => __('Right Sidebar', 'lumablog'),
        ),
    ));
    
    // ===== HEADER SECTION =====
    $wp_customize->add_section('lumablog_header', array(
        'title'    => __('Header Options', 'lumablog'),
        'priority' => 70,
    ));
    
    // Header Style
    $wp_customize->add_setting('lumablog_header_style', array(
        'default'           => 'default',
        'sanitize_callback' => 'lumablog_sanitize_select',
    ));
    
    $wp_customize->add_control('lumablog_header_style', array(
        'label'   => __('Header Style', 'lumablog'),
        'section' => 'lumablog_header',
        'type'    => 'select',
        'choices' => array(
            'default'  => __('Default', 'lumablog'),
            'centered' => __('Centered', 'lumablog'),
            'minimal'  => __('Minimal', 'lumablog'),
            'split'    => __('Split Layout', 'lumablog'),
        ),
    ));
    
    // Sticky Header
    $wp_customize->add_setting('lumablog_sticky_header', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('lumablog_sticky_header', array(
        'label'   => __('Sticky Header', 'lumablog'),
        'section' => 'lumablog_header',
        'type'    => 'checkbox',
    ));
    
    // Header Background
    $wp_customize->add_setting('lumablog_header_background', array(
        'default'           => '#ffffff',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));
    
    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'lumablog_header_background', array(
        'label'    => __('Header Background', 'lumablog'),
        'section'  => 'lumablog_header',
    )));
    
    // ===== BLOG OPTIONS SECTION =====
    $wp_customize->add_section('lumablog_blog', array(
        'title'    => __('Blog Options', 'lumablog'),
        'priority' => 80,
    ));
    
    // Show Featured Images
    $wp_customize->add_setting('lumablog_show_featured_images', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('lumablog_show_featured_images', array(
        'label'   => __('Show Featured Images', 'lumablog'),
        'section' => 'lumablog_blog',
        'type'    => 'checkbox',
    ));
    
    // Show Post Meta
    $wp_customize->add_setting('lumablog_show_post_meta', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('lumablog_show_post_meta', array(
        'label'   => __('Show Post Meta (Date, Author, etc.)', 'lumablog'),
        'section' => 'lumablog_blog',
        'type'    => 'checkbox',
    ));
    
    // Show Reading Time
    $wp_customize->add_setting('lumablog_show_reading_time', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('lumablog_show_reading_time', array(
        'label'   => __('Show Reading Time', 'lumablog'),
        'section' => 'lumablog_blog',
        'type'    => 'checkbox',
    ));
    
    // Show Categories
    $wp_customize->add_setting('lumablog_show_categories', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('lumablog_show_categories', array(
        'label'   => __('Show Categories', 'lumablog'),
        'section' => 'lumablog_blog',
        'type'    => 'checkbox',
    ));
    
    // Excerpt Length
    $wp_customize->add_setting('lumablog_excerpt_length', array(
        'default'           => 25,
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('lumablog_excerpt_length', array(
        'label'       => __('Excerpt Length (words)', 'lumablog'),
        'section'     => 'lumablog_blog',
        'type'        => 'range',
        'input_attrs' => array(
            'min'  => 10,
            'max'  => 100,
            'step' => 5,
        ),
    ));
    
    // Read More Text
    $wp_customize->add_setting('lumablog_read_more_text', array(
        'default'           => __('Continue Reading', 'lumablog'),
        'sanitize_callback' => 'sanitize_text_field',
    ));
    
    $wp_customize->add_control('lumablog_read_more_text', array(
        'label'   => __('Read More Text', 'lumablog'),
        'section' => 'lumablog_blog',
        'type'    => 'text',
    ));
    
    // ===== SINGLE POST SECTION =====
    $wp_customize->add_section('lumablog_single_post', array(
        'title'    => __('Single Post', 'lumablog'),
        'priority' => 90,
    ));
    
    // Show Author Bio
    $wp_customize->add_setting('lumablog_show_author_bio', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('lumablog_show_author_bio', array(
        'label'   => __('Show Author Bio', 'lumablog'),
        'section' => 'lumablog_single_post',
        'type'    => 'checkbox',
    ));
    
    // Show Post Navigation
    $wp_customize->add_setting('lumablog_show_post_navigation', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('lumablog_show_post_navigation', array(
        'label'   => __('Show Post Navigation', 'lumablog'),
        'section' => 'lumablog_single_post',
        'type'    => 'checkbox',
    ));
    
    // Show Related Posts
    $wp_customize->add_setting('lumablog_show_related_posts', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('lumablog_show_related_posts', array(
        'label'   => __('Show Related Posts', 'lumablog'),
        'section' => 'lumablog_single_post',
        'type'    => 'checkbox',
    ));
    
    // Related Posts Count
    $wp_customize->add_setting('lumablog_related_posts_count', array(
        'default'           => 3,
        'sanitize_callback' => 'absint',
    ));
    
    $wp_customize->add_control('lumablog_related_posts_count', array(
        'label'       => __('Related Posts Count', 'lumablog'),
        'section'     => 'lumablog_single_post',
        'type'        => 'number',
        'input_attrs' => array(
            'min' => 2,
            'max' => 6,
        ),
        'active_callback' => 'lumablog_show_related_posts_callback',
    ));
    
    // ===== PERFORMANCE SECTION =====
    $wp_customize->add_section('lumablog_performance', array(
        'title'    => __('Performance', 'lumablog'),
        'priority' => 100,
    ));
    
    // Lazy Loading
    $wp_customize->add_setting('lumablog_lazy_loading', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('lumablog_lazy_loading', array(
        'label'       => __('Enable Lazy Loading', 'lumablog'),
        'section'     => 'lumablog_performance',
        'type'        => 'checkbox',
        'description' => __('Load images only when they become visible.', 'lumablog'),
    ));
    
    // Remove Emoji
    $wp_customize->add_setting('lumablog_remove_emoji', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('lumablog_remove_emoji', array(
        'label'       => __('Remove Emoji Scripts', 'lumablog'),
        'section'     => 'lumablog_performance',
        'type'        => 'checkbox',
        'description' => __('Remove unnecessary emoji detection scripts.', 'lumablog'),
    ));
    
    // Remove Version
    $wp_customize->add_setting('lumablog_remove_version', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('lumablog_remove_version', array(
        'label'       => __('Remove Version Numbers', 'lumablog'),
        'section'     => 'lumablog_performance',
        'type'        => 'checkbox',
        'description' => __('Remove WordPress version from head for security.', 'lumablog'),
    ));
    
    // Remove RSD
    $wp_customize->add_setting('lumablog_remove_rsd', array(
        'default'           => true,
        'sanitize_callback' => 'wp_validate_boolean',
    ));
    
    $wp_customize->add_control('lumablog_remove_rsd', array(
        'label'       => __('Remove RSD Links', 'lumablog'),
        'section'     => 'lumablog_performance',
        'type'        => 'checkbox',
        'description' => __('Remove Really Simple Discovery and Windows Live Writer links.', 'lumablog'),
    ));
    
    // ===== SOCIAL MEDIA SECTION =====
    $wp_customize->add_section('lumablog_social', array(
        'title'    => __('Social Media', 'lumablog'),
        'priority' => 110,
    ));
    
    // Social media platforms
    $social_platforms = array(
        'facebook'  => __('Facebook URL', 'lumablog'),
        'twitter'   => __('Twitter/X URL', 'lumablog'),
        'instagram' => __('Instagram URL', 'lumablog'),
        'linkedin'  => __('LinkedIn URL', 'lumablog'),
        'youtube'   => __('YouTube URL', 'lumablog'),
        'tiktok'    => __('TikTok URL', 'lumablog'),
        'pinterest' => __('Pinterest URL', 'lumablog'),
        'github'    => __('GitHub URL', 'lumablog'),
    );
    
    foreach ($social_platforms as $platform => $label) {
        $wp_customize->add_setting("lumablog_social_{$platform}", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ));
        
        $wp_customize->add_control("lumablog_social_{$platform}", array(
            'label'   => $label,
            'section' => 'lumablog_social',
            'type'    => 'url',
        ));
    }
}
add_action('customize_register', 'lumablog_customize_register');

/**
 * Sanitize select fields
 */
function lumablog_sanitize_select($input, $setting) {
    $input = sanitize_key($input);
    $choices = $setting->manager->get_control($setting->id)->choices;
    return array_key_exists($input, $choices) ? $input : $setting->default;
}

/**
 * Sanitize float values
 */
function lumablog_sanitize_float($value) {
    return floatval($value);
}

/**
 * Active callback for grid layout options
 */
function lumablog_is_grid_layout() {
    return get_theme_mod('lumablog_blog_layout', 'grid') === 'grid';
}

/**
 * Active callback for related posts options
 */
function lumablog_show_related_posts_callback() {
    return get_theme_mod('lumablog_show_related_posts', true);
}

/**
 * Enqueue customizer preview script
 */
function lumablog_customize_preview_js() {
    wp_enqueue_script(
        'lumablog-customizer',
        LUMABLOG_THEME_URI . '/assets/js/customizer.js',
        array('customize-preview'),
        LUMABLOG_VERSION,
        true
    );
}
add_action('customize_preview_init', 'lumablog_customize_preview_js');

/**
 * Customizer control scripts
 */
function lumablog_customize_controls_js() {
    wp_enqueue_script(
        'lumablog-customize-controls',
        LUMABLOG_THEME_URI . '/assets/js/customize-controls.js',
        array('customize-controls'),
        LUMABLOG_VERSION,
        true
    );
}
add_action('customize_controls_enqueue_scripts', 'lumablog_customize_controls_js');