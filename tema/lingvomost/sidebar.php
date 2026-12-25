<?php
/**
 * Боковая колонка. Для записей блога – область «Колонка блога», для страниц – «Колонка страниц».
 *
 * @package lingvomost
 */

$lm_area = ( is_page() && ! is_home() ) ? 'pages' : 'blog';
?>
<aside class="sidebar" aria-label="Дополнительно">
	<div class="widget cta-box">
		<h3>Не знаете свой уровень?</h3>
		<p>Пройдите бесплатный тест и пробный урок – подберём группу за одну встречу.</p>
		<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/probnyj-urok/' ) ); ?>">Записаться</a>
	</div>
	<?php
	if ( is_active_sidebar( $lm_area ) ) {
		dynamic_sidebar( $lm_area );
	}
	?>
</aside>
