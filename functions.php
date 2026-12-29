<?php
defined( 'ABSPATH' ) || exit;

function orma_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
}
add_action( 'after_setup_theme', 'orma_setup' );

function orma_assets() {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'orma-layout', get_theme_file_uri( '/assets/layout.css' ), array(), $version );
	wp_enqueue_style( 'orma', get_theme_file_uri( '/assets/theme.css' ), array( 'orma-layout' ), (string) filemtime( get_theme_file_path( '/assets/theme.css' ) ) );
	wp_enqueue_script( 'orma', get_theme_file_uri( '/assets/theme.js' ), array(), (string) filemtime( get_theme_file_path( '/assets/theme.js' ) ), true );
	$is_blog = is_page( 'blog' ) || is_page_template( 'page-templates/blog.php' );
	$is_works = is_page( 'works' ) || is_page_template( 'page-templates/works.php' );
	$is_contacts = is_page( 'contacts' ) || is_page_template( 'page-templates/contacts.php' );
	$is_services = is_page( 'services' ) || is_page_template( 'page-templates/services.php' );
	$detail = orma_service_detail();
	if ( is_front_page() || $is_works || $is_contacts || $is_services || $detail ) {
		wp_enqueue_style( 'orma-editorial', get_theme_file_uri( '/assets/editorial.css' ), array( 'orma' ), (string) filemtime( get_theme_file_path( '/assets/editorial.css' ) ) );
	}
	if ( ( is_home() && ! is_front_page() ) || $is_blog || is_singular( 'post' ) ) {
		wp_enqueue_style( 'orma-home', get_theme_file_uri( '/assets/home.css' ), array( 'orma' ), (string) filemtime( get_theme_file_path( '/assets/home.css' ) ) );
	}
	if ( $detail ) {
		wp_enqueue_style( 'orma-redesign', get_theme_file_uri( '/assets/redesign.css' ), array( 'orma-editorial' ), (string) filemtime( get_theme_file_path( '/assets/redesign.css' ) ) );
	}
	if ( $is_works ) {
		wp_enqueue_style( 'orma-works', get_theme_file_uri( '/assets/works.css' ), array( 'orma-editorial' ), (string) filemtime( get_theme_file_path( '/assets/works.css' ) ) );
	}
	if ( $is_contacts ) {
		wp_enqueue_style( 'orma-contacts', get_theme_file_uri( '/assets/contacts.css' ), array( 'orma-editorial' ), (string) filemtime( get_theme_file_path( '/assets/contacts.css' ) ) );
	}
	if ( $is_services ) {
		wp_enqueue_style( 'orma-services', get_theme_file_uri( '/assets/services.css' ), array( 'orma-editorial' ), (string) filemtime( get_theme_file_path( '/assets/services.css' ) ) );
	}
	if ( is_singular( 'post' ) ) {
		wp_enqueue_style( 'orma-article', get_theme_file_uri( '/assets/article.css' ), array( 'orma-home' ), (string) filemtime( get_theme_file_path( '/assets/article.css' ) ) );
	}
	if ( $is_blog ) {
		wp_enqueue_style( 'orma-blog', get_theme_file_uri( '/assets/blog.css' ), array( 'orma-home' ), (string) filemtime( get_theme_file_path( '/assets/blog.css' ) ) );
	}
	wp_enqueue_style( 'orma-footer', get_theme_file_uri( '/assets/footer.css' ), array( 'orma' ), (string) filemtime( get_theme_file_path( '/assets/footer.css' ) ) );
}
add_action( 'wp_enqueue_scripts', 'orma_assets' );

function orma_pages() {
	return array(
		'works' => array( 'Работы', 'works' ),
		'services' => array( 'Услуги', 'services' ),
		'about' => array( 'Обо мне', 'about' ),
		'pricing' => array( 'Стоимость', 'pricing' ),
		'blog' => array( 'Блог', 'blog' ),
		'contacts' => array( 'Контакты', 'contacts' ),
		'service' => array( 'Дизайн сайтов', 'service' ),
		'shop-design' => array( 'Дизайн интернет-магазинов', 'service' ),
		'redesign' => array( 'Редизайн сайтов', 'service' ),
		'app-design' => array( 'Дизайн приложений и сервисов', 'service' ),
		'pricing-v2' => array( 'Стоимость — форматы', 'pricing-v2' ),
		'pricing-refined' => array( 'Стоимость — четыре услуги', 'pricing-refined' ),
		'article' => array( 'Структура сайта до дизайна', 'article' ),
	);
}

