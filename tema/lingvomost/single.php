<?php
/**
 * Отдельная запись блога или новость.
 *
 * @package lingvomost
 */

get_header();
while ( have_posts() ) :
	the_post();
	$lm_cats = get_the_category();
	?>
	<main id="main">
		<?php get_template_part( 'template-parts/page-head' ); ?>
		<div class="wrap layout">
			<article class="content">
				<div class="post-meta">
					<?php if ( $lm_cats ) : ?>
						<a href="<?php echo esc_url( get_category_link( $lm_cats[0] ) ); ?>"><?php echo esc_html( $lm_cats[0]->name ); ?></a>,
					<?php endif; ?>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( lingvomost_date() ); ?></time>
				</div>
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="entry-thumb"><?php the_post_thumbnail( 'large', array( 'alt' => '' ) ); ?></div>
				<?php endif; ?>
				<?php the_content(); ?>
				<?php the_tags( '<p class="tags-line">Метки: ', ', ', '</p>' ); ?>
				<?php lingvomost_related_posts(); ?>
			</article>
			<?php get_sidebar(); ?>
		</div>
	</main>
	<?php
endwhile;
get_footer();
