<?php
defined( 'ABSPATH' ) || exit;
?>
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
	<a class="ed-pill" href="<?php echo esc_url( $args['contact'] ?? orma_url( 'contacts' ) ); ?>">Обсудить проект ↗</a>
</header>
