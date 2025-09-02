<?php
/**
 * Template Name: Blog List Custom
 * Template Post Type: page
 */

global $wpdb;

$results = $wpdb->get_results(
    "SELECT ID, post_title, post_content, post_date, post_author 
        FROM {$wpdb->prefix}posts 
        WHERE post_type = 'post' AND post_status = 'publish' 
        ORDER BY post_date DESC"
);

get_header('blog');     
?>

<main class="blog-list-container">
    <h1>All Blog Posts</h1>

    <?php if ( !empty($results) ) : ?>
        <div class="blog-list">
            <?php foreach ( $results as $post ) : ?>
                <article class="blog-item">
                    <h2><?php echo esc_html($post->post_title); ?></h2>
                    <p class="blog-meta">
                        By <?php echo get_the_author_meta('display_name', $post->post_author); ?> 
                        on <?php echo date("F j, Y", strtotime($post->post_date)); ?>
                    </p>
                    <div class="blog-content">
                        <?php echo wp_trim_words($post->post_content, 40, '...'); ?>
                    </div>
                    <a href="<?php echo get_permalink($post->ID); ?>" class="read-more">Read More</a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <p>No blog posts found.</p>
    <?php endif; ?>
</main>

<?php get_footer('blog'); ?>

