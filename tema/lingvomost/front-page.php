<?php
/**
 * Главная страница.
 *
 * @package lingvomost
 */

get_header();

$lm_courses = get_posts(
	array(
		'post_type'   => 'page',
		'meta_key'    => 'lm_glyph', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'orderby'     => 'menu_order',
		'order'       => 'ASC',
		'numberposts' => 5,
	)
);
?>
<main id="main">

	<section class="hero">
		<div class="wrap">
			<div>
				<h1>Школа иностранных языков «Лингвомост» в Москве</h1>
				<p class="hero-lead">Языковой центр у м. «Менделеевская»: курсы иностранных языков для взрослых, школьников и компаний – английский, немецкий, французский, испанский и китайский. Небольшие группы до 8 человек, занятия в центре Москвы и онлайн. Заговорите на новом языке уже в первый месяц занятий.</p>
				<div class="hero-actions">
					<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/probnyj-urok/' ) ); ?>">Записаться на пробный урок</a>
					<a class="btn btn-outline" href="<?php echo esc_url( home_url( '/raspisanie-i-ceny/' ) ); ?>">Расписание и цены</a>
				</div>
				<ul class="hero-facts">
					<li><strong>с 2016</strong>года обучаем языкам</li>
					<li><strong>14</strong>преподавателей</li>
					<li><strong>до 8</strong>человек в группе</li>
				</ul>
			</div>
			<ul class="greetings" aria-label="Языки, которые мы преподаём">
				<li lang="en" class="is-active"><span class="greet-lang">английский</span>Hello</li>
				<li lang="de"><span class="greet-lang">немецкий</span>Hallo</li>
				<li lang="fr"><span class="greet-lang">французский</span>Bonjour</li>
				<li lang="es"><span class="greet-lang">испанский</span>¡Hola!</li>
				<li lang="zh"><span class="greet-lang">китайский</span>你好</li>
			</ul>
		</div>
	</section>

	<?php get_template_part( 'template-parts/promo' ); ?>

	<section class="section">
		<div class="wrap">
			<div class="section-head">
				<h2>Курсы иностранных языков</h2>
				<p>Программы построены по уровням A1–C1 Общеевропейской шкалы. Уровень определяем на бесплатном тестировании.</p>
			</div>
			<ul class="lang-grid">
				<?php foreach ( $lm_courses as $lm_course ) : ?>
					<li>
						<a class="lang-tile" href="<?php echo esc_url( get_permalink( $lm_course ) ); ?>">
							<span class="lang-glyph" lang="<?php echo esc_attr( get_post_meta( $lm_course->ID, 'lm_lang', true ) ); ?>"><?php echo esc_html( get_post_meta( $lm_course->ID, 'lm_glyph', true ) ); ?></span>
							<span class="lang-name"><?php echo esc_html( get_the_title( $lm_course ) ); ?></span>
							<span class="lang-note"><?php echo esc_html( $lm_course->post_excerpt ); ?></span>
							<span class="lang-price"><?php echo esc_html( get_post_meta( $lm_course->ID, 'lm_price', true ) ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>

	<section class="section section-alt">
		<div class="wrap">
			<div class="section-head">
				<h2>Кому подойдут занятия</h2>
			</div>
			<div class="formats">
				<div class="format">
					<h3>Взрослым</h3>
					<p>Разговорные группы по вечерам и выходным, бизнес-английский, индивидуальные занятия под цель.</p>
					<a href="<?php echo esc_url( home_url( '/kursy/' ) ); ?>">Все курсы</a>
				</div>
				<div class="format">
					<h3>Детям и подросткам</h3>
					<p>Группы с 7 лет по возрасту и уровню, игровые методики, отчёт родителям после каждого модуля.</p>
					<a href="<?php echo esc_url( home_url( '/kursy/detyam-i-podrostkam/' ) ); ?>">Детские группы</a>
				</div>
				<div class="format">
					<h3>К экзаменам</h3>
					<p>Подготовка к ОГЭ и ЕГЭ, IELTS, Goethe-Zertifikat, DELF и HSK с пробными тестами в формате экзамена.</p>
					<a href="<?php echo esc_url( home_url( '/kursy/podgotovka-k-ege-i-oge/' ) ); ?>">ЕГЭ и ОГЭ</a>
				</div>
				<div class="format">
					<h3>Компаниям</h3>
					<p>Обучение сотрудников в офисе или онлайн, входное тестирование и отчёты о прогрессе для HR.</p>
					<a href="<?php echo esc_url( home_url( '/kursy/korporativnoe-obuchenie/' ) ); ?>">Корпоративное обучение</a>
				</div>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="wrap">
			<div class="section-head">
				<h2>Как начать заниматься</h2>
			</div>
			<ol class="steps">
				<li><h3>Оставьте заявку</h3><p>Администратор перезвонит в течение рабочего дня и подберёт время пробного урока.</p></li>
				<li><h3>Пройдите тест</h3><p>Письменная часть и короткая беседа с преподавателем определят ваш уровень.</p></li>
				<li><h3>Выберите группу</h3><p>Предложим 2–3 группы вашего уровня в удобные дни или индивидуальный график.</p></li>
				<li><h3>Занимайтесь</h3><p>Два занятия в неделю по 90 минут, домашние задания и контрольный тест в конце модуля.</p></li>
			</ol>
		</div>
	</section>

	<section class="section section-alt">
		<div class="wrap">
			<div class="section-head">
				<h2>Преподаватели</h2>
				<a href="<?php echo esc_url( home_url( '/o-centre/prepodavateli/' ) ); ?>">Все преподаватели</a>
			</div>
			<ul class="teachers">
				<?php
				foreach ( array_slice( lingvomost_teachers(), 0, 3 ) as $lm_teacher ) {
					get_template_part( 'template-parts/teacher', null, $lm_teacher );
				}
				?>
			</ul>
		</div>
	</section>

	<section class="section">
		<div class="wrap feed-columns">
			<div>
				<h2>Новости центра</h2>
				<?php echo do_shortcode( '[lm_news count="4"]' ); ?>
			</div>
			<div>
				<div class="section-head">
					<h2>Статьи блога</h2>
					<a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Все статьи</a>
				</div>
				<ul class="posts-grid posts-grid-2">
					<?php
					$lm_posts = new WP_Query(
						array(
							'posts_per_page'      => 2,
							'category__not_in'    => array( (int) get_cat_ID( 'Новости центра' ) ),
							'ignore_sticky_posts' => true,
						)
					);
					while ( $lm_posts->have_posts() ) {
						$lm_posts->the_post();
						get_template_part( 'template-parts/card' );
					}
					wp_reset_postdata();
					?>
				</ul>
			</div>
		</div>
	</section>

	<section class="section section-alt">
		<div class="wrap">
			<div class="section-head">
				<h2>Отзывы учеников</h2>
				<a href="<?php echo esc_url( home_url( '/o-centre/otzyvy/' ) ); ?>">Все отзывы</a>
			</div>
			<ul class="reviews">
				<li class="review">
					<blockquote>За полгода в группе B1 перестала бояться звонков с зарубежными коллегами. На занятиях почти всё время говорим, грамматику разбираем на живых примерах.</blockquote>
					<cite>Анна Михайлова<span>английский, группа B1</span></cite>
				</li>
				<li class="review">
					<blockquote>Сын готовился к ОГЭ по английскому с сентября. Каждый месяц писали пробный вариант, к маю результат вырос с 38 до 61 балла.</blockquote>
					<cite>Ольга Сорокина<span>мама ученика 9 класса</span></cite>
				</li>
				<li class="review">
					<blockquote>Пришёл учить китайский с нуля для работы. Через год сдал HSK 2, а главное – могу объясниться с поставщиками без переводчика.</blockquote>
					<cite>Дмитрий Захаров<span>китайский, индивидуально</span></cite>
				</li>
			</ul>
		</div>
	</section>

	<?php get_template_part( 'template-parts/signup' ); ?>

</main>
<?php
get_footer();
