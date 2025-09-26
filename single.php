<?php
/**
 * The template for displaying all single posts
 */

get_header();

$sidebar_layout = lumablog_get_sidebar_layout();
?>

<div class="container">
    <div class="content-area layout-<?php echo esc_attr($sidebar_layout); ?>">
        <div class="primary-content">
            
            <?php while (have_posts()) : the_post(); ?>
                
                <article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>
                    
                    <!-- Post Header -->
                    <header class="post-header">
                        
                        <?php if (get_theme_mod('lumablog_show_categories', true)) : ?>
                            <div class="post-categories">
                                <?php
                                $categories = get_the_category();
                                if (!empty($categories)) {
                                    foreach ($categories as $category) {
                                        echo '<a href="' . esc_url(get_category_link($category->term_id)) . '" class="post-category">' . esc_html($category->name) . '</a>';
                                    }
                                }
                                ?>
                            </div>
                        <?php endif; ?>
                        
                        <h1 class="post-title"><?php the_title(); ?></h1>
                        
                        <?php if (get_theme_mod('lumablog_show_post_meta', true)) : ?>
                            <div class="post-meta">
                                
                                <div class="post-author">
                                    <?php echo get_avatar(get_the_author_meta('ID'), 40); ?>
                                    <span class="author-info">
                                        <span class="author-prefix"><?php esc_html_e('By', 'lumablog'); ?></span>
                                        <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>" class="author-link">
                                            <?php the_author(); ?>
                                        </a>
                                    </span>
                                </div>
                                
                                <div class="post-date">
                                    <time class="published" datetime="<?php echo get_the_date('c'); ?>">
                                        <?php echo get_the_date(); ?>
                                    </time>
                                </div>
                                
                                <?php if (get_theme_mod('lumablog_show_reading_time', true)) : ?>
                                    <div class="reading-time">
                                        <?php
                                        printf(
                                            esc_html(_n('%s min read', '%s min read', lumablog_reading_time(), 'lumablog')),
                                            lumablog_reading_time()
                                        );
                                        ?>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="post-comments">
                                    <a href="#comments">
                                        <?php
                                        $comments_number = get_comments_number();
                                        if ($comments_number == 0) {
                                            esc_html_e('No Comments', 'lumablog');
                                        } else {
                                            printf(
                                                _n('%s Comment', '%s Comments', $comments_number, 'lumablog'),
                                                number_format_i18n($comments_number)
                                            );
                                        }
                                        ?>
                                    </a>
                                </div>
                                
                            </div>
                        <?php endif; ?>
                        
                    </header>
                    
                    <!-- Featured Image -->
                    <?php if (has_post_thumbnail() && get_theme_mod('lumablog_show_featured_images', true)) : ?>
                        <div class="post-featured-image">
                            <?php
                            the_post_thumbnail('lumablog-hero', array(
                                'alt' => get_the_title(),
                                'class' => 'featured-image'
                            ));
                            ?>
                            <?php if (get_post(get_post_thumbnail_id())->post_excerpt) : ?>
                                <figcaption class="featured-image-caption">
                                    <?php echo wp_kses_post(get_post(get_post_thumbnail_id())->post_excerpt); ?>
                                </figcaption>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Post Content -->
                    <div class="post-content entry-content">
                        <?php
                        the_content(sprintf(
                            wp_kses(
                                __('Continue reading<span class="screen-reader-text"> "%s"</span>', 'lumablog'),
                                array(
                                    'span' => array(
                                        'class' => array(),
                                    ),
                                )
                            ),
                            get_the_title()
                        ));
                        
                        wp_link_pages(array(
                            'before' => '<div class="page-links">' . esc_html__('Pages:', 'lumablog'),
                            'after'  => '</div>',
                        ));
                        ?>
                    </div>
                    
                    <!-- Post Footer -->
                    <footer class="post-footer">
                        
                        <?php
                        $tags = get_the_tags();
                        if ($tags && get_theme_mod('lumablog_show_tags', true)) :
                        ?>
                            <div class="post-tags">
                                <span class="tags-label">
                                    <?php esc_html_e('Tags:', 'lumablog'); ?>
                                </span>
                                <?php
                                foreach ($tags as $tag) {
                                    echo '<a href="' . esc_url(get_tag_link($tag->term_id)) . '" class="post-tag">' . esc_html($tag->name) . '</a>';
                                }
                                ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Social Share -->
                        <div class="post-share">
                            <span class="share-label"><?php esc_html_e('Share:', 'lumablog'); ?></span>
                            <div class="share-buttons">
                                <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" 
                                   class="share-button share-twitter" target="_blank" rel="noopener" aria-label="<?php esc_attr_e('Share on Twitter', 'lumablog'); ?>">
                                    Twitter
                                </a>
                                <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" 
                                   class="share-button share-facebook" target="_blank" rel="noopener" aria-label="<?php esc_attr_e('Share on Facebook', 'lumablog'); ?>">
                                    Facebook
                                </a>
                                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(get_permalink()); ?>" 
                                   class="share-button share-linkedin" target="_blank" rel="noopener" aria-label="<?php esc_attr_e('Share on LinkedIn', 'lumablog'); ?>">
                                    LinkedIn
                                </a>
                            </div>
                        </div>
                        
                    </footer>
                    
                </article>
                
                <?php
                // Author bio
                if (get_theme_mod('lumablog_show_author_bio', true) && get_the_author_meta('description')) :
                ?>
                    <div class="author-bio">
                        <div class="author-avatar">
                            <?php echo get_avatar(get_the_author_meta('ID'), 80); ?>
                        </div>
                        <div class="author-info">
                            <h3 class="author-name">
                                <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>">
                                    <?php the_author(); ?>
                                </a>
                            </h3>
                            <p class="author-description"><?php echo wp_kses_post(get_the_author_meta('description')); ?></p>
                            <div class="author-links">
                                <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>" class="author-posts-link">
                                    <?php esc_html_e('View all posts', 'lumablog'); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php
                // Post navigation
                if (get_theme_mod('lumablog_show_post_navigation', true)) :
                    $prev_post = get_previous_post();
                    $next_post = get_next_post();
                    
                    if ($prev_post || $next_post) :
                ?>
                    <nav class="post-navigation" aria-label="<?php esc_attr_e('Post Navigation', 'lumablog'); ?>">
                        <div class="nav-links">
                            <?php if ($prev_post) : ?>
                                <div class="nav-previous">
                                    <span class="nav-subtitle"><?php esc_html_e('Previous Post', 'lumablog'); ?></span>
                                    <a href="<?php echo esc_url(get_permalink($prev_post)); ?>" class="nav-title" rel="prev">
                                        <?php echo esc_html(get_the_title($prev_post)); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($next_post) : ?>
                                <div class="nav-next">
                                    <span class="nav-subtitle"><?php esc_html_e('Next Post', 'lumablog'); ?></span>
                                    <a href="<?php echo esc_url(get_permalink($next_post)); ?>" class="nav-title" rel="next">
                                        <?php echo esc_html(get_the_title($next_post)); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </nav>
                <?php 
                    endif;
                endif; 
                ?>
                
                <?php
                // Related posts
                if (get_theme_mod('lumablog_show_related_posts', true)) :
                    $related_posts_query = new WP_Query(array(
                        'post_type' => 'post',
                        'posts_per_page' => get_theme_mod('lumablog_related_posts_count', 3),
                        'post__not_in' => array(get_the_ID()),
                        'orderby' => 'rand'
                    ));
                    
                    if ($related_posts_query->have_posts()) :
                ?>
                    <section class="related-posts">
                        <h3 class="related-posts-title"><?php esc_html_e('Related Posts', 'lumablog'); ?></h3>
                        <div class="related-posts-grid">
                            <?php while ($related_posts_query->have_posts()) : $related_posts_query->the_post(); ?>
                                <article class="related-post">
                                    <?php if (has_post_thumbnail()) : ?>
                                        <div class="related-post-thumbnail">
                                            <a href="<?php the_permalink(); ?>">
                                                <?php the_post_thumbnail('lumablog-thumbnail'); ?>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                    <div class="related-post-content">
                                        <h4 class="related-post-title">
                                            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                        </h4>
                                        <time class="related-post-date"><?php echo get_the_date(); ?></time>
                                    </div>
                                </article>
                            <?php endwhile; ?>
                        </div>
                    </section>
                    <?php wp_reset_postdata(); ?>
                <?php endif; ?>
                <?php endif; ?>
                
                <?php
                // Comments
                if (comments_open() || get_comments_number()) :
                    comments_template();
                endif;
                ?>
                
            <?php endwhile; ?>
            
        </div> <!-- .primary-content -->
        
        <?php if ($sidebar_layout !== 'none') : ?>
            <aside class="secondary-content sidebar-<?php echo esc_attr($sidebar_layout); ?>" role="complementary">
                <?php get_sidebar(); ?>
            </aside>
        <?php endif; ?>
        
    </div> <!-- .content-area -->
</div> <!-- .container -->

<?php get_footer(); ?>