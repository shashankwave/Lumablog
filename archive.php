<?php
/**
 * The template for displaying archive pages
 */

get_header();

$sidebar_layout = lumablog_get_sidebar_layout();
$blog_layout = get_theme_mod('lumablog_blog_layout', 'grid');
$posts_per_row = get_theme_mod('lumablog_posts_per_row', 2);
?>

<div class="container">
    <div class="content-area layout-<?php echo esc_attr($sidebar_layout); ?>">
        <div class="primary-content">
            
            <!-- Archive Header -->
            <header class="archive-header">
                <?php the_archive_title('<h1 class="archive-title">', '</h1>'); ?>
                
                <?php 
                $archive_description = get_the_archive_description();
                if ($archive_description) :
                ?>
                    <div class="archive-description">
                        <?php echo wp_kses_post($archive_description); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Post Count -->
                <div class="archive-meta">
                    <?php
                    global $wp_query;
                    $total_posts = $wp_query->found_posts;
                    
                    if ($total_posts) :
                        printf(
                            _n(
                                '%s post found',
                                '%s posts found',
                                $total_posts,
                                'lumablog'
                            ),
                            '<span class="post-count">' . number_format_i18n($total_posts) . '</span>'
                        );
                    endif;
                    ?>
                </div>
            </header>
            
            <?php if (have_posts()) : ?>
                
                <div class="posts-container blog-layout-<?php echo esc_attr($blog_layout); ?>">
                    
                    <?php if ($blog_layout === 'grid') : ?>
                        <div class="posts-grid grid-<?php echo esc_attr($posts_per_row); ?>-columns">
                    <?php elseif ($blog_layout === 'masonry') : ?>
                        <div class="posts-masonry">
                    <?php else : ?>
                        <div class="posts-<?php echo esc_attr($blog_layout); ?>">
                    <?php endif; ?>
                    
                    <?php while (have_posts()) : the_post(); ?>
                        
                        <?php
                        // Get template part based on layout
                        if ($blog_layout === 'grid' || $blog_layout === 'masonry') {
                            get_template_part('template-parts/post/content', 'grid');
                        } elseif ($blog_layout === 'list') {
                            get_template_part('template-parts/post/content', 'list');
                        } else {
                            get_template_part('template-parts/post/content');
                        }
                        ?>
                        
                    <?php endwhile; ?>
                    
                    </div> <!-- .posts-grid / .posts-list / .posts-classic -->
                    
                </div> <!-- .posts-container -->
                
                <!-- Pagination -->
                <div class="pagination-container">
                    <?php
                    the_posts_pagination(array(
                        'mid_size'  => 2,
                        'prev_text' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg> ' . __('Previous', 'lumablog'),
                        'next_text' => __('Next', 'lumablog') . ' <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
                        'class'     => 'lumablog-pagination',
                    ));
                    ?>
                </div>
                
            <?php else : ?>
                
                <!-- No Posts Found -->
                <div class="no-posts-found">
                    <h2><?php esc_html_e('Nothing found', 'lumablog'); ?></h2>
                    <p><?php esc_html_e('It seems we can\'t find what you\'re looking for. Perhaps searching can help.', 'lumablog'); ?></p>
                    <?php get_search_form(); ?>
                </div>
                
            <?php endif; ?>
            
        </div> <!-- .primary-content -->
        
        <?php if ($sidebar_layout !== 'none') : ?>
            <aside class="secondary-content sidebar-<?php echo esc_attr($sidebar_layout); ?>" role="complementary">
                <?php get_sidebar(); ?>
            </aside>
        <?php endif; ?>
        
    </div> <!-- .content-area -->
</div> <!-- .container -->

<?php get_footer(); ?>