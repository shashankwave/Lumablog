<?php
/**
 * The template for displaying 404 pages (not found)
 */

get_header(); ?>

<div class="container">
    <div class="content-area">
        <div class="primary-content">
            
            <div class="error-404-container">
                <header class="error-header">
                    <div class="error-number">404</div>
                    <h1 class="error-title"><?php esc_html_e('Oops! That page can\'t be found.', 'lumablog'); ?></h1>
                    <p class="error-message">
                        <?php esc_html_e('It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'lumablog'); ?>
                    </p>
                </header>
                
                <div class="error-content">
                    
                    <!-- Search -->
                    <div class="error-search">
                        <h2><?php esc_html_e('Search for something:', 'lumablog'); ?></h2>
                        <?php get_search_form(); ?>
                    </div>
                    
                    <!-- Navigation -->
                    <div class="error-navigation">
                        <h3><?php esc_html_e('Try these options:', 'lumablog'); ?></h3>
                        <ul class="error-links">
                            <li>
                                <a href="<?php echo esc_url(home_url('/')); ?>" class="button button-primary">
                                    <?php esc_html_e('← Back to Homepage', 'lumablog'); ?>
                                </a>
                            </li>
                            <li>
                                <button onclick="history.back()" class="button">
                                    <?php esc_html_e('← Go Back', 'lumablog'); ?>
                                </button>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Recent Posts -->
                    <?php
                    $recent_posts = wp_get_recent_posts(array(
                        'numberposts' => 5,
                        'post_status' => 'publish'
                    ));
                    
                    if ($recent_posts) :
                    ?>
                        <div class="error-recent-posts">
                            <h3><?php esc_html_e('Recent Posts:', 'lumablog'); ?></h3>
                            <ul class="recent-posts-list">
                                <?php foreach ($recent_posts as $post) : ?>
                                    <li>
                                        <a href="<?php echo esc_url(get_permalink($post['ID'])); ?>">
                                            <?php echo esc_html($post['post_title']); ?>
                                        </a>
                                        <span class="post-date">
                                            <?php echo get_the_date('', $post['ID']); ?>
                                        </span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php 
                    wp_reset_postdata();
                    endif; 
                    ?>
                    
                    <!-- Categories -->
                    <?php
                    $categories = get_categories(array(
                        'orderby' => 'count',
                        'order'   => 'DESC',
                        'number'  => 8,
                        'hide_empty' => true,
                    ));
                    
                    if ($categories) :
                    ?>
                        <div class="error-categories">
                            <h3><?php esc_html_e('Browse by Category:', 'lumablog'); ?></h3>
                            <div class="categories-list">
                                <?php foreach ($categories as $category) : ?>
                                    <a href="<?php echo esc_url(get_category_link($category->term_id)); ?>" class="category-link">
                                        <?php echo esc_html($category->name); ?>
                                        <span class="post-count">(<?php echo $category->count; ?>)</span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    
                </div>
            </div>
            
        </div> <!-- .primary-content -->
    </div> <!-- .content-area -->
</div> <!-- .container -->

<?php get_footer(); ?>