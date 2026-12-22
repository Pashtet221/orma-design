<?php
defined( 'ABSPATH' ) || exit;
$contact = orma_url( 'contacts' );
$services = array(
	'service'     => array( 'Дизайн сайтов', 'Лендинги, корпоративные сайты, портфолио' ),
	'shop-design' => array( 'Дизайн интернет-магазинов', 'Каталог, карточки товаров, корзина' ),
	'redesign'    => array( 'Редизайн сайтов', 'UX-аудит, структура, визуал' ),
	'app-design'  => array( 'Дизайн приложений и сервисов', 'Мобильные приложения, личные кабинеты, дашборды' ),
);
$steps = array(
	'Обсуждение' => array( 'Цели, задачи и сроки', 'Цели, задачи и сроки проекта' ),
	'Прототип'   => array( 'Структура и сценарии', 'Выстраиваю структуру и сценарии' ),
	'Дизайн'     => array( 'Визуал и адаптивы', 'Создаю визуал и согласовываю детали' ),
	'Передача'   => array( 'Макеты для разработки', 'Передаю макеты для разработки' ),
);
$questions = array(
	'Чем дизайн сайта отличается от дизайна интернет-магазина?' => 'В интернет-магазине дополнительно прорабатываю каталог, карточки товаров, корзину и оформление заказа.',
	'Можно ли обновить существующий сайт?' => 'Да. Можно сохранить привычную структуру сайта и обновить отдельные страницы или спроектировать сайт заново.',
	'Что я получу в результате работы?' => 'Вы получите макеты в Figma, адаптивные версии и материалы для передачи разработчику.',
	'Сколько стоит дизайн и от чего зависит срок?' => 'Стоимость и сроки зависят от числа страниц и сложности сценариев. После обсуждения задачи я предложу подходящий формат работы.',
	'Как проходит согласование и внесение правок?' => 'Показываю решения по этапам, собираю ваши комментарии и вношу согласованные изменения перед переходом к следующему этапу.',
	'Как начать сотрудничество?' => 'Напишите мне о задаче через форму на странице контактов или в мессенджере.',
);
?>
<main class="editorial">
	<section id="orma-top" class="ed-hero">
		<div class="ed-wrap">
			<header>
				<?php get_template_part( 'template-parts/brand' ); ?>
				<nav aria-label="Основная навигация">
					<button class="orma-menu-toggle" type="button" aria-expanded="false" aria-controls="ed-menu">Меню</button>
					<div class="orma-menu-items" id="ed-menu">
						<?php foreach ( array( 'works'=>'Работы', 'services'=>'Услуги', 'blog'=>'Блог', 'contacts'=>'Контакты' ) as $slug => $label ) : ?>
							<a href="<?php echo esc_url( orma_url( $slug ) ); ?>"><?php echo esc_html( $label ); ?></a>
						<?php endforeach; ?>
					</div>
				</nav>
				<a class="ed-pill" href="<?php echo esc_url( $contact ); ?>">Обсудить проект ↗</a>
			</header>
			<h1>Дизайн <br class="ed-mobile">для людей<br>Решение для <br class="ed-mobile">бизнеса</h1>
			<p>Проектирую сайты и интернет-магазины с вниманием<br> к эстетике, логике и удобству каждой детали.</p>
			<div class="ed-actions">
				<a class="ed-pill" href="<?php echo esc_url( $contact ); ?>">Обсудить проект ↗</a>
				<a class="ed-pill" href="#featured">Смотреть работы</a>
			</div>
		</div>
	</section>
	<div class="ed-wrap">
		<section id="featured">
			<div class="ed-row">
				<h2>Избранные работы</h2>
				<a href="<?php echo esc_url( orma_url( 'works' ) ); ?>" aria-label="Смотреть все работы"><span>Смотреть все работы</span><b>→</b></a>
			</div>
			<div class="ed-grid">
				<?php foreach ( orma_featured_defaults() as $i => $item ) :
					$key = "orma_work_{$i}_";
					$image = get_theme_mod( $key . 'image' );
					?>
					<a class="ed-card" href="<?php echo esc_url( get_theme_mod( $key . 'url' ) ?: orma_url( 'works' ) ); ?>">
						<img src="<?php echo esc_url( $image ?: get_theme_file_uri( '/assets/media/' . $item['image'] ) ); ?>" alt="" loading="lazy">
						<div class="ed-glass">
							<h3><?php echo esc_html( get_theme_mod( $key . 'title', $item['title'] ) ); ?></h3>
							<?php echo esc_html( get_theme_mod( $key . 'subtitle', $item['subtitle'] ) ); ?>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
		<section class="ed-services">
			<h2>Чем могу<br> помочь?</h2>
			<div>
				<?php foreach ( $services as $slug => list( $title, $description ) ) : ?>
					<a href="<?php echo esc_url( orma_url( $slug ) ); ?>">
						<div><h3><?php echo esc_html( $title ); ?></h3><p><?php echo esc_html( $description ); ?></p></div>
						<b aria-hidden="true">↗</b>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
		<section class="ed-bio">
			<a class="ed-photo" href="<?php echo esc_url( orma_url( 'about' ) ); ?>">
				<img src="<?php echo esc_url( get_theme_file_uri( '/assets/media/about-img.png' ) ); ?>" alt="Об авторе — Елена" loading="lazy">
			</a>
			<h2>Привет, я Елена.</h2>
			<p>UX/UI-дизайнер. Создаю сайты и интерфейсы,<br> в которых эстетика сочетается с удобством.</p>
			<a class="ed-pill" href="<?php echo esc_url( $contact ); ?>">Связаться со мной ↗</a>
		</section>
		<section id="orma-process">
			<h2>От идеи до результата</h2>
			<ol>
				<?php foreach ( $steps as $name => list( $desktop, $mobile ) ) : ?>
					<li>
						<h3><?php echo esc_html( $name ); ?></h3>
						<p class="ed-desktop"><?php echo esc_html( $desktop ); ?></p>
						<p class="ed-mobile"><?php echo esc_html( $mobile ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>
		<section class="ed-faq">
			<div><h2>Часто задаваемые вопросы</h2><p>Ответы на вопросы о дизайне,<br> сроках и сотрудничестве.</p></div>
			<div>
				<?php foreach ( $questions as $question => $answer ) : ?>
					<details name="orma-questions" <?php echo array_key_first( $questions ) === $question ? 'open' : ''; ?>>
						<summary><?php echo esc_html( $question ); ?></summary>
						<p><?php echo esc_html( $answer ); ?></p>
					</details>
				<?php endforeach; ?>
			</div>
		</section>
		<section class="ed-reading">
			<div class="ed-row">
				<h2>Читайте также</h2>
				<div>
					<button type="button" aria-label="Предыдущая статья">←</button>
					<button type="button" aria-label="Следующая статья">→</button>
				</div>
			</div>
			<div class="ed-posts">
				<?php
				$cards = array();
				foreach ( get_posts( array( 'numberposts'=>6, 'post_status'=>'publish' ) ) as $article ) {
					$cards[] = array( get_the_title( $article ), wp_list_pluck( get_the_category( $article->ID ), 'name' ), get_permalink( $article ), get_the_post_thumbnail_url( $article, 'large' ) );
				}
				$samples = array(
					array( 'Почему прототипы упрощают работу', array( 'UX/UI', 'Прототипирование' ) ),
					array( 'Авторская тема или конструктор?', array( 'Веб-разработка', 'UX/UI', 'Контент' ) ),
					array( 'Как упростить управление контентом', array( 'WordPress', 'Контент' ) ),
				);
				foreach ( array_slice( $samples, count( $cards ) ) as $sample ) {
					$cards[] = array( $sample[0], $sample[1], orma_url( 'article' ), '' );
				}
				foreach ( $cards as list( $title, $tags, $url, $cover ) ) : ?>
					<a href="<?php echo esc_url( $url ); ?>">
						<img src="<?php echo esc_url( $cover ?: get_theme_file_uri( '/assets/media/home-imgHeroMinimalTypography1.png' ) ); ?>" loading="lazy" alt="">
						<?php foreach ( $tags as $tag ) : ?><span><?php echo esc_html( $tag ); ?></span><?php endforeach; ?>
						<h3><?php echo esc_html( $title ); ?></h3>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
	</div>
</main>