function orma_url( $slug = '' ) {
	if ( '' === $slug ) {
		return home_url( '/' );
	}
	if ( 'process' === $slug ) {
		return home_url( '/' ) . '#orma-process';
	}
	$pages = get_option( 'orma_page_ids', array() );
	$id = $pages[ $slug ] ?? 0;
	if ( $id && 'publish' === get_post_status( $id ) ) {
		return get_permalink( $id );
	}
	$page = get_page_by_path( $slug );
	return $page && 'publish' === $page->post_status ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

function orma_service_forms() {
	return array(
		'orma_redesign'   => 'redesign',
		'orma_app_design' => 'app-design',
		'orma_shop_design' => 'shop-design',
		'orma_service'     => 'service',
	);
}

function orma_service_detail() {
	$ids = get_option( 'orma_page_ids', array() );
	foreach ( orma_service_forms() as $slug ) {
		if ( is_page( $slug ) || ( ! empty( $ids[ $slug ] ) && is_page( (int) $ids[ $slug ] ) ) ) {
			return $slug;
		}
	}
	return '';
}

function orma_render( $template ) {
	if ( 'service' === $template ) {
		$detail = orma_service_detail();
		$template = 'service' === $detail ? 'site-design' : ( $detail ?: 'service' );
	}
	get_header();
	if ( ! in_array( $template, array( 'home', 'services' ), true ) ) {
		$has_form = 'contacts' === $template || orma_service_detail();
		get_template_part( 'template-parts/site-header', null, array(
			'contact' => $has_form ? '#orma-form' : orma_url( 'contacts' ),
		) );
	}
	get_template_part( 'templates/' . $template );
	get_footer();
}

const ORMA_CONTACT_PHONE = '375255025442';
const ORMA_SOCIAL_URLS = array(
	'max' => 'https://max.ru/u/f9LHodD0cOKBaHTEFs1Yga6dYxjz6117PYVlQ-p_uSTxHfWZ6xq641Uutcc',
	'telegram' => 'https://t.me/DIZ_graphic',
	'whatsapp' => 'https://wa.me/' . ORMA_CONTACT_PHONE,
	'linkedin' => 'https://www.linkedin.com/in/alena-damuts-32ba5b427/',
);
const ORMA_CONTACT_EMAIL = 'info@orma-design.ru';

function orma_contact_email() {
	return sanitize_email( get_theme_mod( 'orma_contact_email', ORMA_CONTACT_EMAIL ) ) ?: ORMA_CONTACT_EMAIL;
}

function orma_contact_url( $channel ) {
	if ( 'email' === $channel ) {
		return 'mailto:' . orma_contact_email();
	}
	if ( isset( ORMA_SOCIAL_URLS[ $channel ] ) ) {
		return get_theme_mod( 'orma_profile_' . $channel, ORMA_SOCIAL_URLS[ $channel ] ) ?: ORMA_SOCIAL_URLS[ $channel ];
	}
	return get_theme_mod( 'orma_' . $channel, '' );
}

function orma_customize( $customizer ) {
	$customizer->add_section( 'orma_contacts', array( 'title' => 'ORMA — Контакты' ) );
	$customizer->add_setting( 'orma_contact_email', array( 'default' => ORMA_CONTACT_EMAIL, 'sanitize_callback' => 'sanitize_email' ) );
	$customizer->add_control( 'orma_contact_email', array( 'section' => 'orma_contacts', 'label' => 'Почта для заявок', 'type' => 'email' ) );
	$channels = array( 'telegram' => 'Telegram', 'max' => 'MAX', 'whatsapp' => 'WhatsApp', 'linkedin' => 'LinkedIn', 'dribbble' => 'Dribbble' );
	foreach ( $channels as $channel => $label ) {
		$key = ( isset( ORMA_SOCIAL_URLS[ $channel ] ) ? 'orma_profile_' : 'orma_' ) . $channel;
		$customizer->add_setting( $key, array( 'default' => ORMA_SOCIAL_URLS[ $channel ] ?? '', 'sanitize_callback' => 'esc_url_raw' ) );
		$customizer->add_control( $key, array( 'section' => 'orma_contacts', 'label' => $label, 'type' => 'url' ) );
	}
}
add_action( 'customize_register', 'orma_customize' );

function orma_form_state() {
	$value = isset( $_GET['orma_form'] ) && is_string( $_GET['orma_form'] ) ? sanitize_key( wp_unslash( $_GET['orma_form'] ) ) : '';
	$messages = array(
		'sent' => 'Сообщение отправлено.',
		'consent' => 'Подтвердите согласие на обработку персональных данных.',
		'invalid' => 'Заполните имя, контакт и сообщение.',
		'expired' => 'Обновите страницу и отправьте форму ещё раз.',
		'failed' => 'Не удалось отправить сообщение. Попробуйте ещё раз или выберите другой способ связи.',
	);
	if ( isset( $messages[ $value ] ) ) {
		printf( '<p class="orma-form-status" role="status">%s</p>', esc_html( $messages[ $value ] ) );
	}
}

function orma_send_contact() {
	$values = array();
	foreach ( array( 'orma_nonce', 'name', 'contact', 'topic', 'message', 'website', 'return_url' ) as $field ) {
		$values[ $field ] = isset( $_POST[ $field ] ) && is_string( $_POST[ $field ] ) ? wp_unslash( $_POST[ $field ] ) : '';
	}
	$status = 'invalid';
	$name = sanitize_text_field( $values['name'] );
	$contact = sanitize_text_field( $values['contact'] );
	$action = sanitize_key( $_POST['action'] ?? '' );
	$services = orma_service_forms();
	$service = $services[ $action ] ?? '';
	$topic = $service ? orma_pages()[ $service ][0] : sanitize_text_field( $values['topic'] );
	$message = sanitize_textarea_field( $values['message'] );
	if ( ! wp_verify_nonce( $values['orma_nonce'], $action ) ) {
		$status = 'expired';
	} elseif ( '' !== $values['website'] ) {
		$status = 'sent';
	} elseif ( '1' !== ( $_POST['consent'] ?? '' ) ) {
		$status = 'consent';
	} elseif ( $name && $contact && $message && strlen( $message ) <= 20000 && max( strlen( $name ), strlen( $contact ), strlen( $topic ) ) <= 720 ) {
		$recipient = orma_contact_email();
		$headers = is_email( $contact ) ? array( 'Reply-To: ' . $contact ) : array();
		$body = "Имя: $name\nКонтакт: $contact\nТема: $topic\n\n$message";
		$status = $recipient && wp_mail( $recipient, 'ORMA — новое сообщение', $body, $headers ) ? 'sent' : 'failed';
	}
	$return = $service ? orma_url( $service ) : wp_validate_redirect( $values['return_url'], orma_url( 'contacts' ) );
	wp_safe_redirect( add_query_arg( 'orma_form', $status, $return ) . '#orma-form', 303 );
	exit;
}
foreach ( array_keys( orma_service_forms() ) as $orma_action ) {
	add_action( 'admin_post_nopriv_' . $orma_action, 'orma_send_contact' );
	add_action( 'admin_post_' . $orma_action, 'orma_send_contact' );
}
unset( $orma_action );
add_action( 'admin_post_nopriv_orma_contact', 'orma_send_contact' );
add_action( 'admin_post_orma_contact', 'orma_send_contact' );

function orma_admin_menu() {
	add_theme_page( 'Настройка ORMA', 'Настройка ORMA', 'manage_options', 'orma-setup', 'orma_setup_screen' );
}
add_action( 'admin_menu', 'orma_admin_menu' );

function orma_setup_screen() {
	?>
	<div class="wrap">
		<h1>Настройка ORMA</h1>
		<?php if ( isset( $_GET['imported'] ) ) : ?>
			<div class="notice notice-success"><p>Страницы созданы. Проверьте список страниц и настройте контакты.</p></div>
		<?php endif; ?>
		<p>Создайте страницы из макета. Существующие страницы сохранятся. Главная отображается через front-page.php.</p>
		<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
			<?php wp_nonce_field( 'orma_create_pages' ); ?>
			<input type="hidden" name="action" value="orma_create_pages">
			<?php submit_button( 'Создать страницы ORMA' ); ?>
		</form>
	</div>
	<?php
}

function orma_create_pages() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Недостаточно прав.', '', array( 'response' => 403 ) );
	}
	check_admin_referer( 'orma_create_pages' );
	$ids = get_option( 'orma_page_ids', array() );
	foreach ( orma_pages() as $slug => list( $title, $template ) ) {
		if ( ! empty( $ids[ $slug ] ) && 'publish' === get_post_status( $ids[ $slug ] ) ) {
			continue;
		}
		$existing = get_page_by_path( $slug );
		if ( $existing ) {
			$ids[ $slug ] = $existing->ID;
			continue;
		}
		$id = wp_insert_post( array(
			'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug,
			'page_template' => 'page-templates/' . $template . '.php',
		), true );
		if ( is_wp_error( $id ) ) {
			update_option( 'orma_page_ids', $ids );
			wp_die( esc_html( $id->get_error_message() ) );
		}
		$ids[ $slug ] = $id;
	}
	update_option( 'orma_page_ids', $ids );
	wp_safe_redirect( admin_url( 'themes.php?page=orma-setup&imported=1' ) );
	exit;
}
add_action( 'admin_post_orma_create_pages', 'orma_create_pages' );

