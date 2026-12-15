<?php
/**
 * Theme functions and definitions for Sandhika Galih Portfolio
 */

// Enqueue Google Fonts and theme stylesheet for both front-end and block editor
function sandhika_galih_portfolio_enqueue_assets() {
	wp_enqueue_style(
		'sandhika-galih-portfolio-fonts',
		'https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'sandhika-galih-portfolio-style',
		get_stylesheet_uri(),
		array( 'sandhika-galih-portfolio-fonts' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'enqueue_block_assets', 'sandhika_galih_portfolio_enqueue_assets' );

// Register block pattern category (reserved for future use)
function sandhika_galih_portfolio_register_patterns() {
	register_block_pattern_category(
		'sandhika-galih-portfolio',
		array( 'label' => __( 'Sandhika Galih Portfolio', 'sandhika-galih-portfolio' ) )
	);
}
add_action( 'init', 'sandhika_galih_portfolio_register_patterns' );

// Theme support
function sandhika_galih_portfolio_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'sandhika_galih_portfolio_setup' );

// Scroll animation observer — outputs inline script on the front-end only
function sandhika_galih_portfolio_scroll_animations() {
	?>
	<script>
	document.addEventListener('DOMContentLoaded', function() {
		var els = document.querySelectorAll('.animate-on-scroll');
		if (!els.length) return;
		var observer = new IntersectionObserver(function(entries) {
			entries.forEach(function(entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add('is-visible');
					observer.unobserve(entry.target);
				}
			});
		}, { threshold: 0.15 });
		els.forEach(function(el) { observer.observe(el); });
	});
	</script>
	<?php
}
add_action( 'wp_footer', 'sandhika_galih_portfolio_scroll_animations' );
