<?php
/**
 * Баннер акции. Текст и ссылка задаются в «Внешний вид → Настроить → Баннер акции».
 *
 * @package lingvomost
 */

if ( ! lingvomost_opt( 'lm_promo_on' ) ) {
	return;
}
?>
<aside class="promo" aria-label="Акция">
	<div class="wrap">
		<p class="promo-title"><?php echo esc_html( lingvomost_opt( 'lm_promo_title' ) ); ?></p>
		<p class="promo-text"><?php echo esc_html( lingvomost_opt( 'lm_promo_text' ) ); ?></p>
		<a class="btn btn-outline" href="<?php echo esc_url( home_url( lingvomost_opt( 'lm_promo_link' ) ) ); ?>"><?php echo esc_html( lingvomost_opt( 'lm_promo_btn' ) ); ?></a>
	</div>
</aside>
