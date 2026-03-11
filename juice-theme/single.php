<?php
/**
 * The template for displaying all single posts
 */

get_header(); ?>

<main id="primary" class="site-main" style="padding: 150px 20px;">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="entry-header">
				<?php the_title( '<h1 class="entry-title" style="font-size: 3rem; margin-bottom: 2rem;">', '</h1>' ); ?>
			</header><!-- .entry-header -->
			
			<div class="entry-content">
				<?php
				the_content();
				?>
			</div><!-- .entry-content -->
		</article><!-- #post-<?php the_ID(); ?> -->
		<?php
	endwhile; // End of the loop.
	?>
</main><!-- #main -->

<?php
get_footer();
