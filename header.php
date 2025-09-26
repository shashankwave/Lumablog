<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div class="site-wrapper">
    
    <?php
    // Skip link for accessibility
    ?>
    <a class="skip-link visually-hidden" href="#main"><?php esc_html_e('Skip to content', 'lumablog'); ?></a>
    
    <header class="site-header<?php echo get_theme_mod('lumablog_sticky_header', true) ? ' sticky-header' : ''; ?>" role="banner">
        
        <?php
        // Header widget area (for ads, announcements, etc.)
        if (is_active_sidebar('header-widget')) :
        ?>
            <div class="header-widget-area">
                <div class="container">
                    <?php dynamic_sidebar('header-widget'); ?>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="header-main">
            <div class="container">
                <div class="header-content header-style-<?php echo esc_attr(get_theme_mod('lumablog_header_style', 'default')); ?>">
                    
                    <!-- Site Branding -->
                    <div class="site-branding">
                        <?php if (has_custom_logo()) : ?>
                            <div class="site-logo">
                                <?php the_custom_logo(); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (display_header_text()) : ?>
                            <div class="site-title-area">
                                <?php if (is_front_page() && is_home()) : ?>
                                    <h1 class="site-title">
                                        <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                                            <?php bloginfo('name'); ?>
                                        </a>
                                    </h1>
                                <?php else : ?>
                                    <p class="site-title">
                                        <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                                            <?php bloginfo('name'); ?>
                                        </a>
                                    </p>
                                <?php endif; ?>
                                
                                <?php
                                $description = get_bloginfo('description', 'display');
                                if ($description || is_customize_preview()) :
                                ?>
                                    <p class="site-description"><?php echo $description; ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Primary Navigation -->
                    <nav class="main-navigation" role="navigation" aria-label="<?php esc_attr_e('Primary Menu', 'lumablog'); ?>">
                        
                        <!-- Mobile Menu Toggle -->
                        <button class="mobile-menu-toggle" aria-controls="primary-menu" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle navigation', 'lumablog'); ?>">
                            <span class="hamburger">
                                <span class="hamburger-line"></span>
                                <span class="hamburger-line"></span>
                                <span class="hamburger-line"></span>
                            </span>
                            <span class="menu-text"><?php esc_html_e('Menu', 'lumablog'); ?></span>
                        </button>
                        
                        <!-- Desktop Menu -->
                        <div class="primary-menu-container">
                            <?php
                            if (has_nav_menu('primary')) {
                                wp_nav_menu(array(
                                    'theme_location' => 'primary',
                                    'menu_id'        => 'primary-menu',
                                    'menu_class'     => 'primary-menu',
                                    'container'      => false,
                                    'depth'          => 3,
                                    'walker'         => new LumaBlog_Walker_Nav_Menu(),
                                ));
                            } else {
                                // Fallback menu
                                echo '<ul id="primary-menu" class="primary-menu fallback-menu">';
                                echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home', 'lumablog') . '</a></li>';
                                wp_list_pages(array(
                                    'title_li' => '',
                                    'depth'    => 1,
                                    'number'   => 5,
                                ));
                                echo '</ul>';
                            }
                            ?>
                        </div>
                        
                        <!-- Mobile Menu -->
                        <div class="mobile-menu-container">
                            <?php
                            if (has_nav_menu('mobile')) {
                                wp_nav_menu(array(
                                    'theme_location' => 'mobile',
                                    'menu_id'        => 'mobile-menu',
                                    'menu_class'     => 'mobile-menu',
                                    'container'      => false,
                                    'depth'          => 2,
                                ));
                            } elseif (has_nav_menu('primary')) {
                                wp_nav_menu(array(
                                    'theme_location' => 'primary',
                                    'menu_id'        => 'mobile-menu',
                                    'menu_class'     => 'mobile-menu',
                                    'container'      => false,
                                    'depth'          => 2,
                                ));
                            } else {
                                // Fallback mobile menu
                                echo '<ul id="mobile-menu" class="mobile-menu fallback-menu">';
                                echo '<li><a href="' . esc_url(home_url('/')) . '">' . esc_html__('Home', 'lumablog') . '</a></li>';
                                wp_list_pages(array(
                                    'title_li' => '',
                                    'depth'    => 1,
                                    'number'   => 5,
                                ));
                                echo '</ul>';
                            }
                            ?>
                            
                            <!-- Social Links in Mobile Menu -->
                            <?php if (lumablog_has_social_links()) : ?>
                                <div class="mobile-social-links">
                                    <?php lumablog_social_links(); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                    </nav>
                    
                    <!-- Header Actions (Search, Social, etc.) -->
                    <div class="header-actions">
                        
                        <!-- Search Toggle -->
                        <button class="search-toggle" aria-controls="header-search" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle search', 'lumablog'); ?>">
                            <svg class="search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M21 21L15 15M17 10C17 13.866 13.866 17 10 17C6.13401 17 3 13.866 3 10C3 6.13401 6.13401 3 10 3C13.866 3 17 6.13401 17 10Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        
                        <!-- Social Links -->
                        <?php if (lumablog_has_social_links()) : ?>
                            <div class="header-social-links desktop-only">
                                <?php lumablog_social_links(); ?>
                            </div>
                        <?php endif; ?>
                        
                    </div>
                    
                </div>
            </div>
        </div>
        
        <!-- Header Search -->
        <div class="header-search" id="header-search">
            <div class="container">
                <div class="search-form-container">
                    <?php get_search_form(); ?>
                    <button class="search-close" aria-label="<?php esc_attr_e('Close search', 'lumablog'); ?>">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18 6L6 18M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        
    </header>

    <main class="site-main" id="main" role="main">
        
        <?php
        // Breadcrumbs (if enabled)
        if (function_exists('lumablog_breadcrumbs') && !is_front_page()) {
            lumablog_breadcrumbs();
        }
        ?>