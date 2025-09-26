<article id="post-<?php the_ID(); ?>" <?php post_class('post-item post-classic-item'); ?>>
    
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
        
        <h2 class="post-title">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h2>
        
        <?php if (get_theme_mod('lumablog_show_post_meta', true)) : ?>
            <div class="post-meta">
                <div class="post-author">
                    <?php echo get_avatar(get_the_author_meta('ID'), 32); ?>
                    <span class="author-info">
                        <span class="author-prefix"><?php esc_html_e('By', 'lumablog'); ?></span>
                        <a href="<?php echo esc_url(get_author_posts_url(get_the_author_meta('ID'))); ?>" class="author-link">
                            <?php the_author(); ?>
                        </a>
                    </span>
                </div>
                
                <time datetime="<?php echo get_the_date('c'); ?>"><?php echo get_the_date(); ?></time>
                
                <?php if (get_theme_mod('lumablog_show_reading_time', true)) : ?>
                    <span class="reading-time"><?php echo lumablog_reading_time(); ?> min read</span>
                <?php endif; ?>
                
                <div class="post-comments">
                    <a href="<?php the_permalink(); ?>#comments">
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
    
    <?php if (has_post_thumbnail() && get_theme_mod('lumablog_show_featured_images', true)) : ?>
        <div class="post-thumbnail">
            <a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                <?php the_post_thumbnail('lumablog-featured'); ?>
            </a>
        </div>
    <?php endif; ?>
    
    <div class="post-content">
        <div class="post-excerpt">
            <?php the_excerpt(); ?>
        </div>
        
        <div class="post-footer">
            <a href="<?php the_permalink(); ?>" class="read-more-link">
                <?php echo get_theme_mod('lumablog_read_more_text', __('Continue Reading', 'lumablog')); ?> →
            </a>
        </div>
    </div>
    
</article>