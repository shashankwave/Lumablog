</main> <!-- .site-main -->
    
    <footer class="site-footer" role="contentinfo">
        
        <?php if (is_active_sidebar('footer-1') || is_active_sidebar('footer-2') || is_active_sidebar('footer-3')) : ?>
            <div class="footer-widgets">
                <div class="container">
                    <div class="footer-widgets-grid">
                        
                        <?php if (is_active_sidebar('footer-1')) : ?>
                            <div class="footer-widget-area footer-widget-1">
                                <?php dynamic_sidebar('footer-1'); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (is_active_sidebar('footer-2')) : ?>
                            <div class="footer-widget-area footer-widget-2">
                                <?php dynamic_sidebar('footer-2'); ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (is_active_sidebar('footer-3')) : ?>
                            <div class="footer-widget-area footer-widget-3">
                                <?php dynamic_sidebar('footer-3'); ?>
                            </div>
                        <?php endif; ?>
                        
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="footer-bottom">
            <div class="container">
                <div class="footer-bottom-content">
                    
                    <div class="footer-info">
                        <p class="copyright">
                            &copy; <?php echo date('Y'); ?> 
                            <a href="<?php echo esc_url(home_url('/')); ?>">
                                <?php bloginfo('name'); ?>
                            </a>
                            <?php esc_html_e('All rights reserved.', 'lumablog'); ?>
                        </p>
                        
                        <?php if (get_theme_mod('lumablog_show_theme_credit', true)) : ?>
                            <p class="theme-credit">
                                <?php
                                printf(
                                    esc_html__('Powered by %1$s | Theme: %2$s', 'lumablog'),
                                    '<a href="https://wordpress.org/" target="_blank" rel="nofollow">WordPress</a>',
                                    '<strong>LumaBlog</strong>'
                                );
                                ?>
                            </p>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (has_nav_menu('footer')) : ?>
                        <nav class="footer-navigation" role="navigation" aria-label="<?php esc_attr_e('Footer Menu', 'lumablog'); ?>">
                            <?php
                            wp_nav_menu(array(
                                'theme_location' => 'footer',
                                'menu_id'        => 'footer-menu',
                                'menu_class'     => 'footer-menu',
                                'container'      => false,
                                'depth'          => 1,
                            ));
                            ?>
                        </nav>
                    <?php endif; ?>
                    
                    <?php if (lumablog_has_social_links()) : ?>
                        <div class="footer-social">
                            <?php lumablog_social_links(); ?>
                        </div>
                    <?php endif; ?>
                    
                </div>
            </div>
        </div>
        
        <!-- Back to Top Button -->
        <button class="back-to-top" aria-label="<?php esc_attr_e('Back to top', 'lumablog'); ?>" title="<?php esc_attr_e('Back to top', 'lumablog'); ?>">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M18 15L12 9L6 15" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
        
    </footer>
    
</div> <!-- .site-wrapper -->

<?php wp_footer(); ?>

</body>
</html>