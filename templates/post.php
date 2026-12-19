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
</div>
