/**
 * LumaBlog Theme JavaScript
 * Main functionality for the theme
 */

(function($) {
    'use strict';
    
    // Wait for DOM to be ready
    $(document).ready(function() {
        initMobileMenu();
        initHeaderSearch();
        initBackToTop();
        initSmoothScrolling();
        initMasonry();
        initLazyLoading();
    });
    
    /**
     * Mobile Menu Toggle
     */
    function initMobileMenu() {
        const $menuToggle = $('.mobile-menu-toggle');
        const $mobileMenu = $('.mobile-menu-container');
        const $body = $('body');
        
        $menuToggle.on('click', function(e) {
            e.preventDefault();
            
            const isExpanded = $(this).attr('aria-expanded') === 'true';
            
            // Toggle aria-expanded
            $(this).attr('aria-expanded', !isExpanded);
            
            // Toggle menu visibility
            $mobileMenu.toggleClass('active');
            
            // Toggle body class for overlay
            $body.toggleClass('mobile-menu-open');
            
            // Focus management
            if (!isExpanded) {
                $mobileMenu.find('a').first().focus();
            }
        });
        
        // Close menu when clicking outside
        $(document).on('click', function(e) {
            if (!$menuToggle.is(e.target) && !$mobileMenu.is(e.target) && $mobileMenu.has(e.target).length === 0) {
                $menuToggle.attr('aria-expanded', 'false');
                $mobileMenu.removeClass('active');
                $body.removeClass('mobile-menu-open');
            }
        });
        
        // Close menu on escape key
        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && $mobileMenu.hasClass('active')) {
                $menuToggle.attr('aria-expanded', 'false');
                $mobileMenu.removeClass('active');
                $body.removeClass('mobile-menu-open');
                $menuToggle.focus();
            }
        });
        
        // Handle submenu toggles
        $('.menu-item-has-children > a').after('<button class="submenu-toggle" aria-expanded="false"><span class="screen-reader-text">Toggle submenu</span></button>');
        
        $('.submenu-toggle').on('click', function(e) {
            e.preventDefault();
            
            const $this = $(this);
            const $submenu = $this.next('.sub-menu');
            const isExpanded = $this.attr('aria-expanded') === 'true';
            
            $this.attr('aria-expanded', !isExpanded);
            $submenu.slideToggle(300);
        });
    }
    
    /**
     * Header Search Toggle
     */
    function initHeaderSearch() {
        const $searchToggle = $('.search-toggle');
        const $headerSearch = $('.header-search');
        const $searchClose = $('.search-close');
        const $searchInput = $('.header-search input[type="search"]');
        
        // Open search
        $searchToggle.on('click', function(e) {
            e.preventDefault();
            
            const isExpanded = $(this).attr('aria-expanded') === 'true';
            
            $(this).attr('aria-expanded', !isExpanded);
            $headerSearch.toggleClass('active');
            
            if (!isExpanded) {
                $searchInput.focus();
            }
        });
        
        // Close search
        $searchClose.on('click', function(e) {
            e.preventDefault();
            
            $searchToggle.attr('aria-expanded', 'false');
            $headerSearch.removeClass('active');
            $searchToggle.focus();
        });
        
        // Close search on escape
        $headerSearch.on('keydown', function(e) {
            if (e.key === 'Escape') {
                $searchToggle.attr('aria-expanded', 'false');
                $headerSearch.removeClass('active');
                $searchToggle.focus();
            }
        });
    }
    
    /**
     * Back to Top Button
     */
    function initBackToTop() {
        const $backToTop = $('.back-to-top');
        
        if ($backToTop.length) {
            // Show/hide button based on scroll position
            $(window).on('scroll', throttle(function() {
                if ($(window).scrollTop() > 300) {
                    $backToTop.addClass('visible');
                } else {
                    $backToTop.removeClass('visible');
                }
            }, 100));
            
            // Smooth scroll to top
            $backToTop.on('click', function(e) {
                e.preventDefault();
                
                $('html, body').animate({
                    scrollTop: 0
                }, 600, 'swing');
            });
        }
    }
    
    /**
     * Smooth Scrolling for Anchor Links
     */
    function initSmoothScrolling() {
        $('a[href^="#"]').on('click', function(e) {
            const href = $(this).attr('href');
            
            if (href === '#') return;
            
            const $target = $(href);
            
            if ($target.length) {
                e.preventDefault();
                
                const offsetTop = $target.offset().top - 100; // Account for sticky header
                
                $('html, body').animate({
                    scrollTop: offsetTop
                }, 600, 'swing');
                
                // Update URL
                if (history.pushState) {
                    history.pushState(null, null, href);
                }
            }
        });
    }
    
    /**
     * Initialize Masonry Layout
     */
    function initMasonry() {
        const $masonryContainer = $('.posts-masonry');
        
        if ($masonryContainer.length && typeof Masonry !== 'undefined') {
            $masonryContainer.imagesLoaded(function() {
                $masonryContainer.masonry({
                    itemSelector: '.post-item',
                    columnWidth: '.post-item',
                    gutter: 30,
                    percentPosition: true
                });
            });
        }
    }
    
    /**
     * Enhanced Lazy Loading (fallback for older browsers)
     */
    function initLazyLoading() {
        // Check if browser supports native lazy loading
        if ('loading' in HTMLImageElement.prototype) {
            return; // Browser supports native lazy loading
        }
        
        // Fallback for older browsers
        const $lazyImages = $('img[loading="lazy"]');
        
        if ($lazyImages.length && 'IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver(function(entries, observer) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src || img.src;
                        img.classList.add('loaded');
                        observer.unobserve(img);
                    }
                });
            }, {
                rootMargin: '50px 0px'
            });
            
            $lazyImages.each(function() {
                imageObserver.observe(this);
            });
        }
    }
    
    /**
     * Throttle function for performance
     */
    function throttle(func, wait, options) {
        var context, args, result;
        var timeout = null;
        var previous = 0;
        if (!options) options = {};
        
        var later = function() {
            previous = options.leading === false ? 0 : Date.now();
            timeout = null;
            result = func.apply(context, args);
            if (!timeout) context = args = null;
        };
        
        return function() {
            var now = Date.now();
            if (!previous && options.leading === false) previous = now;
            var remaining = wait - (now - previous);
            context = this;
            args = arguments;
            
            if (remaining <= 0 || remaining > wait) {
                if (timeout) {
                    clearTimeout(timeout);
                    timeout = null;
                }
                previous = now;
                result = func.apply(context, args);
                if (!timeout) context = args = null;
            } else if (!timeout && options.trailing !== false) {
                timeout = setTimeout(later, remaining);
            }
            
            return result;
        };
    }
    
    /**
     * Reading Progress Bar (for single posts)
     */
    function initReadingProgress() {
        if (!$('body').hasClass('single-post')) return;
        
        const $progressBar = $('.reading-progress-bar');
        const $article = $('article.single-post');
        
        if ($progressBar.length && $article.length) {
            $(window).on('scroll', throttle(function() {
                const scrollTop = $(window).scrollTop();
                const docHeight = $(document).height() - $(window).height();
                const scrollPercent = (scrollTop / docHeight) * 100;
                
                $progressBar.css('width', Math.min(scrollPercent, 100) + '%');
            }, 10));
        }
    }
    
    // Initialize reading progress
    initReadingProgress();
    
    /**
     * Infinite Scroll (optional feature)
     */
    function initInfiniteScroll() {
        const $loadMoreBtn = $('.load-more-posts');
        
        if ($loadMoreBtn.length) {
            $loadMoreBtn.on('click', function(e) {
                e.preventDefault();
                
                const $btn = $(this);
                const nextPage = $btn.data('page') || 2;
                const maxPages = $btn.data('max-pages') || 1;
                
                if (nextPage > maxPages) {
                    $btn.text('No more posts').prop('disabled', true);
                    return;
                }
                
                $btn.text('Loading...').prop('disabled', true);
                
                $.ajax({
                    url: lumablogAjax.ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'lumablog_load_more_posts',
                        page: nextPage,
                        nonce: lumablogAjax.nonce
                    },
                    success: function(response) {
                        if (response.success && response.data.posts) {
                            $('.posts-container > div').append(response.data.posts);
                            $btn.data('page', nextPage + 1);
                            
                            if (nextPage + 1 > maxPages) {
                                $btn.text('No more posts').prop('disabled', true);
                            } else {
                                $btn.text('Load More Posts').prop('disabled', false);
                            }
                            
                            // Re-initialize masonry if needed
                            if ($('.posts-masonry').length) {
                                $('.posts-masonry').masonry('reloadItems').masonry();
                            }
                        } else {
                            $btn.text('No more posts').prop('disabled', true);
                        }
                    },
                    error: function() {
                        $btn.text('Load More Posts').prop('disabled', false);
                    }
                });
            });
        }
    }
    
    // Initialize infinite scroll
    initInfiniteScroll();
    
})(jQuery);