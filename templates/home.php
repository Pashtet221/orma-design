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
	'Обсуждение' => array( 'Знакомимся с проектом, определяем задачи, сроки и бюджет.', 'Цели, задачи и сроки проекта' ),
	'Прототип'   => array( 'Продумываю структуру, навигацию и логику взаимодействия.', 'Выстраиваю структуру и сценарии' ),
	'Дизайн'     => array( 'Создаю визуальную концепцию, согласовываем детали.', 'Создаю визуал и согласовываю детали' ),
	'Передача'   => array( 'Вношу финальные правки и передаю готовый проект.', 'Передаю макеты для разработки' ),
);
?>
<main class="editorial ed-home">
	<section id="orma-top" class="ed-hero">
		<div class="ed-wrap">
			<?php get_template_part( 'template-parts/editorial-header' ); ?>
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
				<img src="<?php echo esc_url( get_theme_file_uri( '/assets/media/elena-home.jpg' ) ); ?>" alt="Об авторе — Елена" loading="lazy">
			</a>
			<h2>Привет, я Елена.</h2>
			<p>UX/UI-дизайнер. Создаю сайты и интерфейсы,<br> в которых эстетика сочетается с удобством.</p>
			<a class="ed-pill" href="<?php echo esc_url( $contact ); ?>">Связаться со мной ↗</a>
		</section>
		<section id="orma-process">
			<h2>Как проходит работа</h2>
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
		<?php get_template_part( 'template-parts/editorial-faq' ); ?>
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
	<section class="ed-project">
		<div class="ed-wrap">
			<h2>Давайте обсудим<br> ваш проект</h2>
			<div>
				<a class="ed-pill" href="<?php echo esc_url( $contact ); ?>">Обсудить проект ↗</a>
				<p>Расскажите об идее —<br> найдём подходящее решение.</p>
			</div>
		</div>
	</section>
</main>
