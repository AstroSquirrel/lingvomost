<?php
/**
 * Список записей: страница блога, рубрики и метки.
 *
 * @package lingvomost
 */

get_header();

if ( is_home() ) {
	$lm_title = get_the_title( get_option( 'page_for_posts' ) );
	$lm_lead  = get_post_field( 'post_excerpt', get_option( 'page_for_posts' ) );
} else {
	$lm_title = single_term_title( '', false );
	$lm_lead  = wp_strip_all_tags( term_description() );
}
?>
<main id="main">
	<?php get_template_part( 'template-parts/page-head', null, array( 'title' => $lm_title, 'lead' => $lm_lead ) ); ?>
	<div class="wrap layout">
		<div>
			<?php if ( have_posts() ) : ?>
				<ul class="posts-grid posts-grid-2">
					<?php
					while ( have_posts() ) {
						the_post();
						get_template_part( 'template-parts/card' );
					}
					?>
				</ul>
				<?php
				the_posts_pagination(
					array(
						'prev_text' => 'Назад',
						'next_text' => 'Дальше',
						'class'     => 'pagination',
					)
				);
				?>
			<?php else : ?>
				<p>В этом разделе пока нет записей.</p>
			<?php endif; ?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</main>
<?php
get_footer();
