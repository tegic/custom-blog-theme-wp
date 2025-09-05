<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="main">
    <input type="button" value="⬅ Back" onclick="window.location.href='<?php echo home_url(); ?>'" class="btn btn-outline-secondary"/>
    <?php
    if ( have_posts() ) :
        while ( have_posts() ) : the_post();
            ?>
            <div class="main-container-single">
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                    <h1><?php the_title(); ?></h1>
                    <div class="entry-content">
                        <?php the_content(); // Show full content ?>
                    </div>
                </article>
            </div>
            <?php
        endwhile;
    else :
        echo '<p>Post not found.</p>';
    endif;
    ?>
</main>


<?php get_footer(); ?>