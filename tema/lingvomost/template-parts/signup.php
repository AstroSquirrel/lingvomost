<?php
/**
 * Блок записи на пробный урок с формой Contact Form 7.
 *
 * @package lingvomost
 */

$lm_form = get_option( 'lingvomost_signup_form' );
?>
<section class="signup" id="signup">
	<div class="wrap">
		<div>
			<h2>Запишитесь на бесплатный пробный урок</h2>
			<p>Оставьте телефон – администратор перезвонит, ответит на вопросы и подберёт время теста. Занятие ни к чему не обязывает.</p>
			<ul class="signup-contacts">
				<li><strong>Телефон</strong><a href="<?php echo esc_attr( lingvomost_phone_href() ); ?>"><?php echo esc_html( lingvomost_opt( 'lm_phone' ) ); ?></a></li>
				<li><strong>Адрес</strong><?php echo esc_html( lingvomost_opt( 'lm_address' ) ); ?>, <?php echo esc_html( lingvomost_opt( 'lm_metro' ) ); ?></li>
				<li><strong>Часы работы</strong><?php echo esc_html( lingvomost_opt( 'lm_hours' ) ); ?></li>
			</ul>
		</div>
		<div class="lm-form">
			<?php
			if ( $lm_form ) {
				echo do_shortcode( $lm_form );
			}
			?>
		</div>
	</div>
</section>
