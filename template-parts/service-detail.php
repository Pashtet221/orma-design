<?php
defined( 'ABSPATH' ) || exit;
$action = 'orma_' . str_replace( '-', '_', $args['slug'] );
$privacy = get_privacy_policy_url();
$terms = get_page_by_path( 'user-agreement' ) ?: get_page_by_path( 'polzovatelskoe-soglashenie' );
?>
<main class="editorial service-detail <?php echo esc_attr( $args['slug'] ); ?>">
	<section class="rd-gradient rd-intro">
		<div class="ed-wrap">
			<h1><?php echo esc_html( $args['title'] ); ?></h1>
			<p><?php echo wp_kses_post( $args['description'] ); ?></p>
			<a class="ed-pill" href="#orma-form"><?php echo esc_html( $args['cta'] ); ?> ↗</a>
			<?php if ( in_array( $args['slug'], array( 'redesign', 'app-design', 'shop-design' ), true ) ) : ?>
				<a class="ed-pill rd-view-work" href="#rd-examples">Смотреть работы</a>
			<?php endif; ?>
		</div>
	</section>
	<section class="rd-scope">
		<div class="ed-wrap">
			<h2><?php echo esc_html( $args['scope_title'] ); ?></h2>
			<div class="ed-grid">
				<?php foreach ( $args['scope'] as $heading => $items ) : ?>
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
		</div>
	</section>
	<?php if ( in_array( $args['slug'], array( 'redesign', 'app-design', 'shop-design', 'service' ), true ) ) : ?>
		<?php get_template_part( 'template-parts/' . $args['slug'] . '-plans' ); ?>
	<?php endif; ?>
	<div class="ed-wrap">
		<section class="rd-stages">
			<h2><?php echo esc_html( $args['stages_title'] ); ?></h2>
			<p><?php echo esc_html( $args['stages_intro'] ); ?></p>
			<ol>
				<?php foreach ( $args['stages'] as $title => $description ) : ?>
					<li><h3><?php echo esc_html( $title ); ?></h3><p><?php echo esc_html( $description ); ?></p></li>
				<?php endforeach; ?>
			</ol>
		</section>
		<section class="rd-examples" id="rd-examples">
			<h2><?php echo esc_html( $args['examples_title'] ); ?></h2>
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
			'intro' => $args['faq_intro'],
			'questions' => $args['questions'],
		) ); ?>
	</div>
	<section class="rd-gradient rd-contact" id="orma-form">
		<div class="ed-wrap">
			<div>
				<h2><?php echo wp_kses_post( $args['contact_title'] ); ?></h2>
				<p><?php echo esc_html( $args['contact_text'] ); ?></p>
			</div>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php orma_form_state(); wp_nonce_field( $action, 'orma_nonce' ); ?>
				<input type="hidden" name="action" value="<?php echo esc_attr( $action ); ?>">
				<input hidden name="website" autocomplete="off" tabindex="-1">
				<label>Имя<input name="name" placeholder="Как к вам обращаться" autocomplete="name" maxlength="150" required></label>
				<label>Контакт<input name="contact" placeholder="Почта или Telegram" maxlength="150" required></label>
				<label>О проекте<textarea name="message" placeholder="<?php echo esc_attr( $args['placeholder'] ); ?>" maxlength="5000" required></textarea></label>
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
