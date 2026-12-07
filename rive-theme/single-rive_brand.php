<?php
/**
 * "Category winner" page template, full and short versions (spec v9, "The category-winner page").
 */
get_header();
the_post();
$id       = get_the_ID();
$name     = html_entity_decode( get_the_title(), ENT_QUOTES, 'UTF-8' );
$full     = 'full' === rive_meta( $id, 'page_type' );
$progress = (bool) rive_meta( $id, 'in_progress' );
$standin  = (bool) rive_meta( $id, 'standin' );
$brands   = rive_brands();
$idx      = 0;
foreach ( $brands as $k => $b ) { if ( $b['id'] === $id ) { $idx = $k; } }
// "Next to it on the screen": the four nearest in the ranked list (the map script swaps in the nearest on screen).
$near = array();
for ( $d = 1; count( $near ) < 4 && $d < count( $brands ); $d++ ) {
	foreach ( array( $idx - $d, $idx + $d ) as $j ) {
		if ( $j >= 0 && $j < count( $brands ) && count( $near ) < 4 ) { $near[] = $brands[ $j ]; }
	}
}
$map = array( 'index' => $idx, 'shapes' => array_map( function ( $b ) { return $b['a']; }, $brands ), 'names' => array_map( function ( $b ) { return array( $b['n'], $b['url'] ); }, $brands ) );
?>
<main id="main" class="cw">
<article class="in" aria-labelledby="cw-name">
	<div class="cw-top">
		<a class="back" href="<?php echo esc_url( home_url( '/' ) ); ?>">&larr; All brands</a>
		<span class="crumb"><a href="<?php echo esc_url( get_post_type_archive_link( 'rive_brand' ) ); ?>">Category winners</a></span>
		<a class="cta" href="<?php echo esc_url( rive_cta_url() ); ?>">Book a strategy call</a>
	</div>

	<header class="cw-head">
		<div class="cw-map" id="cw-map" aria-hidden="true"></div>
		<div>
			<h1 class="cw-name" id="cw-name"><?php echo esc_html( $name ); ?></h1>
			<p class="cw-cat">Category winner · <?php rive_e( rive_meta( $id, 'category' ) ); ?></p>
			<?php if ( $progress ) : ?><span class="inprogress">[in progress] Ryan's pick, name and essay to come</span><?php endif; ?>
		</div>
	</header>
	<p class="cw-studied"><?php echo esc_html( rive_disclose_top( $name ) ); ?> <span class="ph">[confirm: Ryan]</span></p>
	<?php if ( $standin && ! $progress ) : ?>
		<p class="cw-studied"><span class="ph">[Stand-in name from the design sample until Ryan sends his ranked list, Q6]</span></p>
	<?php endif; ?>

	<p class="cw-lesson"><?php rive_e( rive_meta( $id, 'lesson' ) ); ?></p>

	<section class="cw-sec" aria-labelledby="why-h">
		<h2 id="why-h">Why brands like this win</h2>
		<p><?php echo esc_html( rive_opt( 'brand_intro' ) ); ?></p>
	</section>

	<?php if ( $full ) : ?>
	<section class="cw-sec" aria-labelledby="reasons-h">
		<h2 id="reasons-h">Why it wins its category</h2>
		<ol class="reasons">
			<?php for ( $r = 1; $r <= 3; $r++ ) : ?>
			<li><h3><?php rive_e( rive_meta( $id, 'reason' . $r . '_t' ) ); ?></h3><p><?php rive_e( rive_meta( $id, 'reason' . $r ) ); ?></p></li>
			<?php endfor; ?>
		</ol>
	</section>

	<section class="cw-sec" aria-labelledby="work-h">
		<h2 id="work-h">The work</h2>
		<div class="imgs" role="presentation"><div>Image space: credited and linked to the original</div><div>Image space</div><div>Image space</div></div>
		<p><?php rive_e( rive_meta( $id, 'work_note' ) ); ?></p>
	</section>

	<section class="cw-sec" aria-labelledby="essay-h">
		<h2 id="essay-h">The thinking behind it</h2>
		<div class="essay"><?php
			$content = apply_filters( 'the_content', get_the_content() );
			echo str_replace( '[in progress]', '<span class="ph">[in progress]</span>', $content ); // phpcs:ignore -- post content, filtered by WordPress
		?></div>
	</section>
	<?php endif; ?>

	<section class="cw-sec" aria-labelledby="how-h">
		<h2 id="how-h">How we use it</h2>
		<p><?php rive_e( rive_meta( $id, 'how' ) ); ?></p>
	</section>

	<?php if ( ! $full ) : ?>
		<p class="cw-studied">The full page for <?php echo esc_html( $name ); ?> comes after V1.</p>
	<?php endif; ?>

	<div class="cw-cta"><b>Want your brand to be the one people study?</b><a class="cta light" href="<?php echo esc_url( rive_cta_url() ); ?>">Book a strategy call</a><a class="link" href="<?php echo esc_url( home_url( '/' ) ); ?>">All brands</a></div>

	<section class="cw-sec" aria-labelledby="next-h">
		<h2 id="next-h">Next to it on the screen</h2>
		<ul class="next" id="cw-next">
			<?php foreach ( $near as $n ) { echo '<li><a href="' . esc_url( $n['url'] ) . '">' . esc_html( $n['n'] ) . '</a></li>'; } ?>
		</ul>
	</section>

	<p class="cw-foot"><?php echo esc_html( rive_opt( 'disclose_brandfoot' ) ); ?></p>
</article>
<script type="application/json" id="rive-map-data"><?php echo wp_json_encode( $map ); ?></script>
</main>
<?php
get_footer();
