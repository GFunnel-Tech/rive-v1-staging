<?php
/**
 * Home: the opening ("brands from the centre", spec v9), then Rive's own page (the rest of the home page).
 * All brands, the H1 and the copy are in the HTML from the first load; the script only controls when they are seen.
 */
get_header();
$brands = rive_brands();
$main   = rive_opt( 'main_name' );
$line   = rive_opt( 'rive_line' );
?>
<main id="main">
<section id="opening" aria-label="Category winners we study">
	<div class="depth" aria-hidden="true"></div>
	<div class="stage">
		<ul class="field" aria-label="Category winners. Each opens a page on why that brand wins.">
			<li><a class="tile main" href="#inside" data-main="1" data-shape="w" data-style="sans" aria-label="<?php echo esc_attr( $main ); ?>. Step inside Rive."><span class="nm"><?php echo esc_html( $main ); ?></span></a></li>
			<?php foreach ( $brands as $b ) : ?>
			<li><a class="tile" href="<?php echo esc_url( $b['url'] ); ?>" data-shape="<?php echo esc_attr( $b['a'] ); ?>" data-style="<?php echo esc_attr( $b['s'] ); ?>" data-name="<?php echo esc_attr( $b['n'] ); ?>" aria-label="<?php echo esc_attr( $b['n'] . ', ' . wp_strip_all_tags( $b['cat'] ) . '. Why it wins its category.' ); ?>"><span class="nm"><?php echo esc_html( $b['n'] ); ?></span></a></li>
			<?php endforeach; ?>
		</ul>
		<h1 class="riveline" id="riveline"><?php echo esc_html( $line ); ?></h1>
	</div>
	<div class="tip" id="tip" aria-hidden="true"></div>
	<button class="skip-intro" id="skip-intro" type="button">Skip intro</button>
	<div class="sr" aria-live="polite" id="opening-live"></div>
	<script type="application/json" id="rive-opening-config"><?php echo wp_json_encode( rive_opening_config() ); ?></script>
</section>

<div id="inside" tabindex="-1">
<section class="inside-top" aria-label="Inside Rive">
	<div class="wrap">
		<p class="big" aria-hidden="true"><?php echo esc_html( $main ); ?></p>
		<p class="line"><?php echo esc_html( $line ); ?></p>
		<div class="row">
			<a class="cta accent" href="<?php echo esc_url( rive_cta_url() ); ?>">Book a strategy call</a>
			<a class="ghost" href="<?php echo esc_url( get_post_type_archive_link( 'rive_brand' ) ); ?>" id="see-brands">See all the brands we study</a>
		</div>
		<p class="answer"><?php rive_e( 'RIVE Creative is a video production company just south of Dallas, Texas. We make brand films, commercials, social video and documentaries for Texas companies across Dallas–Fort Worth, for clients including Oncor and Retina Foundation [to confirm: Ryan, OK to name them here]. Our founder brings over two decades of storytelling to every project. Book a strategy call and we\'ll plan a film that fits your goal and budget.' ); ?></p>
	</div>
</section>

<?php /* January offer block: hidden in V1 while question 1 (the offer) is open, as the copy deck asks. */ ?>

