<?php
/**
 * Функции темы «Лингвомост».
 *
 * @package lingvomost
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'LINGVOMOST_VERSION', '1.0.0' );

/**
 * Базовые возможности темы, меню и размеры изображений.
 */
function lingvomost_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus(
		array(
			'primary' => 'Главное меню',
			'footer'  => 'Меню в подвале',
			'courses' => 'Курсы в подвале',
		)
	);

	add_image_size( 'lingvomost-card', 640, 360, true );
}
add_action( 'after_setup_theme', 'lingvomost_setup' );

/**
 * Подключение стилей и скриптов.
 */
function lingvomost_assets() {
	wp_enqueue_style( 'lingvomost-style', get_stylesheet_uri(), array(), LINGVOMOST_VERSION );
	wp_enqueue_script( 'lingvomost-main', get_template_directory_uri() . '/assets/js/main.js', array(), LINGVOMOST_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}
add_action( 'wp_enqueue_scripts', 'lingvomost_assets' );

/**
 * Области виджетов: боковая колонка блога и боковая колонка страниц курсов.
 */
function lingvomost_widgets() {
	$common = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	);
	register_sidebar( array_merge( $common, array( 'name' => 'Колонка блога', 'id' => 'blog' ) ) );
	register_sidebar( array_merge( $common, array( 'name' => 'Колонка страниц', 'id' => 'pages' ) ) );
}
add_action( 'widgets_init', 'lingvomost_widgets' );

/**
 * Контактные данные и баннер акции настраиваются в «Внешний вид → Настроить».
 */
function lingvomost_customize( $wp_customize ) {
	$wp_customize->add_section( 'lingvomost_contacts', array( 'title' => 'Контакты центра', 'priority' => 30 ) );
	$fields = array(
		'lm_phone'   => array( 'Телефон', '+7 (495) 120-34-56' ),
		'lm_email'   => array( 'E-mail', 'info@lingvomost.ru' ),
		'lm_address' => array( 'Адрес', 'Москва, ул. Новослободская, д. 45, офис 210' ),
		'lm_metro'   => array( 'Как добраться', '5 минут пешком от м. «Менделеевская»' ),
		'lm_hours'   => array( 'Часы работы', 'Пн–Пт 9:00–21:00, Сб 10:00–17:00' ),
	);
	foreach ( $fields as $id => $field ) {
		$wp_customize->add_setting( $id, array( 'default' => $field[1], 'sanitize_callback' => 'sanitize_text_field' ) );
		$wp_customize->add_control( $id, array( 'label' => $field[0], 'section' => 'lingvomost_contacts', 'type' => 'text' ) );
	}

	$wp_customize->add_section( 'lingvomost_promo', array( 'title' => 'Баннер акции', 'priority' => 31 ) );
	$promo = array(
		'lm_promo_on'    => array( 'Показывать баннер', 1, 'checkbox' ),
		'lm_promo_title' => array( 'Заголовок', 'Первое занятие – бесплатно', 'text' ),
		'lm_promo_text'  => array( 'Текст', 'Пробный урок и тест на уровень займут 60 минут. После занятия преподаватель подберёт группу по уровню и расписанию.', 'textarea' ),
		'lm_promo_link'  => array( 'Ссылка кнопки', '/probnyj-urok/', 'text' ),
		'lm_promo_btn'   => array( 'Текст кнопки', 'Записаться', 'text' ),
	);
	foreach ( $promo as $id => $field ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $field[1],
				'sanitize_callback' => 'checkbox' === $field[2] ? 'absint' : 'sanitize_text_field',
			)
		);
		$wp_customize->add_control( $id, array( 'label' => $field[0], 'section' => 'lingvomost_promo', 'type' => $field[2] ) );
	}
}
add_action( 'customize_register', 'lingvomost_customize' );

/**
 * Значение настройки с подстановкой значения по умолчанию.
 *
 * @param string $key Ключ настройки.
 * @return string
 */
