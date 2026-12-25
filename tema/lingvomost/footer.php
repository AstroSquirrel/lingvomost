<?php
/**
 * Подвал сайта.
 *
 * @package lingvomost
 */
?>
<footer class="site-footer">
	<div class="wrap">
		<div class="footer-grid">
			<div>
				<?php lingvomost_logo(); ?>
				<p>Групповые и индивидуальные занятия для взрослых, детей и компаний. Работаем с 2016 года.</p>
				<?php get_search_form(); ?>
			</div>
			<div>
				<h2>Курсы</h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'courses',
						'container'      => false,
						'fallback_cb'    => false,
						'depth'          => 1,
					)
				);
				?>
			</div>
			<div>
				<h2>Центр</h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'fallback_cb'    => false,
						'depth'          => 1,
					)
				);
				?>
			</div>
			<div>
				<h2>Контакты</h2>
				<ul>
					<li><a href="<?php echo esc_attr( lingvomost_phone_href() ); ?>"><?php echo esc_html( lingvomost_opt( 'lm_phone' ) ); ?></a></li>
					<li><a href="mailto:<?php echo esc_attr( lingvomost_opt( 'lm_email' ) ); ?>"><?php echo esc_html( lingvomost_opt( 'lm_email' ) ); ?></a></li>
					<li><?php echo esc_html( lingvomost_opt( 'lm_address' ) ); ?></li>
					<li><?php echo esc_html( lingvomost_opt( 'lm_hours' ) ); ?></li>
				</ul>
			</div>
		</div>
		<div class="footer-bottom">
			<span>© 2016–<?php echo esc_html( gmdate( 'Y' ) ); ?> Центр иностранных языков «Лингвомост»</span>
			<a href="<?php echo esc_url( home_url( '/politika-konfidencialnosti/' ) ); ?>">Политика конфиденциальности</a>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
