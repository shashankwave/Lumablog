<?php
/**
 * The template for displaying search results pages
 */

get_header();

$sidebar_layout = lumablog_get_sidebar_layout();
?>

<div class="container">
    <div class="content-area layout-<?php echo esc_attr($sidebar_layout); ?>">
        <div class="primary-content">
            
            <header class="search-header">
                <h1 class="search-title">
                    <?php
                    printf(
                        esc_html__('Search Results for: %s', 'lumablog'),
                        '<span class="search-term">' . get_search_query() . '</span>'
                    );
                    ?>
                </h1>
                
                <?php if (have_posts()) : ?>
                    <div class="search-meta">
                        <?php
                        global $wp_query;
                        $total_results = $wp_query->found_posts;
                        
                        printf(
                            _n(
                                '%s result found',
                                '%s results found',
                                $total_results,
                                'lumablog'
                            ),
                            '<span class="result-count">' . number_format_i18n($total_results) . '</span>'
                        );
                        ?>
                    </div>
                <?php endif; ?>
            </header>
            
            <?php if (have_posts()) : ?>
                
                <div class="search-results">
                    
                    <?php while (have_posts()) : the_post(); ?>
                        
                        <article id="post-<?php the_ID(); ?>" <?php post_class('search-result'); ?>>
                            
                            <header class="result-header">
                                <h2 class="result-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h2>
                                
                                <div class="result-meta">
                                    <span class="result-type">
                                        <?php echo get_post_type_object(get_post_type())->labels->singular_name; ?>
                                    </span>
                                    <time class="result-date" datetime="<?php echo get_the_date('c'); ?>">
                                        <?php echo get_the_date(); ?>
                                    </time>
                                </div>
                            </header>
                            
                            <div class="result-excerpt">
                                <?php the_excerpt(); ?>
                            </div>
                            
                            <div class="result-footer">
                                <a href="<?php the_permalink(); ?>" class="result-link">
                                    <?php esc_html_e('Read More', 'lumablog'); ?> →
                                </a>
                            </div>
                            
                        </article>
                        
                    <?php endwhile; ?>
                    
                </div> <!-- .search-results -->
                
                <!-- Pagination -->
                <div class="pagination-container">
                    <?php
                    the_posts_pagination(array(
                        'mid_size'  => 2,
                        'prev_text' => '← ' . __('Previous', 'lumablog'),
                        'next_text' => __('Next', 'lumablog') . ' →',
                    ));
                    ?>
                </div>
                
            <?php else : ?>
                
                <!-- No Results -->
                <div class="no-results">
                    <h2><?php esc_html_e('Nothing found', 'lumablog'); ?></h2>
                    <p><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'lumablog'); ?></p>
                    
                    <div class="search-again">
                        <h3><?php esc_html_e('Try searching again:', 'lumablog'); ?></h3>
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