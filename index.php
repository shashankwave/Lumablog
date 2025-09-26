<?php
/**
 * The main template file
 * Displays the blog posts with flexible layout options
 */

get_header();

$blog_layout = get_theme_mod('lumablog_blog_layout', 'grid');
$sidebar_layout = lumablog_get_sidebar_layout();
$posts_per_row = get_theme_mod('lumablog_posts_per_row', 2);
?>

<div class="<?php echo $sidebar_layout !== 'none' ? 'container' : 'container-fluid'; ?>">
    
    <?php if (is_home() && !is_paged() && is_front_page()) : ?>
        <!-- Hero Section for Homepage -->
        <section class="blog-hero">
            <div class="hero-content">
                <h1 class="hero-title">
                    <?php
                    $hero_title = get_theme_mod('lumablog_hero_title', get_bloginfo('name'));
                    echo esc_html($hero_title);
                    ?>
                </h1>
                <p class="hero-description">
                    <?php
                    $hero_description = get_theme_mod('lumablog_hero_description', get_bloginfo('description'));
                    echo esc_html($hero_description);
                    ?>
                </p>
            </div>
        </section>
    <?php endif; ?>
    
    <div class="content-area layout-<?php echo esc_attr($sidebar_layout); ?>">
        <div class="primary-content">
            
            <?php if (have_posts()) : ?>
                
                <!-- Featured Posts Section (if enabled) -->
                <?php if (is_home() && !is_paged() && get_theme_mod('lumablog_show_featured_posts', false)) : ?>
                    <?php
                    $featured_posts = new WP_Query(array(
                        'post_type' => 'post',
                        'posts_per_page' => get_theme_mod('lumablog_featured_posts_count', 3),
                        'meta_query' => array(
                            array(
                                'key' => '_lumablog_featured_post',
                                'value' => '1',
                                'compare' => '='
                            )
                        )
                    ));
                    ?>
                    
                    <?php if ($featured_posts->have_posts()) : ?>
                        <section class="featured-posts">
                            <h2 class="section-title"><?php esc_html_e('Featured Posts', 'lumablog'); ?></h2>
                            <div class="featured-posts-grid">
                                <?php while ($featured_posts->have_posts()) : $featured_posts->the_post(); ?>
                                    <?php get_template_part('template-parts/post/content', 'featured'); ?>
                                <?php endwhile; ?>
                            </div>
                        </section>
                        <?php wp_reset_postdata(); ?>
                    <?php endif; ?>
                <?php endif; ?>
                
                <!-- Main Posts Section -->
                <div class="posts-container blog-layout-<?php echo esc_attr($blog_layout); ?>">
                    
                    <?php if ($blog_layout === 'grid') : ?>
                        <div class="posts-grid grid-<?php echo esc_attr($posts_per_row); ?>-columns">
                    <?php elseif ($blog_layout === 'masonry') : ?>
                        <div class="posts-masonry" data-masonry='{"itemSelector": ".post-item", "columnWidth": ".post-item", "gutter": 30}'>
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
                            get_template_part('template-parts/post/content', 'classic');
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
                    <div class="no-posts-content">
                        <h2 class="no-posts-title"><?php esc_html_e('Nothing here yet!', 'lumablog'); ?></h2>
                        <p class="no-posts-description">
                            <?php if (is_home() && current_user_can('publish_posts')) : ?>
                                <?php esc_html_e('Ready to publish your first post?', 'lumablog'); ?>
                                <a href="<?php echo esc_url(admin_url('post-new.php')); ?>" class="button button-primary">
                                    <?php esc_html_e('Get started here', 'lumablog'); ?>
                                </a>
                            <?php else : ?>
                                <?php esc_html_e('It seems we can\'t find what you\'re looking for. Perhaps searching can help.', 'lumablog'); ?>
                            <?php endif; ?>
                        </p>
                        <?php get_search_form(); ?>
                    </div>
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