function orma_template_for_page() {
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	return orma_pages()[ $slug ][1] ?? '';
}

function orma_service_title() {
	return get_the_title( get_queried_object_id() ) ?: 'Дизайн сайтов';
}

function orma_service_variant() {
	$content = array(
		'shop-design' => 'Проектирую каталог, карточки товаров и оформление заказа.',
		'redesign' => 'Обновляю структуру и визуальный стиль действующего сайта.',
		'app-design' => 'Разрабатываю пользовательские сценарии и интерфейсы приложений и сервисов.',
	);
	return $content[ get_post_field( 'post_name', get_queried_object_id() ) ] ?? '';
}

function orma_has_posts() {
	return (bool) get_posts( array( 'numberposts' => 1, 'fields' => 'ids' ) );
}

// Shared temporary covers. Project IDs 1–8 follow orma_projects(), 9–10 are homepage extras.
function orma_placeholder_url( $index ) {
	return get_theme_file_uri( '/assets/media/placeholders/' . ( absint( $index ) % 10 + 1 ) . '.jpg' );
}

function orma_project_cover_url( $id, $size = 'large' ) {
	$cover = get_theme_mod( 'orma_project_cover_' . $id );
	return ( $cover ? wp_get_attachment_image_url( $cover, $size ) : '' ) ?: orma_placeholder_url( $id - 1 );
}

