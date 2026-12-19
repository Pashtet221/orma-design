<?php defined( 'ABSPATH' ) || exit; ?>
<footer class="orma-end">
	<div class="end-inner">
		<a href="<?php echo esc_url( orma_url() ); ?>" aria-label="ORMA — главная">
			<img class="end-logo" src="<?php echo esc_url( get_theme_file_uri( '/assets/media/orma.svg' ) ); ?>" alt="ORMA">
		</a>
		<nav aria-label="Подвал">
			<?php foreach ( array( 'works'=>'Работы', 'services'=>'Услуги', 'blog'=>'Блог', 'contacts'=>'Контакты' ) as $slug => $label ) : ?>
				<a href="<?php echo esc_url( orma_url( $slug ) ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</nav>
		<div class="end-social">
			<?php foreach ( array( 'email'=>'', 'telegram'=>'Telegram', 'whatsapp'=>'WhatsApp', 'max'=>'Max', 'linkedin'=>'LinkedIn' ) as $channel => $icon ) : ?>
				<a href="<?php echo esc_url( orma_contact_url( $channel ) ?: orma_url( 'contacts' ) ); ?>" aria-label="<?php echo esc_attr( $icon ?: 'Почта' ); ?>">
					<img src="<?php echo esc_url( get_theme_file_uri( "/assets/media/contacts-img{$icon}.svg" ) ); ?>" alt="" width="28" height="28">
				</a>
			<?php endforeach; ?>
		</div>
		<div class="end-base">
			<span>© <?php echo esc_html( wp_date( 'Y' ) ); ?> ORMA®. Все права защищены.</span>
			<a href="#orma-content">Наверх ↑</a>
		</div>
	</div>
</footer>
