<?php
/**
 * Template Name: Страница с формой записи
 *
 * Используется для страниц «Пробный урок» и «Контакты»: текст страницы
 * слева, справа – форма из настройки lingvomost_signup_form.
 *
 * @package lingvomost
 */

get_header();
while ( have_posts() ) :
	the_post();
	$lm_form = get_post_meta( get_the_ID(), 'lm_form', true );
	if ( ! $lm_form ) {
		$lm_form = get_option( 'lingvomost_signup_form' );
	}
	?>
	<main id="main">
		<?php get_template_part( 'template-parts/page-head', null, array( 'lead' => has_excerpt() ? get_the_excerpt() : '' ) ); ?>
		<div class="wrap layout">
			<article class="content"><?php the_content(); ?></article>
			<aside class="sidebar lm-form" aria-label="Форма">
				<h2 class="widget-title">Оставьте заявку</h2>
				<?php echo do_shortcode( $lm_form ); ?>
			</aside>
		</div>
	</main>
	<?php
endwhile;
get_footer();
