<?php
defined( 'ABSPATH' ) || exit;
$contact = orma_url( 'contacts' );
$works   = orma_url( 'works' );
$directions = array(
	'service' => array(
		'Веб-дизайн', 'Дизайн сайтов',
		'Создаю дизайн сайтов с нуля, продумываю структуру, подачу и удобство для посетителей.',
		array( 'Лендинги', 'Корпоративные сайты', 'Портфолио' ),
	),
	'redesign' => array(
		'Обновление дизайна', 'Редизайн сайтов',
		'Обновляю внешний вид и навигацию, сохраняя узнаваемость бренда.',
		array( 'UX-аудит', 'Новые макеты', 'Навигация' ),
	),
	'app-design' => array(
		'Цифровые продукты', 'Дизайн приложений и сервисов',
		'Проектирую интерфейсы личных кабинетов, сервисов и мобильных приложений.',
		array( 'UX-сценарии', 'UI-экраны', 'Компоненты' ),
	),
	'shop-design' => array(
		'E-commerce', 'Дизайн интернет-магазинов',
		'Проектирую магазин с удобным каталогом и простым оформлением заказа. Продумываю путь покупателя от выбора товара до оплаты.',
		array( 'Каталог', 'Карточки товаров', 'Оформление заказа' ),
	),
);
$examples = array(
	array( 'Orbit', 'Дизайн сайта', 'Автомобильный сайт от выбора автомобиля до заявки.' ),
	array( 'Atelier', 'Интернет-магазин', 'Интернет-магазин с каталогом, карточками товаров и оформлением покупки.' ),
);
$steps = array(
	'Обсуждение' => 'Знакомимся с проектом, определяем задачи, сроки и бюджет.',
	'Прототип'   => 'Продумываю структуру, навигацию и логику взаимодействия.',
	'Дизайн'     => 'Создаю визуальную концепцию, согласовываем детали.',
	'Передача'   => 'Вношу финальные правки и передаю готовый проект.',
);
?>
<main class="editorial directions">
	<section id="orma-top" class="ed-hero">
		<div class="ed-wrap">
			<?php get_template_part( 'template-parts/editorial-header' ); ?>
			<h1><span>Дизайн</span> под задачи<br> вашего проекта</h1>
			<p>Создаю новые сайты и приложения, обновляю существующие.<br> Нахожу визуальное решение, которое подходит именно вашему бренду.</p>
			<div class="ed-actions">
				<a class="ed-pill" href="<?php echo esc_url( $contact ); ?>">Обсудить проект ↗</a>
				<a class="ed-pill" href="#projects">Смотреть работы</a>
			</div>
		</div>
	</section>
	<div class="ed-wrap">
		<section class="directions-list">
			<div class="directions-intro">
				<h2>От идеи до<br> готового интерфейса</h2>
				<p>Продуманный дизайн сайтов, магазинов и цифровых сервисов.</p>
			</div>
			<div class="directions-grid">
				<?php foreach ( $directions as $slug => list( $category, $title, $description, $tags ) ) : ?>
					<a class="direction-card" href="<?php echo esc_url( orma_url( $slug ) ); ?>">
						<div class="direction-label"><?php echo esc_html( $category ); ?><b aria-hidden="true">↗</b></div>
						<div>
							<h3><?php echo esc_html( $title ); ?></h3>
							<p><?php echo esc_html( $description ); ?></p>
						</div>
						<div class="direction-tags">
							<?php foreach ( $tags as $tag ) : ?><span><?php echo esc_html( $tag ); ?></span><?php endforeach; ?>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
		<section id="projects">
			<div class="ed-row">
				<h2>Дизайн в проектах</h2>
				<a href="<?php echo esc_url( $works ); ?>">Смотреть все работы <b aria-hidden="true">→</b></a>
			</div>
			<div class="ed-grid">
				<?php foreach ( $examples as $index => list( $name, $type, $description ) ) : ?>
					<a class="direction-example" href="<?php echo esc_url( orma_project_url( $index + 1 ) ); ?>">
						<div class="direction-cover">
							<img src="<?php echo esc_url( get_theme_file_uri( "/assets/media/service-project-{$index}.webp" ) ); ?>" width="1024" height="768" alt="" loading="lazy">
						</div>
						<h3><?php echo esc_html( $name ); ?><span aria-hidden="true">↗</span></h3>
						<div class="direction-tags"><span><?php echo esc_html( $type ); ?></span><span>UX/UI</span><span>Концепт</span></div>
						<p><?php echo esc_html( $description ); ?></p>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
		<section id="orma-process">
			<h2>Как проходит работа</h2>
			<ol>
				<?php foreach ( $steps as $name => $description ) : ?>
					<li><h3><?php echo esc_html( $name ); ?></h3><p><?php echo esc_html( $description ); ?></p></li>
				<?php endforeach; ?>
			</ol>
		</section>
	</div>
	<div class="directions-dark">
		<div class="ed-wrap"><?php get_template_part( 'template-parts/editorial-faq' ); ?></div>
	</div>
	<section class="directions-cta">
		<div class="ed-wrap">
			<h2><span>Давайте обсудим<br> ваш проект</span><span>Расскажите об идее<br> найдём подходящее решение.</span></h2>
			<div>
				<a class="ed-pill" href="<?php echo esc_url( $contact ); ?>">Обсудить проект ↗</a>
				<p>Расскажите об идее —<br> найдём подходящее решение.</p>
			</div>
		</div>
	</section>
</main>
