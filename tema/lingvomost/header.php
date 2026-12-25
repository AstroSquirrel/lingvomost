<?php
/**
 * Шапка сайта.
 *
 * @package lingvomost
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main">Перейти к содержимому</a>

<div class="topbar">
	<div class="wrap">
		<div class="topbar-info">
			<span><?php echo esc_html( lingvomost_opt( 'lm_address' ) ); ?></span>
			<span class="topbar-hours"><?php echo esc_html( lingvomost_opt( 'lm_hours' ) ); ?></span>
		</div>
		<div class="topbar-info">
			<a href="mailto:<?php echo esc_attr( lingvomost_opt( 'lm_email' ) ); ?>"><?php echo esc_html( lingvomost_opt( 'lm_email' ) ); ?></a>
			<a href="<?php echo esc_attr( lingvomost_phone_href() ); ?>"><strong><?php echo esc_html( lingvomost_opt( 'lm_phone' ) ); ?></strong></a>
		</div>
	</div>
</div>

<header class="site-header">
	<div class="wrap">
		<?php lingvomost_logo(); ?>

		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-nav">Меню</button>

		<nav class="main-nav" id="main-nav" aria-label="Главное меню">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => 'div',
					'fallback_cb'    => false,
					'depth'          => 2,
				)
			);
			?>
		</nav>

		<a class="btn btn-primary header-cta" href="<?php echo esc_url( home_url( '/probnyj-urok/' ) ); ?>">Пробный урок</a>
	</div>
</header>
