<?php
/**
 * Fallback for posts, archives and search.
 *
 * @package jindal
 */

get_header();

if ( is_singular() ) {
	while ( have_posts() ) {
		the_post();
		jindal_page_hero( get_the_title(), get_the_date() );
		echo '<section class="section"><div class="container prose">';
		if ( has_post_thumbnail() ) {
			the_post_thumbnail( 'large', array( 'class' => 'rounded-img' ) );
		}
		the_content();
		echo '</div></section>';
	}
} else {
	$title = is_search() ? sprintf( 'Search results for “%s”', get_search_query() ) : ( is_home() ? 'News & updates' : wp_strip_all_tags( get_the_archive_title() ) );
	jindal_page_hero( $title );
	echo '<section class="section"><div class="container">';
	if ( have_posts() ) {
		echo '<div class="post-grid">';
		while ( have_posts() ) {
			the_post();
			?>
			<article class="post-card">
				<?php if ( has_post_thumbnail() ) : ?>
					<a class="post-card__media" href="<?php the_permalink(); ?>"><?php the_post_thumbnail( 'medium_large' ); ?></a>
				<?php endif; ?>
				<div class="post-card__body">
					<p class="post-card__date"><?php echo esc_html( get_the_date() ); ?></p>
					<h2 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_the_content() ) ), 24 ) ); ?></p>
				</div>
			</article>
			<?php
		}
		echo '</div>';
		the_posts_pagination();
	} else {
		echo '<p>Nothing found.</p>';
	}
	echo '</div></section>';
}

get_template_part( 'template-parts/cta' );
get_footer();
