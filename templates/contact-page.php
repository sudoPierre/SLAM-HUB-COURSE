<?php
/*
Template Name: Contact Page
*/
?>

<?php get_header(); ?>

<main class="contact-page" role="main">
	<div class="contact-grid">
		<div class="contact-container">
			<?php
			// Render Contact Form 7 shortcode. Replace the id/title if your form differs.
			echo do_shortcode( '[contact-form-7 id="b30873d" title="Default"]' );
			?>
		</div>

		<aside class="contact-map" aria-label="Map location">
			<?php
			// Render the map shortcode (WPGMZA)
			echo do_shortcode( '[wpgmza id="1"]' );
			?>
		</aside>
	</div>
</main>

<?php get_footer(); ?>