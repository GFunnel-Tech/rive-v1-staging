<?php
/** Fallback for pages and posts (V1 has none besides the home and brand pages). */
get_header();
?>
<main id="main" class="page-body">
	<div class="wrap entry">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article <?php post_class(); ?>>
			<h1 class="cw-name"><?php the_title(); ?></h1>
			<?php the_content(); ?>
		</article>
	<?php endwhile; else : ?>
		<h1 class="cw-name">Page not found</h1>
		<p>This page isn't here. <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Go to the home page</a>.</p>
	<?php endif; ?>
	</div>
</main>
<?php
get_footer();
