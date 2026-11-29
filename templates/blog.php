<?php
defined( 'ABSPATH' ) || exit;
$current_page = max(1, absint(get_query_var('paged')), isset($_GET['orma_page']) && is_scalar($_GET['orma_page']) ? absint($_GET['orma_page']) : 1);
$category_id = isset($_GET['orma_category']) && is_scalar($_GET['orma_category']) ? absint($_GET['orma_category']) : 0;
if ($category_id && !term_exists($category_id, 'category')) { $category_id = 0; }
$blog_topics = array('ux-ui'=>'UX/UI','visual-design'=>'Визуальный дизайн','redesign'=>'Редизайн','process'=>'Процесс работы','personal'=>'Личный опыт');
$topic = isset($_GET['orma_topic']) && is_string($_GET['orma_topic']) ? sanitize_key(wp_unslash($_GET['orma_topic'])) : '';
if (!isset($blog_topics[$topic])) { $topic = ''; }
if ($topic) { $category_id = 0; }
$featured_posts = get_posts(array('post_type'=>'post','post_status'=>'publish','numberposts'=>1,'meta_key'=>'_orma_view_count','orderby'=>array('meta_value_num'=>'DESC','date'=>'DESC')));
if (!$featured_posts) { $featured_posts = get_posts(array('post_type'=>'post','post_status'=>'publish','numberposts'=>1)); }
$featured = $featured_posts ? $featured_posts[0] : null;
$query_args = array('post_type'=>'post','post_status'=>'publish','posts_per_page'=>6,'paged'=>$current_page,'ignore_sticky_posts'=>true);
if ($category_id) { $query_args['cat'] = $category_id; }
if ($topic) { $query_args['tax_query'] = array(array('taxonomy'=>'category','field'=>'name','terms'=>array($blog_topics[$topic]))); }
$listing = new WP_Query($query_args);
$blog_url = orma_url('blog');
?>
<div class="orma-layout orma-home-v2 orma-blog-v2">
<?php get_template_part('template-parts/site-header'); ?>
<main>
<section class="blog-intro"><h1>О дизайне сайтов<br>и интерфейсов</h1><p>Заметки о UX/UI, визуальном дизайне и процессе проектирования — от идеи до готового интерфейса.</p></section>
<?php if ($featured) : $featured_categories = get_the_category($featured->ID); ?>
<section class="blog-featured" aria-label="Популярная статья">
<a class="blog-featured-cover" href="<?php echo esc_url(get_permalink($featured)); ?>" aria-label="<?php echo esc_attr(get_the_title($featured)); ?>"><?php if (has_post_thumbnail($featured)) : echo get_the_post_thumbnail($featured,'large',array('fetchpriority'=>'high')); else : ?><img src="<?php echo esc_url(get_theme_file_uri('/assets/media/home-imgHeroMinimalTypography1.png')); ?>" alt=""><?php endif; ?></a>
<div class="blog-featured-text"><div class="blog-tags"><?php foreach ($featured_categories as $category) : ?><a href="<?php echo esc_url(add_query_arg('orma_category',$category->term_id,$blog_url)); ?>#blog-articles"><?php echo esc_html($category->name); ?></a><?php endforeach; ?></div>
<p class="blog-reading-time"><?php echo esc_html(sprintf('%d мин. чтения',max(1,(int)ceil(count(preg_split('/\s+/u',trim(wp_strip_all_tags($featured->post_content)),-1,PREG_SPLIT_NO_EMPTY))/180)))); ?></p>
<h2><a href="<?php echo esc_url(get_permalink($featured)); ?>"><?php echo esc_html(get_the_title($featured)); ?></a></h2><p class="blog-featured-excerpt"><?php echo esc_html(wp_trim_words(get_the_excerpt($featured),28)); ?></p><a class="v2-button v2-button-dark" href="<?php echo esc_url(get_permalink($featured)); ?>">Читать статью ↗</a></div>
</section>
<?php endif; ?>
<section class="blog-listing" id="blog-articles"><h2>Статьи о дизайне</h2>
<nav class="blog-filters" aria-label="Рубрики блога"><a href="<?php echo esc_url($blog_url); ?>#blog-articles"<?php if (!$category_id && !$topic) : ?> aria-current="page"<?php endif; ?>>Все статьи</a>
<?php foreach ($blog_topics as $key=>$label) : ?><a href="<?php echo esc_url(add_query_arg('orma_topic',$key,$blog_url)); ?>#blog-articles"<?php if ($topic === $key) : ?> aria-current="page"<?php endif; ?>><?php echo esc_html($label); ?></a><?php endforeach; ?></nav>
<?php if ($listing->posts) : ?><div class="blog-cards">
<?php foreach ($listing->posts as $article) : $terms = get_the_category($article->ID); ?>
<article class="blog-card"><a class="blog-card-cover" href="<?php echo esc_url(get_permalink($article)); ?>" aria-label="<?php echo esc_attr(get_the_title($article)); ?>"><?php if (has_post_thumbnail($article)) : echo get_the_post_thumbnail($article,'large',array('loading'=>'lazy')); else : ?><img src="<?php echo esc_url(get_theme_file_uri('/assets/media/home-imgHeroMinimalTypography1.png')); ?>" alt="" loading="lazy"><?php endif; ?></a><div class="blog-tags"><?php foreach ($terms as $term) : ?><a href="<?php echo esc_url(add_query_arg('orma_category',$term->term_id,$blog_url)); ?>#blog-articles"><?php echo esc_html($term->name); ?></a><?php endforeach; ?></div><h3><a href="<?php echo esc_url(get_permalink($article)); ?>"><?php echo esc_html(get_the_title($article)); ?></a></h3><p><?php echo esc_html(wp_trim_words(get_the_excerpt($article),22)); ?></p><a class="blog-read" href="<?php echo esc_url(get_permalink($article)); ?>">Читать статью ↗</a></article>
<?php endforeach; ?></div>
<?php if ($listing->max_num_pages > 1) : ?><nav class="blog-pagination" aria-label="Страницы статей"><?php
$pagination_url = add_query_arg('orma_page',999999,$blog_url);
if ($category_id) { $pagination_url = add_query_arg('orma_category',$category_id,$pagination_url); }
if ($topic) { $pagination_url = add_query_arg('orma_topic',$topic,$pagination_url); }
echo wp_kses_post(paginate_links(array('base'=>str_replace('999999','%#%',$pagination_url),'format'=>'','current'=>$current_page,'total'=>$listing->max_num_pages,'prev_text'=>'←','next_text'=>'→','add_fragment'=>'#blog-articles','add_args'=>false)));
?></nav><?php endif; ?>
<?php else : ?><p class="blog-empty">В этой рубрике пока нет опубликованных статей. <a href="<?php echo esc_url($blog_url); ?>#blog-articles">Показать все статьи</a></p><?php endif; ?>
</section>
<section class="v2-cta"><div><h2>Давайте обсудим<br>ваш проект</h2></div><div><a class="v2-button" href="<?php echo esc_url(orma_url('contacts')); ?>">Обсудить проект ↗</a><p>Расскажите об идее —<br>найдём подходящее решение.</p></div></section>
</main>
<footer class="orma-footer orma-footer-unified v2-footer">
<?php get_template_part( 'template-parts/desktop-footer' ); ?>
<div class="v2-footer-grid">
<div class="v2-footer-brand"><a class="v2-logo" href="<?php echo esc_url(orma_url()); ?>"><img src="<?php echo esc_url(get_theme_file_uri('/assets/media/about-imgGroup6.svg')); ?>" alt="">ORMA</a><p>UX/UI-дизайн сайтов и цифровых продуктов.<br>Просто, удобно и с вниманием к деталям.</p></div>
<nav aria-label="Услуги в подвале"><h2>Услуги</h2><?php foreach (array('service'=>'Дизайн сайтов','shop-design'=>'Интернет-магазины','redesign'=>'Редизайн','app-design'=>'Приложения и сервисы') as $slug=>$label) : ?><a href="<?php echo esc_url(orma_url($slug)); ?>"><?php echo esc_html($label); ?></a><?php endforeach; ?></nav>
<nav aria-label="Навигация в подвале"><h2>Навигация</h2><?php foreach (array(''=>'Главная','works'=>'Работы','about'=>'Обо мне','process'=>'Процесс','blog'=>'Блог','contacts'=>'Контакты') as $slug=>$label) : ?><a href="<?php echo esc_url(orma_url($slug)); ?>"><?php echo esc_html($label); ?></a><?php endforeach; ?></nav>
<nav class="v2-legacy-socials" aria-label="Контакты"><h2>Контакты</h2><?php foreach (array('email'=>array('Почта','contacts-img.svg'),'telegram'=>array('Telegram','contacts-imgTelegram.svg'),'max'=>array('MAX','contacts-imgMax.svg'),'whatsapp'=>array('WhatsApp','contacts-imgWhatsApp.svg'),'linkedin'=>array('LinkedIn','contacts-imgLinkedIn.svg')) as $channel=>$contact) : ?><a href="<?php echo esc_url(orma_contact_url($channel)); ?>"><img src="<?php echo esc_url(get_theme_file_uri('/assets/media/'.$contact[1])); ?>" alt=""><?php echo esc_html($contact[0]); ?></a><?php endforeach; ?></nav>
<nav class="v2-mobile-socials" aria-label="Социальные сети">
<a href="<?php echo esc_url(orma_contact_url('telegram')); ?>" aria-label="Telegram"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="m21 4-3.3 16c-.2 1-1 1.2-1.8.7l-5-3.7-2.4 2.3c-.3.3-.5.5-1 .5l.4-5.2L17.4 6c.4-.4-.1-.6-.6-.3L5 13.1l-5-1.6c-1-.3-1-1 .2-1.5L19.5 2.6c.9-.3 1.7.2 1.5 1.4Z"/></svg></a>
<a href="<?php echo esc_url(orma_contact_url('linkedin')); ?>" aria-label="LinkedIn"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M5 8H1v15h4V8Zm-2-7a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5ZM23 14c0-4-2-6-5-6a5 5 0 0 0-4 2V8h-4v15h4v-8c0-2 1-3 2.5-3S19 13 19 15v8h4v-9Z"/></svg></a>
<a href="<?php echo esc_url(orma_contact_url('dribbble') ?: orma_url('contacts')); ?>" aria-label="Dribbble"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M6 5c5 5 8 10 10 15 M3 10c7 0 11-2 15-6 M5 19c3-7 9-9 16-7"/></svg></a>
</nav>
</div><div class="v2-footer-bottom"><p>© <?php echo esc_html(wp_date('Y')); ?> ORMA. Все права защищены.</p><a href="#orma-top">Наверх ↑</a></div>
</footer>
</div>
