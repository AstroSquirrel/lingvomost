<?php
/**
 * Страница «не найдено».
 *
 * @package lingvomost
 */

get_header();
?>
<main id="main" class="wrap notfound">
	<div class="big">404</div>
	<h1>Такой страницы нет</h1>
	<p>Возможно, адрес набран с ошибкой или страница была перемещена. Воспользуйтесь поиском или перейдите <a href="<?php echo esc_url( home_url( '/' ) ); ?>">на главную</a>.</p>
	<?php get_search_form(); ?>
</main>
<?php
get_footer();
