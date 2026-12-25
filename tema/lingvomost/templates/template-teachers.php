<?php
/**
 * Template Name: Преподаватели
 *
 * @package lingvomost
 */

get_header();
while ( have_posts() ) :
	the_post();
	?>
	<main id="main">
		<?php get_template_part( 'template-parts/page-head', null, array( 'lead' => has_excerpt() ? get_the_excerpt() : '' ) ); ?>
		<div class="wrap layout-full">
			<div class="content"><?php the_content(); ?></div>
			<ul class="teachers">
				<?php
				foreach ( lingvomost_teachers() as $lm_teacher ) {
					get_template_part( 'template-parts/teacher', null, $lm_teacher );
				}
				?>
			</ul>
		</div>
	</main>
	<?php
endwhile;
get_footer();
