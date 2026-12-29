<?php defined( 'ABSPATH' ) || exit; ?>
<main class="orma-editor-content">
	<a href="<?php echo esc_url( $args['back'] ); ?>">← Работы</a>
	<h1><?php echo esc_html( $args['name'] ); ?></h1>
	<div class="work-cover">
		<?php $cover = wp_get_attachment_image( get_theme_mod( 'orma_project_cover_' . $args['id'] ), 'full', false, array( 'alt' => '' ) ); ?>
		<?php if ( $cover ) : echo $cover; else : ?>
			<img src="<?php echo esc_url( orma_placeholder_url( $args['id'] - 1 ) ); ?>" alt="">
		<?php endif; ?>
	</div>
	<p>Концепт из портфолио ORMA®.</p>
	<a href="<?php echo esc_url( orma_url( 'contacts' ) ); ?>">Обсудить проект ↗</a>
</main>
