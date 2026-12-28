<?php
defined( 'ABSPATH' ) || exit;
$channels = array(
	'email'    => 'Почта',
	'telegram' => 'Telegram',
	'max'      => 'MAX',
	'whatsapp' => 'WhatsApp',
	'linkedin' => 'LinkedIn',
);
$steps = array(
	'Свяжусь с вами'   => 'Уточню ваши задачи, цели и пожелания по проекту',
	'Обсудим условия'  => 'Определим объём работ, стоимость и сроки',
	'Начнём проект'    => 'После согласования этапов приступим к работе',
);
$privacy = get_privacy_policy_url();
?>
<main class="editorial contact-page">
	<section class="contact-band">
		<div class="ed-wrap">
			<div class="contact-intro">
				<h1>Свяжитесь со мной</h1>
				<p>Выберите привычный способ связи<br> и коротко опишите свою задачу.</p>
				<ul>
					<?php foreach ( $channels as $channel => $label ) :
						$url = orma_contact_url( $channel );
						?>
						<li>
							<a href="<?php echo esc_url( $url ?: '#orma-form' ); ?>" <?php if ( ! $url ) : ?>title="Написать через форму на сайте"<?php endif; ?>>
								<span>
									<svg width="28" height="28" aria-hidden="true" fill="currentColor">
										<use href="<?php echo esc_url( get_theme_file_uri( '/assets/media/footer-icons.svg' ) . '?v=2#' . $channel ); ?>"></use>
									</svg>
								</span>
								<?php echo esc_html( $label ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
				<div id="orma-max" tabindex="-1">
					<strong>Найти в MAX</strong>
					<p>Добавьте номер в контакты и откройте MAX.</p>
					<input type="text" aria-label="Номер для MAX" readonly value="+<?php echo esc_attr( ORMA_CONTACT_PHONE ); ?>">
					<button type="button" hidden aria-live="polite">Скопировать номер</button>
					<a href="#orma-top" aria-label="Закрыть">×</a>
				</div>
			</div>
			<form id="orma-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" aria-labelledby="contact-heading">
				<h2 id="contact-heading">Напишите о проекте</h2>
				<?php orma_form_state(); wp_nonce_field( 'orma_contact', 'orma_nonce' ); ?>
				<input type="hidden" name="action" value="orma_contact">
				<input type="hidden" name="return_url" value="<?php echo esc_url( get_permalink() ?: orma_url( 'contacts' ) ); ?>">
				<input type="hidden" name="topic" value="Обсуждение проекта">
				<input hidden name="website" autocomplete="off" tabindex="-1">
				<label>Имя <span aria-hidden="true">*</span>
					<input name="name" autocomplete="name" maxlength="180" placeholder="Как к вам обращаться" required>
				</label>
				<label>Почта или Telegram <span aria-hidden="true">*</span>
					<input name="contact" maxlength="180" placeholder="Куда ответить" required>
				</label>
				<label>Сообщение <span aria-hidden="true">*</span>
					<textarea name="message" maxlength="5000" placeholder="Кратко опишите задачу" required></textarea>
				</label>
				<button type="submit">Отправить заявку <span aria-hidden="true">↗</span></button>
				<label class="contact-consent">
					<input type="checkbox" name="consent" value="1" required>
					<span>Согласен на обработку персональных данных.<?php if ( $privacy ) : ?> <a href="<?php echo esc_url( $privacy ); ?>">Политика конфиденциальности</a><?php endif; ?></span>
				</label>
			</form>
		</div>
	</section>
	<section id="orma-process" class="ed-wrap">
		<h2>Что будет дальше</h2>
		<ol>
			<?php foreach ( $steps as $heading => $description ) : ?>
				<li><h3><?php echo esc_html( $heading ); ?></h3><p><?php echo esc_html( $description ); ?></p></li>
			<?php endforeach; ?>
		</ol>
	</section>
</main>
