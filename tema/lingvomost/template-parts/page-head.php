<?php
/**
 * Заголовочная полоса внутренних страниц: крошки, заголовок и подзаголовок.
 * $args['title'] и $args['lead'] необязательны.
 *
 * @package lingvomost
 */

$lm_title = isset( $args['title'] ) ? $args['title'] : get_the_title();
if ( ! isset( $args['title'] ) && is_singular() && get_post_meta( get_the_ID(), 'lm_h1', true ) ) {
	// Заголовок H1 с ключевым запросом задаётся в произвольном поле lm_h1.
	$lm_title = get_post_meta( get_the_ID(), 'lm_h1', true );
}
$lm_lead  = isset( $args['lead'] ) ? $args['lead'] : '';
?>
<div class="page-head">
	<div class="wrap">
		<?php lingvomost_breadcrumbs(); ?>
		<h1><?php echo esc_html( $lm_title ); ?></h1>
		<?php if ( $lm_lead ) : ?>
			<p class="lead"><?php echo esc_html( $lm_lead ); ?></p>
		<?php endif; ?>
	</div>
</div>
