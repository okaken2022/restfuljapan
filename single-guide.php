<?php
/**
 * 実用ガイド詳細
 */
get_header();
?>

<main class="single">
  <div class="l-wrapper l-wrapper--narrow">
    <?php while (have_posts()) : the_post(); ?>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a> /
        <a href="<?php echo esc_url(get_post_type_archive_link('guide')); ?>">Practical</a>
      </nav>

      <h1 class="single__title"><?php the_title(); ?></h1>
      <p class="single__meta">By <?php the_author(); ?> · Updated <?php echo esc_html(get_the_modified_date('j M Y')); ?></p>

      <div class="entryContent">
        <?php the_content(); ?>
      </div>

      <?php $steps = restful_japan_meta_rows('rj_steps'); ?>
      <?php if (!empty($steps)) : ?>
        <ol class="steps">
          <?php foreach ($steps as $i => $row) : ?>
            <li class="steps__item">
              <span class="steps__num"><?php echo esc_html($i + 1); ?></span>
              <div class="steps__body">
                <h3 class="steps__title"><?php echo esc_html($row['title']); ?></h3>
                <p class="steps__text"><?php echo esc_html($row['body']); ?></p>
              </div>
            </li>
          <?php endforeach; ?>
        </ol>
      <?php endif; ?>

      <?php $bring = array_filter(array_map('trim', explode("\n", restful_japan_meta('rj_bring')))); ?>
      <?php if (!empty($bring)) : ?>
        <aside class="goodToKnow">
          <h3 class="goodToKnow__title">What to bring</h3>
          <ul class="checkList">
            <?php foreach ($bring as $item) : ?>
              <li class="checkList__item"><?php echo esc_html($item); ?></li>
            <?php endforeach; ?>
          </ul>
        </aside>
      <?php endif; ?>

      <?php get_template_part('template-parts/faq'); ?>
      <?php get_template_part('template-parts/author-box'); ?>
    <?php endwhile; ?>
  </div>
</main>

<?php get_footer(); ?>
