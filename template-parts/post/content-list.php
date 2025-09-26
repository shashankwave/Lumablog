<article id="post-<?php the_ID(); ?>" <?php post_class('post-item post-list-item'); ?>>
    
    <div class="post-content-wrapper">
        <?php if (has_post_thumbnail() && get_theme_mod('lumablog_show_featured_images', true)) : ?>
            <div class="post-thumbnail">
                <a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                    <?php the_post_thumbnail('lumablog-list'); ?>
                </a>
            </div>
        <?php endif; ?>
        
        <div class="post-content">
            <header class="post-header">
                <?php if (get_theme_mod('lumablog_show_categories', true)) : ?>
                    <div class="post-categories">
                        <?php
                        $categories = get_the_category();
                        if (!empty($categories)) {
                            echo '<a href="' . esc_url(get_category_link($categories[0]->term_id)) . '" class="post-category">' . esc_html($categories[0]->name) . '</a>';
                        }
                        ?>
                    </div>
                <?php endif; ?>
                
                <h2 class="post-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2>
                
                <?php if (get_theme_mod('lumablog_show_post_meta', true)) : ?>
                    <div class="post-meta">
                        <div class="post-author">
                            <?php echo get_avatar(get_the_author_meta('ID'), 24); ?>
                            <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>" class="author-link">
                                <?php the_author(); ?>
                            </a>
                        </div>
                        <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
                        <?php if (get_theme_mod('lumablog_show_reading_time', true)) : ?>
                            <span class="reading-time"><?php echo lumablog_reading_time(); ?> min read</span>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </header>
            
            <div class="post-excerpt">
                <?php the_excerpt(); ?>
            </div>
            
            <div class="post-footer">
                <a href="<?php the_permalink(); ?>" class="read-more-link">
                    <?php echo get_theme_mod('lumablog_read_more_text', __('Continue Reading', 'lumablog')); ?> →
                </a>
            </div>
        </div>
    </div>
    
</article>