function lingvomost_opt( $key ) {
	$defaults = array(
		'lm_phone'       => '+7 (495) 120-34-56',
		'lm_email'       => 'info@lingvomost.ru',
		'lm_address'     => 'Москва, ул. Новослободская, д. 45, офис 210',
		'lm_metro'       => '5 минут пешком от м. «Менделеевская»',
		'lm_hours'       => 'Пн–Пт 9:00–21:00, Сб 10:00–17:00',
		'lm_promo_on'    => 1,
		'lm_promo_title' => 'Первое занятие – бесплатно',
		'lm_promo_text'  => 'Пробный урок и тест на уровень займут 60 минут. После занятия преподаватель подберёт группу по уровню и расписанию.',
		'lm_promo_link'  => '/probnyj-urok/',
		'lm_promo_btn'   => 'Записаться',
	);
	return get_theme_mod( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Телефон в формате для ссылки tel:.
 */
function lingvomost_phone_href() {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', lingvomost_opt( 'lm_phone' ) );
}

/**
 * Логотип: буква «Л», переходящая в мост, нарисован в SVG.
 */
function lingvomost_logo( $extra_class = '' ) {
	?>
	<a class="logo <?php echo esc_attr( $extra_class ); ?>" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<svg class="logo-mark" viewBox="0 0 44 44" aria-hidden="true">
			<rect width="44" height="44" rx="12" fill="#0f6e78"/>
			<path d="M8 31 C14 18, 30 18, 36 31" fill="none" stroke="#f4b41a" stroke-width="3.5" stroke-linecap="round"/>
			<path d="M13 31 V25 M22 31 V21.5 M31 31 V25" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"/>
			<path d="M6 31 H38" stroke="#ffffff" stroke-width="3" stroke-linecap="round"/>
		</svg>
		<span class="logo-text">
			<span class="logo-name">Лингвомост</span>
			<span class="logo-sub">центр иностранных языков</span>
		</span>
	</a>
	<?php
}

/**
 * Хлебные крошки для внутренних страниц и записей.
 */
function lingvomost_breadcrumbs() {
	if ( is_front_page() ) {
		return;
	}
	$sep   = '<span aria-hidden="true">/</span>';
	$items = array( '<a href="' . esc_url( home_url( '/' ) ) . '">Главная</a>' );

	if ( is_page() ) {
		$ancestors = array_reverse( get_post_ancestors( get_the_ID() ) );
		foreach ( $ancestors as $ancestor ) {
			$items[] = '<a href="' . esc_url( get_permalink( $ancestor ) ) . '">' . esc_html( get_the_title( $ancestor ) ) . '</a>';
		}
		$items[] = '<span aria-current="page">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_single() ) {
		$blog = get_option( 'page_for_posts' );
		if ( $blog ) {
			$items[] = '<a href="' . esc_url( get_permalink( $blog ) ) . '">' . esc_html( get_the_title( $blog ) ) . '</a>';
		}
		$cats = get_the_category();
		if ( $cats ) {
			$items[] = '<a href="' . esc_url( get_category_link( $cats[0] ) ) . '">' . esc_html( $cats[0]->name ) . '</a>';
		}
		$items[] = '<span aria-current="page">' . esc_html( get_the_title() ) . '</span>';
	} elseif ( is_category() ) {
		$blog = get_option( 'page_for_posts' );
		if ( $blog ) {
			$items[] = '<a href="' . esc_url( get_permalink( $blog ) ) . '">' . esc_html( get_the_title( $blog ) ) . '</a>';
		}
		$items[] = '<span aria-current="page">' . esc_html( single_cat_title( '', false ) ) . '</span>';
	} elseif ( is_home() ) {
		$items[] = '<span aria-current="page">' . esc_html( get_the_title( get_option( 'page_for_posts' ) ) ) . '</span>';
	} elseif ( is_search() ) {
		$items[] = '<span aria-current="page">Поиск</span>';
	} elseif ( is_404() ) {
		$items[] = '<span aria-current="page">Страница не найдена</span>';
	}

	echo '<nav class="breadcrumbs" aria-label="Навигационная цепочка">' . implode( ' ' . $sep . ' ', $items ) . '</nav>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Карточки фактов о курсе берутся из произвольных полей страницы.
 */
function lingvomost_course_facts( $post_id ) {
	$labels = array(
		'lm_format'   => 'Формат',
		'lm_level'    => 'Уровни',
		'lm_duration' => 'Длительность',
		'lm_price'    => 'Стоимость',
	);
	$out = '';
	foreach ( $labels as $key => $label ) {
		$value = get_post_meta( $post_id, $key, true );
		if ( $value ) {
			$out .= '<li><strong>' . esc_html( $value ) . '</strong>' . esc_html( $label ) . '</li>';
		}
	}
	if ( $out ) {
		echo '<ul class="facts">' . $out . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
}

/**
 * Шорткод [lm_news count="5"] – лента последних новостей центра.
 */
function lingvomost_news_shortcode( $atts ) {
	$atts  = shortcode_atts( array( 'count' => 5, 'category' => 'novosti' ), $atts );
	$query = new WP_Query(
		array(
			'category_name'       => sanitize_title( $atts['category'] ),
			'posts_per_page'      => absint( $atts['count'] ),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
	if ( ! $query->have_posts() ) {
		return '';
	}
	$html = '<ul class="news-list">';
	while ( $query->have_posts() ) {
		$query->the_post();
		$html .= '<li><time datetime="' . esc_attr( get_the_date( 'c' ) ) . '">' . esc_html( lingvomost_date() ) . '</time>'
			. '<a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></li>';
	}
	wp_reset_postdata();
	return $html . '</ul>';
}
add_shortcode( 'lm_news', 'lingvomost_news_shortcode' );

/**
 * Шорткод [lm_children] – список дочерних страниц с кратким описанием.
 */
function lingvomost_children_shortcode() {
	$children = get_pages(
		array(
			'parent'      => get_the_ID(),
			'sort_column' => 'menu_order',
		)
	);
	if ( ! $children ) {
		return '';
	}
	$html = '<ul class="child-pages">';
	foreach ( $children as $child ) {
		$html .= '<li><a href="' . esc_url( get_permalink( $child ) ) . '">' . esc_html( $child->post_title )
			. '<span>' . esc_html( $child->post_excerpt ) . '</span></a></li>';
	}
	return $html . '</ul>';
}
add_shortcode( 'lm_children', 'lingvomost_children_shortcode' );

/**
 * Шорткод [lm_sitemap] – HTML-карта сайта: все страницы и рубрики блога.
 */
function lingvomost_sitemap_shortcode() {
	$pages = wp_list_pages(
		array(
			'title_li'    => '',
			'echo'        => false,
			'sort_column' => 'menu_order',
		)
	);
	$cats  = wp_list_categories(
		array(
			'title_li'   => '',
			'echo'       => false,
			'show_count' => true,
		)
	);
	return '<h2>Страницы</h2><ul>' . $pages . '</ul><h2>Рубрики блога</h2><ul>' . $cats . '</ul>';
}
add_shortcode( 'lm_sitemap', 'lingvomost_sitemap_shortcode' );

/**
 * Похожие записи по общим меткам – внутренняя перелинковка статей блога.
 */
function lingvomost_related_posts() {
	$tags = wp_get_post_tags( get_the_ID(), array( 'fields' => 'ids' ) );
	if ( ! $tags ) {
		return;
	}
	$related = get_posts(
		array(
			'tag__in'        => $tags,
			'post__not_in'   => array( get_the_ID() ),
			'posts_per_page' => 4,
		)
	);
	if ( ! $related ) {
		return;
	}
	echo '<aside class="related"><h2>Читайте также</h2><ul>';
	foreach ( $related as $item ) {
		echo '<li><a href="' . esc_url( get_permalink( $item ) ) . '">' . esc_html( $item->post_title ) . '</a></li>';
	}
	echo '</ul></aside>';
}

/**
 * Преподаватели центра: выводятся на главной и на странице «Преподаватели».
 */
function lingvomost_teachers() {
	return array(
		array(
			'name'  => 'Елена Воронцова',
			'role'  => 'английский, методист центра',
			'about' => 'CELTA, 12 лет преподавания. Ведёт группы B1–C1 и подготовку к IELTS.',
		),
		array(
			'name'  => 'Маркус Келлер',
			'role'  => 'немецкий, носитель языка',
			'about' => 'Родом из Лейпцига, экзаменатор Goethe-Zertifikat. Разговорные группы A2–B2.',
		),
		array(
			'name'  => 'Ли Синь',
			'role'  => 'китайский, носитель языка',
			'about' => 'Окончила Пекинский университет языка и культуры. Готовит к HSK 1–4.',
		),
		array(
			'name'  => 'Ирина Белова',
			'role'  => 'французский',
			'about' => 'Сертификат DALF C2, стажировка в Лионе. Курсы с нуля и подготовка к DELF.',
		),
		array(
			'name'  => 'Хавьер Ортега',
			'role'  => 'испанский, носитель языка',
			'about' => 'Из Валенсии, 8 лет в России. Ведёт взрослые группы и разговорный клуб.',
		),
		array(
			'name'  => 'Наталья Крылова',
			'role'  => 'английский, детские группы',
			'about' => 'Педагог-психолог, Cambridge TKT. Группы для детей 7–12 лет.',
		),
		array(
			'name'  => 'Сергей Лапин',
			'role'  => 'английский, ЕГЭ и ОГЭ',
			'about' => 'Эксперт предметной комиссии ЕГЭ. Его ученики в среднем набирают 82 балла.',
		),
		array(
			'name'  => 'Анастасия Гладких',
			'role'  => 'английский, бизнес-курсы',
			'about' => 'BEC Higher, опыт работы в международной компании. Корпоративные группы.',
		),
		array(
			'name'  => 'Ольга Тимофеева',
			'role'  => 'немецкий',
			'about' => 'Окончила МГЛУ, 10 лет стажа. Группы с нуля и подготовка школьников.',
		),
	);
}

/**
 * Инициалы преподавателя для круглой плашки вместо фотографии.
 */
function lingvomost_initials( $name ) {
	$parts = preg_split( '/\s+/u', trim( $name ) );
	$out   = '';
	foreach ( array_slice( $parts, 0, 2 ) as $part ) {
		$out .= mb_substr( $part, 0, 1 );
	}
	return $out;
}

/**
 * Длина анонса в карточках записей.
 */
add_filter(
	'excerpt_length',
	function () {
		return 24;
	}
);
add_filter(
	'excerpt_more',
	function () {
		return '…';
	}
);

/**
 * Комментарии на сайте не используются: обратная связь идёт через формы.
 */
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );

/**
 * Разрешить отрывки (excerpt) у страниц – они выводятся в списках дочерних страниц.
 */
add_action(
	'init',
	function () {
		add_post_type_support( 'page', 'excerpt' );
	}
);

/**
 * Дата публикации по-русски: «20 октября 2026».
 * Не зависит от наличия языкового пакета WordPress на сервере.
 */
function lingvomost_date( $post = null ) {
	$months = array( 'января', 'февраля', 'марта', 'апреля', 'мая', 'июня', 'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря' );
	$time   = get_post_timestamp( $post );
	if ( ! $time ) {
		return '';
	}
	return wp_date( 'j', $time ) . ' ' . $months[ (int) wp_date( 'n', $time ) - 1 ] . ' ' . wp_date( 'Y', $time );
}

/**
 * Раздел «Комментарии» в панели управления скрыт: комментарии на сайте отключены.
 */
add_action(
	'admin_menu',
	function () {
		remove_menu_page( 'edit-comments.php' );
	}
);