<section class="band light" id="services" aria-labelledby="services-h">
	<div class="wrap reveal">
		<p class="label">What we make</p>
		<div class="head-row">
			<h2 class="huge" id="services-h">We never say it's out of reach.</h2>
			<a class="ghost" href="#contact">All services</a>
		</div>
		<p class="lede">Four ways in. Pick one to see what's included.</p>
		<div class="acc">
			<?php foreach ( rive_home_services() as $k => $s ) : ?>
			<details <?php echo 0 === $k ? 'open' : ''; ?>>
				<summary><span class="n"><?php echo esc_html( sprintf( '%02d', $k + 1 ) ); ?></span><?php echo esc_html( $s[0] ); ?></summary>
				<div class="body">
					<p><?php echo esc_html( $s[1] ); ?></p>
					<ul><?php foreach ( $s[2] as $i ) { echo '<li>' . esc_html( $i ) . '</li>'; } ?></ul>
				</div>
			</details>
			<?php endforeach; ?>
		</div>
		<p class="label" style="margin-top:20px"><span class="ph">[confirm: Ryan, heading is one of Rive's own brand lines]</span></p>
	</div>
</section>

<section class="band black" id="work" aria-labelledby="work-h">
	<div class="wrap reveal">
		<h2 class="huge" id="work-h">Work that holds its own</h2>
		<p class="lede">Six films. Hover to preview, click for the full story.</p>
		<div class="slats">
			<?php for ( $i = 1; $i <= 6; $i++ ) : ?>
			<div class="slat<?php echo 1 === $i ? ' open' : ''; ?>" tabindex="0"><div class="cap"><b><span class="ph">[placeholder: Q3 film title]</span></b><span class="ph">[placeholder: client]</span> · <span class="ph">[placeholder: one line on the result]</span></div></div>
			<?php endfor; ?>
		</div>
	</div>
</section>

<section class="band black" id="clients" aria-labelledby="clients-h" style="padding-top:0">
	<div class="wrap reveal">
		<p class="label">Clients</p>
		<h2 class="huge" id="clients-h" style="font-size:clamp(40px,5vw,64px)">Texas companies we make films for</h2>
		<p class="lede"><?php rive_e( "From the utility that powers North Texas to The Salvation Army and the companies building what's next. [to confirm: Ryan]" ); ?></p>
		<ul class="clients">
			<?php foreach ( rive_home_clients() as $c ) { echo '<li>' . esc_html( $c ) . '</li>'; } ?>
		</ul>
		<p class="form-note" style="margin-top:16px">Names, not logos, until Ryan clears each logo in writing.</p>
	</div>
</section>

<section class="band light" id="how" aria-labelledby="how-h">
	<div class="wrap reveal">
		<h2 class="huge" id="how-h">How a RIVE film gets made</h2>
		<ol class="steps">
			<li><b>Plan.</b><?php rive_e( 'We start with your goal, your audience and your budget, then write the idea and the shot plan. [placeholder: typical weeks for planning]' ); ?></li>
			<li><b>Shoot.</b><?php rive_e( 'Our crew films on location or in studio, with you on set or kept up to date. [placeholder: typical shoot days]' ); ?></li>
			<li><b>Edit.</b><?php rive_e( 'We cut, colour, mix and deliver every version you need, with rounds of feedback built in. [placeholder: typical weeks for editing; confirm: number of revision rounds]' ); ?></li>
		</ol>
		<p class="lede">Big idea, tight budget? We work out the version that fits your goals and your resources.</p>
	</div>
</section>

<section class="band black" id="proof" aria-labelledby="proof-h">
	<div class="wrap reveal">
		<h2 class="sr" id="proof-h">Proof</h2>
		<div class="nums">
			<div><span class="ph">[placeholder: Q4 films made]</span></div>
			<div>Over two decades of storytelling</div>
			<div><span class="ph">[placeholder: Q4 a result number]</span></div>
			<div><span class="ph">[placeholder: Q4 clients served or years in business]</span></div>
		</div>
		<div class="quotes">
			<?php for ( $i = 0; $i < 3; $i++ ) : ?>
			<blockquote><span class="ph">[placeholder: Q4 quote]</span><br><small><span class="ph">[placeholder: name, title, company]</span></small></blockquote>
			<?php endfor; ?>
		</div>
	</div>
</section>

<section class="band light" id="team" aria-labelledby="team-h">
	<div class="wrap reveal">
		<h2 class="huge" id="team-h">The people behind the camera</h2>
		<p class="lede">Just south of Dallas, Texas.</p>
		<div class="team">
			<div><b>Ryan Vanderburg, Founder.</b><p>Over two decades of storytelling and video production. Believes the best stories are simple ones. Husband, father of four and a musician.</p></div>
			<div><b>Maurice Davis, Co-Founder and Creative Director.</b><p>A songwriter and storyteller who shapes the idea behind every film.</p></div>
			<div><b>Kris Kitchen, Producer and Client Relations.</b><p>Keeps every shoot on track and every client informed. Served in the Army.</p></div>
			<div><b>Lewis Reckline II, Creative Development and Lead Editor.</b><p>A walking cinema encyclopedia with an eye for the detail everyone else misses.</p></div>
		</div>
		<p class="label" style="margin-top:20px"><span class="ph">[confirm: Ryan approves each bio and supplies photos, Q10]</span></p>
	</div>
</section>

<section class="band light" id="faq" aria-labelledby="faq-h" style="padding-top:0">
	<div class="wrap reveal">
		<h2 class="huge" id="faq-h">Questions we get before the first call</h2>
		<div class="faq">
			<?php foreach ( rive_home_faq() as $q ) : ?>
			<details><summary><?php echo esc_html( $q[0] ); ?></summary><p><?php rive_e( $q[1] ); ?></p></details>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="band black close" id="contact" aria-labelledby="contact-h">
	<div class="wrap">
		<h2 id="contact-h">Got a story worth telling? Let's make it impossible to ignore.</h2>
		<p class="lede"><?php rive_e( "Book a 30-minute strategy call. [confirm: call length] We'll talk goal, audience and budget, and you'll leave with a plan, whether you hire us or not." ); ?></p>
		<?php rive_form(); ?>
	</div>
</section>
</div>
</main>
<?php
get_footer();
