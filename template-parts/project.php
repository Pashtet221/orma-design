<?php defined( 'ABSPATH' ) || exit; ?>
<main class="orma-editor-content">
	<a href="<?php echo esc_url( $args['back'] ); ?>">← Работы</a>
	<h1><?php echo esc_html( $args['name'] ); ?></h1>
	<div class="work-cover"><?php echo wp_get_attachment_image( get_theme_mod( 'orma_project_cover_' . $args['id'] ), 'full', false, array( 'alt' => '' ) ); ?></div>
	<p>Концепт из портфолио ORMA®.</p>
	<a href="<?php echo esc_url( orma_url( 'contacts' ) ); ?>">Обсудить проект ↗</a>
</main>
