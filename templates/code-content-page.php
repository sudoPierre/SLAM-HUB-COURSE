<?php
/*
Template Name: Code content Page
*/
?>

<?php get_header(); ?>

<style>
/* Minimal styling for code display pages */
.code-page {
	max-width: 980px;
	margin: 2rem auto;
	padding: 1rem;
}
.code-meta {
	margin-bottom: 1rem;
}
.code-block-wrapper pre {
	background: #0b1020;
	color: #e6eef6;
	padding: 1rem;
	overflow: auto;
	border-radius: 6px;
	font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, "Roboto Mono", "Courier New", monospace;
	font-size: 0.95rem;
	line-height: 1.45;
}
.code-block-wrapper .code-meta-lang {
	display: inline-block;
	margin-bottom: .5rem;
	font-size: .85rem;
	color: #666;
}
</style>

<main class="code-page" role="main">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<header class="code-meta">
			<h1><?php the_title(); ?></h1>
			<?php if ( function_exists( 'the_code_snippet_meta' ) ) : ?>
				<div class="code-meta-snippet"><?php the_code_snippet_meta(); ?></div>
			<?php endif; ?>
		</header>

		<article class="code-block-wrapper">
			<?php
			// Allow shortcodes (so code snippet plugin shortcodes render).
			// Also pass content through the_content filters to keep embeds/formatting.
			$raw = get_the_content();
			$with_shortcodes = do_shortcode( $raw );
			// Apply content filters like wpautop, embed handlers, etc.
			$output = apply_filters( 'the_content', $with_shortcodes );

			// If the output does not contain a <pre> or code-shortcode output, attempt to auto-wrap
			// raw code blocks detected by heuristics (multiple lines with semicolons/braces).
			if ( false === stripos( $output, '<pre' ) && false === stripos( $output, 'code' ) ) {
				// crude heuristic: multiple newlines and code-like characters
				if ( preg_match( '/[\n\r].{1,}\{/', $raw ) || substr_count( $raw, "\n" ) > 3 ) {
					echo '<pre>' . esc_html( $raw ) . '</pre>';
				} else {
					echo $output;
				}
			} else {
				echo $output;
			}
			?>
		</article>

	<?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>