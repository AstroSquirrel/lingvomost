<?php
/**
 * Обычная страница с боковой колонкой.
 *
 * @package lingvomost
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<main id="main">
		<?php get_template_part( 'template-parts/page-head', null, array( 'lead' => has_excerpt() ? get_the_excerpt() : '' ) ); ?>
		<div class="wrap layout">
			<article class="content">
				<?php the_content(); ?>
			</article>
			<?php get_sidebar(); ?>
		</div>
	</main>
	<?php
endwhile;
get_footer();