function orma_projects() {
	// Keep project IDs stable for links from the services and home pages.
	return array(
		1 => array( 'Orbit', 'sites wordpress', array( 'Дизайн сайта', 'UX/UI' ), 'Автомобильный сайт: от выбора автомобиля до заявки.' ),
		2 => array( 'Atelier', 'shops', array( 'Интернет-магазин', 'UX/UI' ), 'Интернет-магазин: каталог, карточка товара и оформление покупки.' ),
		3 => array( 'Forma', 'sites', array( 'Сайт бренда', 'Арт-дирекшн' ), 'Сайт бренда с продуманной структурой и визуальным стилем.' ),
		4 => array( 'Daily objects', 'ux', array( 'Цифровой продукт', 'Дизайн-система' ), 'Дизайн-система с едиными правилами и компонентами интерфейса.' ),
		5 => array( 'Сайт студии', 'sites wordpress', array( 'Дизайн сайта', 'WordPress' ), 'Сайт студии с услугами, портфолио и формой обращения.' ),
		6 => array( 'Каталог товаров', 'shops wordpress', array( 'Интернет-магазин', 'WooCommerce' ), 'Каталог товаров с удобной навигацией и выбором.' ),
		7 => array( 'Личный кабинет', 'ux', array( 'UI/UX-дизайн', 'Веб-сервис' ), 'Личный кабинет с понятной навигацией и сценариями работы.' ),
		8 => array( 'Сайт сервиса', 'sites wordpress', array( 'Дизайн сайта', 'WordPress' ), 'Сайт сервиса с описанием предложения и переходом к заявке.' ),
	);
}

