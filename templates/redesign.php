<?php
defined( 'ABSPATH' ) || exit;
$scope = array(
	'Основная работа' => array(
		'Аудит сайта'           => 'Находим проблемы в структуре и навигации.',
		'Структура и прототип'  => 'Продумываем страницы и ключевые сценарии.',
		'Визуальная концепция'  => 'Обновляем цвета, шрифты и стиль интерфейса.',
		'Адаптивные макеты'     => 'Готовим версии для компьютера и телефона.',
	),
	'По согласованию' => array(
		'Дополнительные страницы' => 'Расширяем набор макетов под задачи проекта.',
		'Дизайн-система'          => 'Собираем компоненты и их состояния.',
		'Сопровождение'           => 'Проверяем реализацию и отвечаем на вопросы.',
	),
);
$stages = array(
	'Аудит сайта'          => 'Изучаю страницы, задачи бизнеса и проблемные сценарии пользователей.',
	'Структура и прототип' => 'Предлагаю новую навигацию и компоновку ключевых страниц.',
	'Визуальная концепция' => 'Определяю типографику, цвета и стиль интерфейса на примере главной.',
	'Макеты и передача'    => 'Готовлю адаптивные экраны и компоненты в Figma для разработчика.',
);
$questions = array(
	'Когда сайту нужен редизайн?' => 'Когда сайт устарел визуально, неудобен на мобильных или перестал решать задачи бизнеса, стоит пересмотреть интерфейс и структуру.',
	'Можно ли сохранить фирменный стиль?' => 'Да. Сохраним логотип, фирменные цвета и другие узнаваемые элементы. Обсудим, какие детали стоит обновить.',
	'Нужно ли менять структуру сайта?' => 'Это зависит от результатов аудита. Если посетители легко находят нужные страницы, можно сохранить навигацию и обновить только оформление.',
	'Сколько времени занимает редизайн?' => 'Срок зависит от количества уникальных страниц, сложности сценариев и объёма правок. После знакомства с сайтом я предложу график работы.',
	'Что входит в стоимость?' => 'Аудит, структура, прототип, визуальная концепция и адаптивные макеты. Дополнительные страницы, дизайн-систему и сопровождение оцениваю отдельно.',
	'Будут ли мобильные макеты?' => 'Да, для согласованных страниц я подготовлю версии для компьютера и телефона.',
);
$privacy = get_privacy_policy_url();
$terms = get_page_by_path( 'user-agreement' ) ?: get_page_by_path( 'polzovatelskoe-soglashenie' );
?>
<main class="editorial redesign">
	<div class="ed-hero" id="orma-top">
		<div class="ed-wrap">
			<?php get_template_part( 'template-parts/editorial-header', null, array( 'contact' => '#orma-form' ) ); ?>
		</div>
	</div>
	<section class="rd-gradient rd-intro">
		<div class="ed-wrap">
			<h1>Редизайн сайтов</h1>
			<p>Обновлю дизайн и структуру сайта, сохранив узнаваемость бренда.<br> Помогу посетителям быстрее находить нужное.</p>
			<a class="ed-pill" href="#orma-form">Обсудить редизайн ↗</a>
		</div>
	</section>
	<div class="ed-wrap">
		<section class="rd-scope">
			<h2>Что входит в редизайн?</h2>
			<div class="ed-grid">
				<?php foreach ( $scope as $heading => $items ) : ?>
					<div class="rd-panel">
						<h3><?php echo esc_html( $heading ); ?></h3>
						<ol>
							<?php foreach ( $items as $title => $description ) : ?>
								<li><div><h4><?php echo esc_html( $title ); ?></h4><p><?php echo esc_html( $description ); ?></p></div></li>
							<?php endforeach; ?>
						</ol>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
		<section class="rd-stages">
			<h2>Как проходит редизайн</h2>
			<p>Работаем поэтапно и согласуем решения перед переходом дальше.</p>
			<ol>
				<?php foreach ( $stages as $title => $description ) : ?>
					<li><h3><?php echo esc_html( $title ); ?></h3><p><?php echo esc_html( $description ); ?></p></li>
				<?php endforeach; ?>
			</ol>
		</section>
		<section class="rd-examples">
			<h2>Примеры дизайна сайтов</h2>
			<div class="ed-grid">
				<?php foreach ( array( 'Atelier' => 'featured-2.webp', 'Alder Home' => 'featured-3.webp' ) as $name => $image ) : ?>
					<a class="ed-card" href="<?php echo esc_url( 'Atelier' === $name ? orma_project_url( 2 ) : orma_url( 'works' ) ); ?>">
						<img src="<?php echo esc_url( get_theme_file_uri( '/assets/media/' . $image ) ); ?>" loading="lazy" alt="">
						<div class="ed-glass"><h3><?php echo esc_html( $name ); ?></h3>Дизайн сайта · Концепт</div>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
		<?php get_template_part( 'template-parts/editorial-faq', null, array(
			'intro' => 'О редизайне, сроках и порядке работы над вашим сайтом.',
			'questions' => $questions,
		) ); ?>
	</div>
	<section class="rd-gradient rd-contact" id="orma-form">
		<div class="ed-wrap">
			<div>
				<h2>Обсудить редизайн<br> вашего сайта</h2>
				<p>Расскажите, что хотите улучшить. Я изучу задачу и предложу подходящий формат работы.</p>
			</div>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php orma_form_state(); wp_nonce_field( 'orma_redesign', 'orma_nonce' ); ?>
				<input type="hidden" name="action" value="orma_redesign">
				<input hidden name="website" autocomplete="off" tabindex="-1">
				<label>Имя<input name="name" placeholder="Как к вам обращаться" autocomplete="name" maxlength="150" required></label>
				<label>Контакт<input name="contact" placeholder="Почта или Telegram" maxlength="150" required></label>
				<label>О проекте<textarea name="message" placeholder="Что хотите изменить на сайте?" maxlength="5000" required></textarea></label>
				<button type="submit">Отправить заявку <span aria-hidden="true">↗</span></button>
				<label class="rd-consent">
					<input type="checkbox" name="consent" value="1" required>
					<span>Я согласен на обработку персональных данных и принимаю
						<?php if ( $privacy ) : ?><a href="<?php echo esc_url( $privacy ); ?>">Политику конфиденциальности</a><?php else : ?>Политику конфиденциальности<?php endif; ?>
						и <?php if ( $terms && 'publish' === $terms->post_status ) : ?><a href="<?php echo esc_url( get_permalink( $terms ) ); ?>">Пользовательское соглашение</a><?php else : ?>Пользовательское соглашение<?php endif; ?>.
					</span>
				</label>
			</form>
		</div>
	</section>
</main>
