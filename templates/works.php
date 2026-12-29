<?php
defined( 'ABSPATH' ) || exit;
$projects = orma_projects();
$project_id = isset( $_GET['project'] ) && is_scalar( $_GET['project'] ) ? absint( $_GET['project'] ) : 0;
$filters = array(
	'all'       => 'Все работы',
	'sites'     => 'Сайты',
	'shops'     => 'Интернет-магазины',
	'ux'        => 'UI/UX-дизайн',
	'wordpress' => 'WordPress',
);
$category = isset( $_GET['work_type'] ) && is_string( $_GET['work_type'] ) ? sanitize_key( wp_unslash( $_GET['work_type'] ) ) : 'all';
if ( ! isset( $filters[ $category ] ) ) {
	$category = 'all';
}
$works_url = orma_url( 'works' );
$list_url = 'all' === $category ? $works_url : add_query_arg( 'work_type', $category, $works_url );
$selected = $projects[ $project_id ] ?? null;
if ( 'all' !== $category ) {
	$projects = array_filter( $projects, static function ( $project ) use ( $category ) {
		return in_array( $category, explode( ' ', $project[1] ), true );
	} );
}
$total = (int) ceil( count( $projects ) / 8 );
$current = isset( $_GET['work_page'] ) && is_scalar( $_GET['work_page'] ) ? absint( $_GET['work_page'] ) : 1;
$current = max( 1, min( $current, $total ) );
$page_url = $current > 1 ? add_query_arg( 'work_page', $current, $list_url ) : $list_url;
?>
<div class="editorial work-page">
	<?php if ( $selected ) : ?>
		<?php get_template_part( 'template-parts/project', null, array(
			'name' => $selected[0],
			'id'   => $project_id,
			'back' => $page_url . '#portfolio',
		) ); ?>
	<?php else : ?>
		<main>
			<section class="work-intro">
				<div class="ed-wrap">
					<h1>Проекты, в <br class="ed-mobile">которых<br class="ed-desktop"> дизайн <br class="ed-mobile">решает задачу</h1>
					<p>Сайты, интернет-магазины и цифровые сервисы.<br> От задачи и структуры — до готового интерфейса.</p>
					<div class="ed-actions">
						<a class="ed-pill" href="<?php echo esc_url( orma_url( 'contacts' ) ); ?>">Обсудить проект ↗</a>
						<a class="ed-pill" href="#portfolio">Смотреть работы</a>
					</div>
				</div>
			</section>
			<div class="work-wrap" id="portfolio">
				<nav class="work-filters" aria-label="Категории работ">
					<?php foreach ( $filters as $key => $label ) :
						$url = 'all' === $key ? $works_url : add_query_arg( 'work_type', $key, $works_url );
						?>
						<a href="<?php echo esc_url( $url . '#portfolio' ); ?>" <?php if ( $category === $key ) : ?>aria-current="page"<?php endif; ?>><?php echo esc_html( $label ); ?></a>
					<?php endforeach; ?>
				</nav>
				<div class="work-grid">
					<?php foreach ( array_slice( $projects, ( $current - 1 ) * 8, 8, true ) as $id => list( $title, $categories, $tags, $description ) ) : ?>
						<a class="work-card" href="<?php echo esc_url( add_query_arg( 'project', $id, $page_url ) ); ?>">
							<div class="work-cover">
								<?php $cover = wp_get_attachment_image( get_theme_mod( 'orma_project_cover_' . $id ), 'large', false, array( 'alt' => '' ) ); ?>
								<?php if ( $cover ) : echo $cover; else : ?>
									<img src="<?php echo esc_url( orma_placeholder_url( $id - 1 ) ); ?>" alt="" loading="lazy">
								<?php endif; ?>
							</div>
							<h2><?php echo esc_html( $title ); ?><span aria-hidden="true">↗</span></h2>
							<div class="work-tags">
								<?php foreach ( $tags as $tag ) : ?><span><?php echo esc_html( $tag ); ?></span><?php endforeach; ?>
								<span>Концепт</span>
							</div>
							<p><?php echo esc_html( $description ); ?></p>
						</a>
					<?php endforeach; ?>
				</div>
				<?php if ( $total > 1 ) : ?>
					<nav class="work-pages" aria-label="Страницы работ">
						<?php echo wp_kses_post( paginate_links( array(
							'base' => add_query_arg( 'work_page', '%#%', $list_url ),
							'current' => $current, 'total' => $total,
							'prev_text' => '←', 'next_text' => '→', 'add_fragment' => '#portfolio',
						) ) ); ?>
					</nav>
				<?php endif; ?>
			</div>
			<section class="work-contact">
				<div class="ed-wrap">
					<h2><span class="ed-desktop">Давайте обсудим<br> ваш проект</span><span class="ed-mobile">Расскажите об идее<br> найдём подходящее решение.</span></h2>
					<div>
						<a class="ed-pill" href="<?php echo esc_url( orma_url( 'contacts' ) ); ?>">Обсудить проект ↗</a>
						<p class="ed-desktop">Расскажите об идее —<br> найдём подходящее решение.</p>
					</div>
				</div>
			</section>
		</main>
	<?php endif; ?>
</div>