function orma_customize_work_covers( $customizer ) {
	$customizer->add_section( 'orma_work_covers', array( 'title' => 'ORMA — Обложки работ' ) );
	foreach ( orma_projects() as $id => $project ) {
		$key = 'orma_project_cover_' . $id;
		$customizer->add_setting( $key, array( 'sanitize_callback' => 'absint' ) );
		$customizer->add_control( new WP_Customize_Media_Control( $customizer, $key, array(
			'section' => 'orma_work_covers',
			'label' => $project[0],
			'mime_type' => 'image',
		) ) );
	}
}
add_action( 'customize_register', 'orma_customize_work_covers' );

function orma_project_url( $index ) {
	return add_query_arg( 'project', $index, orma_url( 'works' ) );
}

function orma_blog_pagination_url() {
	$url = is_home() && get_option( 'page_for_posts' ) ? get_permalink( get_option( 'page_for_posts' ) ) : orma_url( 'blog' );
	return add_query_arg( 'orma_page', 999999, $url );
}

// Count public article page loads; editor visits and previews do not affect ranking.
function orma_track_article_view() {
	if ( ! is_singular( 'post' ) || is_preview() || 'GET' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) ) {
		return;
	}
	$post_id = get_queried_object_id();
	if ( current_user_can( 'edit_post', $post_id ) || 'publish' !== get_post_status( $post_id ) ) {
		return;
	}
	$views = max( 0, (int) get_post_meta( $post_id, '_orma_view_count', true ) );
	update_post_meta( $post_id, '_orma_view_count', $views + 1 );
}
add_action( 'template_redirect', 'orma_track_article_view' );

function orma_featured_defaults() {
	return array(
		1 => array( 'title'=>'Furnitra', 'subtitle'=>'Интернет-магазин мебели · Концепт', 'project'=>9 ),
		2 => array( 'title'=>'Orbit', 'subtitle'=>'Дизайн цифрового продукта · Концепт', 'project'=>1 ),
		3 => array( 'title'=>'Atelier', 'subtitle'=>'Дизайн сайта · Концепт', 'project'=>2 ),
		4 => array( 'title'=>'Alder Home', 'subtitle'=>'Дизайн сайта · Концепт', 'project'=>10 ),
	);
}

function orma_customize_featured( $customizer ) {
	$section = 'orma_featured';
	$customizer->add_section( $section, array( 'title' => 'ORMA — Избранные работы' ) );
	foreach ( orma_featured_defaults() as $i => $item ) {
		foreach ( array( 'title'=>'Название', 'subtitle'=>'Подзаголовок', 'url'=>'Ссылка', 'image'=>'Обложка' ) as $field => $label ) {
			$key = "orma_work_{$i}_{$field}";
			$is_url = in_array( $field, array( 'url', 'image' ), true );
			$customizer->add_setting( $key, array(
				'default' => $is_url ? '' : $item[ $field ],
				'sanitize_callback' => $is_url ? 'esc_url_raw' : 'sanitize_text_field',
			) );
			$args = array( 'section'=>$section, 'label'=>"{$i}. {$label}" );
			if ( 'image' === $field ) {
				$customizer->add_control( new WP_Customize_Image_Control( $customizer, $key, $args ) );
			} else {
				$args['type'] = $is_url ? 'url' : 'text';
				$customizer->add_control( $key, $args );
			}
		}
	}
}
add_action( 'customize_register', 'orma_customize_featured' );
