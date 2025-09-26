<article id="post-<?php the_ID(); ?>" <?php post_class('post-item post-grid-item'); ?>>
    
    <?php if (has_post_thumbnail() && get_theme_mod('lumablog_show_featured_images', true)) : ?>
        <div class="post-thumbnail">
            <a href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
                <?php the_post_thumbnail('lumablog-grid'); ?>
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
    
</article>