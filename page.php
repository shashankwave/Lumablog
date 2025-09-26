<?php
/**
 * The template for displaying all pages
 */

get_header();

$sidebar_layout = lumablog_get_sidebar_layout();
$full_width = get_post_meta(get_the_ID(), '_lumablog_full_width', true);
?>

<div class="<?php echo $full_width ? 'container-fluid' : 'container'; ?>">
    <div class="content-area layout-<?php echo esc_attr($sidebar_layout); ?>">
        <div class="primary-content">
            
            <?php while (have_posts()) : the_post(); ?>
                
                <article id="page-<?php the_ID(); ?>" <?php post_class('single-page'); ?>>
                    
                    <header class="page-header">
                        <h1 class="page-title"><?php the_title(); ?></h1>
                        
                        <?php if (get_the_excerpt()) : ?>
                            <div class="page-excerpt">
                                <?php the_excerpt(); ?>
                            </div>
                        <?php endif; ?>
                    </header>
                    
                    <?php if (has_post_thumbnail() && get_theme_mod('lumablog_show_featured_images', true)) : ?>
                        <div class="page-featured-image">
                            <?php 
                            the_post_thumbnail('lumablog-featured', array(
                                'alt' => get_the_title()
                            )); 
                            ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="page-content entry-content">
                        <?php
                        the_content();
                        
                        wp_link_pages(array(
                            'before' => '<div class="page-links">' . esc_html__('Pages:', 'lumablog'),
                            'after'  => '</div>',
                        ));
                        ?>
                    </div>
                    
                </article>
                
                <?php
                // Comments (if enabled for pages)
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