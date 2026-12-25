<?php
/**
 * Template Name: Страница курса
 *
 * Страница языкового курса: ключевые параметры из произвольных полей,
 * описание программы и форма записи внизу.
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
				<?php lingvomost_course_facts( get_the_ID() ); ?>
				<?php the_content(); ?>
			</article>
			<?php get_sidebar(); ?>
		</div>
		<?php get_template_part( 'template-parts/signup' ); ?>
	</main>
	<?php
endwhile;
get_footer();
