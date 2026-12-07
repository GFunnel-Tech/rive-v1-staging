<footer class="site-footer">
	<div class="wrap">
		<p class="brand"><?php echo esc_html( rive_opt( 'main_name' ) ); ?></p>
		<p><?php echo esc_html( rive_opt( 'business_name' ) ); ?>. Video production just south of Dallas, Texas.</p>
		<p>
			<?php rive_e( rive_opt( 'address' ) ); ?>
			· <?php echo rive_opt( 'phone' ) ? esc_html( rive_opt( 'phone' ) ) : '<span class="ph">[placeholder: Q5 phone]</span>'; ?>
			· <?php echo rive_opt( 'email' ) ? '<a href="mailto:' . esc_attr( rive_opt( 'email' ) ) . '">' . esc_html( rive_opt( 'email' ) ) . '</a>' : '<span class="ph">[placeholder: Q5 public email]</span>'; ?>
		</p>
		<p>Divide | Disrupt | Deliver</p>
		<p>Services: <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>">Brand films</a> · <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>">Commercials</a> · <a href="<?php echo esc_url( home_url( '/#services' ) ); ?>">Social video</a> · <a href="<?php echo esc_url( get_post_type_archive_link( 'rive_brand' ) ); ?>">Category winners we study</a></p>
		<p>Follow: <a href="https://www.facebook.com/RIVEMediaGroup" rel="noopener">Facebook</a> · <a href="https://www.instagram.com/rive_media" rel="noopener">Instagram</a> <span class="ph">[confirm: Q9 handles]</span></p>
		<p class="disclose"><?php echo esc_html( rive_opt( 'disclose_footer' ) ); ?></p>
		<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( rive_opt( 'business_name' ) ); ?> · <span class="ph">[placeholder: Privacy Policy and Terms pages]</span></p>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
