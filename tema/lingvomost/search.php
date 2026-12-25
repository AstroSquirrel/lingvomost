<?php
/**
 * Результаты поиска по сайту.
 *
 * @package lingvomost
 */

get_header();
global $wp_query;
?>
<main id="main">
	<?php
	get_template_part(
		'template-parts/page-head',
		null,
		array(
			'title' => 'Поиск: ' . get_search_query(),
			'lead'  => 'Найдено материалов: ' . (int) $wp_query->found_posts,
		)
	);
	?>
	<div class="wrap layout">
		<div class="content">
			<?php get_search_form(); ?>
			<?php if ( have_posts() ) : ?>
				<ol class="search-results">
					<?php
					while ( have_posts() ) :
						the_post();
						?>
						<li>
							<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<p><?php echo wp_kses_post( get_the_excerpt() ); ?></p>
						</li>
					<?php endwhile; ?>
				</ol>
				<?php the_posts_pagination( array( 'class' => 'pagination' ) ); ?>
			<?php else : ?>
				<p>По запросу ничего не нашлось. Попробуйте другое слово или посмотрите <a href="<?php echo esc_url( home_url( '/kursy/' ) ); ?>">список курсов</a>.</p>
			<?php endif; ?>
		</div>
		<?php get_sidebar(); ?>
	</div>
</main>
<?php
get_footer();
