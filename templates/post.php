<?php defined( 'ABSPATH' ) || exit; ?>
<div class="orma-layout orma-home-v2 orma-post-v2">
<?php get_template_part( 'template-parts/site-header' ); ?>
<main>
<?php while ( have_posts() ) : the_post();
$categories = get_the_category();
$word_count = count(preg_split('/\s+/u', trim(wp_strip_all_tags(get_the_content())), -1, PREG_SPLIT_NO_EMPTY));
$reading_minutes = max(1, (int) ceil($word_count / 180));
?>
<article class="orma-reading-article">
<a class="post-back" href="<?php echo esc_url(orma_url('blog')); ?>">← Блог</a>
<h1><?php the_title(); ?></h1>
<?php if (has_excerpt()) : ?><p class="post-subtitle"><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
<p class="post-meta"><?php echo esc_html(get_the_author()); ?><?php if ($categories) : ?> · <?php echo esc_html($categories[0]->name); ?><?php endif; ?> · <?php echo esc_html(sprintf('%d мин. чтения', $reading_minutes)); ?></p>
<figure class="post-hero"><?php if (has_post_thumbnail()) : the_post_thumbnail('full', array('class'=>'post-featured')); else : ?><img src="<?php echo esc_url(get_theme_file_uri('/assets/media/home-imgHeroMinimalTypography1.png')); ?>" alt="" fetchpriority="high"><?php endif; ?></figure>
<div class="post-prose"><?php the_content(); wp_link_pages(); ?></div>
<div class="post-actions"><a href="<?php echo esc_url(orma_url('contacts')); ?>">Обсудить ваш сайт ↗</a><a href="<?php echo esc_url(orma_url('blog')); ?>">Назад в блог</a></div>
</article>
<?php endwhile; ?>
<section class="v2-journal"><h2>Читайте также</h2><p class="v2-mobile-journal-note">Материалы о дизайне, интерфейсах и визуальных решениях.</p><div class="v2-articles">
<?php
$recent_posts = get_posts(array('numberposts'=>3,'post_status'=>'publish','post__not_in'=>array(get_queried_object_id())));
if ($recent_posts) : foreach ($recent_posts as $article) :
$categories = get_the_category($article->ID);
?>
<article><a class="v2-article-cover" href="<?php echo esc_url(get_permalink($article)); ?>" aria-label="<?php echo esc_attr(get_the_title($article)); ?>"><?php if ( has_post_thumbnail($article) ) { echo get_the_post_thumbnail($article, 'large', array('loading'=>'lazy')); } else { ?><img class="v2-demo-cover" src="<?php echo esc_url(get_theme_file_uri('/assets/media/home-imgHeroMinimalTypography1.png')); ?>" alt="" loading="lazy"><?php } ?></a><span class="v2-tag"><?php echo esc_html($categories ? $categories[0]->name : 'Дизайн'); ?></span><h3><a href="<?php echo esc_url(get_permalink($article)); ?>"><?php echo esc_html(get_the_title($article)); ?></a></h3><p><?php echo esc_html(wp_trim_words(get_the_excerpt($article),18)); ?></p><a class="v2-read" href="<?php echo esc_url(get_permalink($article)); ?>">Читать статью ↗</a></article>
<?php endforeach; endif;
$demo_articles = array(
array('UX/UI','Почему прототипы упрощают работу','Начинаем со структуры, прежде чем переходить к визуальным деталям.'),
array('WordPress','Авторская тема или конструктор?','Как выбрать подход, который соответствует контенту и задачам проекта.'),
array('WordPress','Как упростить управление контентом','Практический взгляд на гибкие блоки и повседневное редактирование сайта.')
);
// Keep the three-card layout even when WordPress has only one or two posts.
foreach (array_slice($demo_articles, count($recent_posts)) as $article) : ?>
<article><a class="v2-article-cover" href="<?php echo esc_url(orma_url('article')); ?>" aria-label="<?php echo esc_attr($article[1]); ?>"><img class="v2-demo-cover" src="<?php echo esc_url(get_theme_file_uri('/assets/media/home-imgHeroMinimalTypography1.png')); ?>" alt="" loading="lazy"></a><span class="v2-tag"><?php echo esc_html($article[0]); ?></span><h3><a href="<?php echo esc_url(orma_url('article')); ?>"><?php echo esc_html($article[1]); ?></a></h3><p><?php echo esc_html($article[2]); ?></p><a class="v2-read" href="<?php echo esc_url(orma_url('article')); ?>">Читать статью ↗</a></article>
<?php endforeach; ?>
</div></section>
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
