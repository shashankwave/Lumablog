/**
 * LumaBlog Customizer Live Preview
 * Real-time preview of customizer changes
 */

(function($) {
    'use strict';
    
    // Primary Color
    wp.customize('lumablog_primary_color', function(value) {
        value.bind(function(newval) {
            $('head').find('#lumablog-primary-color').remove();
            $('head').append('<style id="lumablog-primary-color">:root { --color-primary: ' + newval + ' !important; }</style>');
        });
    });
    
    // Secondary Color
    wp.customize('lumablog_secondary_color', function(value) {
        value.bind(function(newval) {
            $('head').find('#lumablog-secondary-color').remove();
            $('head').append('<style id="lumablog-secondary-color">:root { --color-secondary: ' + newval + ' !important; }</style>');
        });
    });
    
    // Accent Color
    wp.customize('lumablog_accent_color', function(value) {
        value.bind(function(newval) {
            $('head').find('#lumablog-accent-color').remove();
            $('head').append('<style id="lumablog-accent-color">:root { --color-accent: ' + newval + ' !important; }</style>');
        });
    });
    
    // Header Background
    wp.customize('lumablog_header_background', function(value) {
        value.bind(function(newval) {
            $('.site-header').css('background-color', newval);
        });
    });
    
    // Body Font Size
    wp.customize('lumablog_body_font_size', function(value) {
        value.bind(function(newval) {
            $('head').find('#lumablog-body-font-size').remove();
            $('head').append('<style id="lumablog-body-font-size">:root { --font-size-md: ' + newval + 'px !important; }</style>');
        });
    });
    
    // Line Height
    wp.customize('lumablog_line_height', function(value) {
        value.bind(function(newval) {
            $('head').find('#lumablog-line-height').remove();
            $('head').append('<style id="lumablog-line-height">:root { --line-height-relaxed: ' + newval + ' !important; }</style>');
        });
    });
    
    // Container Width
    wp.customize('lumablog_container_width', function(value) {
        value.bind(function(newval) {
            $('head').find('#lumablog-container-width').remove();
            $('head').append('<style id="lumablog-container-width">:root { --container-max-width: ' + newval + 'px !important; }</style>');
        });
    });
    
    // Site Title
    wp.customize('blogname', function(value) {
        value.bind(function(newval) {
            $('.site-title a').text(newval);
        });
    });
    
    // Site Description
    wp.customize('blogdescription', function(value) {
        value.bind(function(newval) {
            $('.site-description').text(newval);
        });
    });
    
    // Header Display
    wp.customize('header_textcolor', function(value) {
        value.bind(function(newval) {
            if ('blank' === newval) {
                $('.site-title, .site-description').css({
                    'clip': 'rect(1px, 1px, 1px, 1px)',
                    'position': 'absolute'
                });
            } else {
                $('.site-title, .site-description').css({
                    'clip': 'auto',
                    'position': 'relative'
                });
                $('.site-title a, .site-description').css('color', newval);
            }
        });
    });
    
    // Read More Text
    wp.customize('lumablog_read_more_text', function(value) {
        value.bind(function(newval) {
            $('.read-more-link').each(function() {
                var $this = $(this);
                var currentText = $this.text();
                var arrow = currentText.includes('→') ? ' →' : '';
                $this.text(newval + arrow);
            });
        });
    });
    
    // Show/Hide Elements
    var toggleElements = {
        'lumablog_show_featured_images': '.post-thumbnail, .post-featured-image, .page-featured-image',
        'lumablog_show_post_meta': '.post-meta',
        'lumablog_show_categories': '.post-categories',
        'lumablog_show_reading_time': '.reading-time',
        'lumablog_show_author_bio': '.author-bio'
    };
    
    $.each(toggleElements, function(setting, selector) {
        wp.customize(setting, function(value) {
            value.bind(function(newval) {
                if (newval) {
                    $(selector).show();
                } else {
                    $(selector).hide();
                }
            });
        });
    });
    
    // Font Changes (requires page refresh for Google Fonts)
    var fontSettings = ['lumablog_body_font', 'lumablog_heading_font'];
    
    $.each(fontSettings, function(index, setting) {
        wp.customize(setting, function(value) {
            value.bind(function() {
                // Show a notice that refresh is needed
                if ($('#font-change-notice').length === 0) {
                    $('body').prepend('<div id="font-change-notice" style="position: fixed; top: 0; left: 0; right: 0; background: #0073aa; color: white; padding: 10px; text-align: center; z-index: 9999;">Font changes require a page refresh to take effect. <button onclick="location.reload()" style="background: white; color: #0073aa; border: none; padding: 5px 10px; margin-left: 10px; cursor: pointer;">Refresh Now</button></div>');
                    
                    // Auto-hide after 5 seconds
                    setTimeout(function() {
                        $('#font-change-notice').fadeOut();
                    }, 5000);
                }
            });
        });
    });
    
    // Layout Changes
    wp.customize('lumablog_blog_layout', function(value) {
        value.bind(function(newval) {
            $('body').removeClass('blog-layout-grid blog-layout-list blog-layout-masonry blog-layout-classic');
            $('body').addClass('blog-layout-' + newval);
            
            // Show notice for layout changes
            if ($('#layout-change-notice').length === 0) {
                $('body').prepend('<div id="layout-change-notice" style="position: fixed; top: 0; left: 0; right: 0; background: #0073aa; color: white; padding: 10px; text-align: center; z-index: 9999;">Layout changes are best viewed by refreshing the page. <button onclick="location.reload()" style="background: white; color: #0073aa; border: none; padding: 5px 10px; margin-left: 10px; cursor: pointer;">Refresh Now</button></div>');
                
                setTimeout(function() {
                    $('#layout-change-notice').fadeOut();
                }, 5000);
            }
        });
    });
    
})(jQuery);