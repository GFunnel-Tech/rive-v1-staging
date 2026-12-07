<?php
/** The list of every studied brand: /category-winners/ */
get_header();
?>
<main id="main" class="page-body">
	<div class="wrap">
		<h1 class="cw-name">Category winners we study</h1>
		<p class="cw-studied" style="font-size:17px"><?php echo esc_html( rive_opt( 'brand_intro' ) ); ?></p>
		<p class="cw-studied"><?php echo esc_html( rive_opt( 'disclose_brandfoot' ) ); ?></p>
		<ul class="brand-list">
			<?php foreach ( rive_brands() as $b ) : ?>
			<li><a href="<?php echo esc_url( $b['url'] ); ?>"><b><?php echo esc_html( $b['n'] ); ?></b><span><?php rive_e( $b['cat'] ); ?><?php echo $b['full'] ? ' · full page' : ''; ?></span></a></li>
			<?php endforeach; ?>
		</ul>
	</div>
</main>
<?php
get_footer();
