<?php
/**
 * Template Name: Create Blog Custom
 * Template Post Type: page
 */

global $wpdb;

if ( isset($_POST['submit_blog']) ) {

    // Nonce check
    if ( !isset($_POST['blog_create_nonce']) || !wp_verify_nonce($_POST['blog_create_nonce'], 'create_blog_action') ) {
        die("Security check failed.");
    }

    $title   = sanitize_text_field($_POST['blog_title']);
    $content = wp_kses_post($_POST['blog_content']);
    $author  = get_current_user_id(); 

    $result = $wpdb->insert(
        $wpdb->prefix . 'posts',
        array(
            'post_title'   => $title,
            'post_content' => $content,
            'post_status'  => 'publish',    
            'post_author'  => $author,
            'post_type'    => 'post',
            'post_date'    => current_time('mysql')
        ),
        array('%s', '%s', '%s', '%d', '%s', '%s') 
    );

    if ( $result ) {
        echo "<p style='color:green;'>Blog post created successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error creating blog post.</p>";
    }
}

get_header('blog'); 
?>

<main class="blog-create-container">
    <h1>Create a New Blog Post</h1>

    <form method="post" class="blog-form">
        <?php wp_nonce_field('create_blog_action', 'blog_create_nonce'); ?>

        <label>Title</label>
        <input type="text" name="blog_title" required>

        <label>Content</label>
        <textarea name="blog_content" rows="6" required></textarea>

        <button type="submit" name="submit_blog">Publish</button>
    </form>
</main>

<?php get_footer('blog'); ?>
