<?php
get_header();


?>

<main id="main">
	<div class="container-main-page">
		<h1>Recent Topics:</h1>
		<?php
			if ( have_posts() ) :
				while ( have_posts() ) : the_post();
		?>
		<div class='menu-post-container'>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<h2 class="h2-post-link">
				<a href="<?php the_permalink();?>" class="post-link"> 
					<?php the_title(); ?> ➡
					<div class="entry-content">
							<?php echo custom_excerpt_by_symbols(100); ?>
					</div>
				</a>
				</h2>
				<div><?php echo get_the_date('F j, Y'); ?></div>
			</article>
		</div>
		<?php 
				endwhile;
			else:
				echo '<p>There is no post yet...</p>';
			endif;
		?>
	</div>
	<!-- <p>OKAY</p> -->
</main>

<?php
get_footer();
