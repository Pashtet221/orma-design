<?php defined( 'ABSPATH' ) || exit; ?>
<div class="orma-desktop-footer">
	<div class="df-top">
		<div class="df-brand">
			<a class="df-logo" href="<?php echo esc_url( orma_url() ); ?>" aria-label="ORMA — главная">ORMA®</a>
			<p>UX/UI-дизайн сайтов и цифровых продуктов.<br>Просто, удобно и с вниманием к деталям.</p>
		</div>
		<nav class="df-nav" aria-label="Услуги в подвале">
			<h2>Услуги</h2>
			<?php foreach ( array( 'service' => 'Дизайн сайтов', 'shop-design' => 'Интернет-магазины', 'redesign' => 'Редизайн' ) as $slug => $label ) : ?>
				<a href="<?php echo esc_url( orma_url( $slug ) ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</nav>
		<nav class="df-nav" aria-label="Навигация в подвале">
			<h2>Навигация</h2>
			<?php foreach ( array( '' => 'Главная', 'works' => 'Работы', 'about' => 'Обо мне', 'blog' => 'Блог' ) as $slug => $label ) : ?>
				<a href="<?php echo esc_url( orma_url( $slug ) ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</nav>
	</div>
	<div class="df-bottom">
		<nav class="df-socials" aria-label="Связаться с ORMA">
			<?php foreach ( array( 'email' => array( 'Почта', 'contacts-img.svg' ), 'telegram' => array( 'Telegram', 'contacts-imgTelegram.svg' ), 'max' => array( 'MAX', 'contacts-imgMax.svg' ), 'whatsapp' => array( 'WhatsApp', 'contacts-imgWhatsApp.svg' ), 'linkedin' => array( 'LinkedIn', 'contacts-imgLinkedIn.svg' ) ) as $channel => $contact ) : ?>
				<a href="<?php echo esc_url( orma_contact_url( $channel ) ); ?>" aria-label="<?php echo esc_attr( $contact[0] ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( '/assets/media/' . $contact[1] ) ); ?>" alt="" width="18" height="18"></a>
			<?php endforeach; ?>
		</nav>
		<p class="df-copyright">© <?php echo esc_html( wp_date( 'Y' ) ); ?> ORMA. Все права защищены.</p>
		<a class="df-back" href="#">Наверх ↑</a>
	</div>
</div>
