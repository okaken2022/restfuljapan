<?php
/**
 * モデルコース詳細
 */
get_header();
?>

<main class="single">
  <div class="l-wrapper l-wrapper--narrow">
    <?php while (have_posts()) : the_post(); ?>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a> /
        <a href="<?php echo esc_url(get_post_type_archive_link('trip')); ?>">Small Trips</a>
        <?php if (restful_japan_area_label()) : ?> / <?php echo esc_html(restful_japan_area_label()); ?><?php endif; ?>
      </nav>

      <h1 class="single__title"><?php the_title(); ?></h1>
      <p class="single__meta">By <?php the_author(); ?> · Updated <?php echo esc_html(get_the_modified_date('j M Y')); ?></p>

      <dl class="tripStats">
        <div class="tripStats__item"><dt>Total time</dt><dd><?php echo esc_html(restful_japan_meta('rj_total_time')); ?></dd></div>
        <div class="tripStats__item"><dt>Total cost</dt><dd><?php echo esc_html(restful_japan_meta('rj_total_cost')); ?></dd></div>
        <div class="tripStats__item"><dt>Getting around</dt><dd><?php echo esc_html(restful_japan_meta('rj_getting_around')); ?></dd></div>
        <div class="tripStats__item"><dt>Quietest days</dt><dd><?php echo esc_html(restful_japan_meta('rj_quietest_days')); ?></dd></div>
      </dl>

      <div class="entryContent">
        <?php the_content(); ?>
      </div>

      <?php $timeline = restful_japan_meta_rows('rj_timeline'); ?>
      <?php if (!empty($timeline)) : ?>
        <ol class="timeline">
          <?php foreach ($timeline as $row) : ?>
            <li class="timeline__item">
              <span class="timeline__time"><?php echo esc_html($row['time']); ?></span>
              <div class="timeline__body">
                <h3 class="timeline__title"><?php echo esc_html($row['title']); ?></h3>
                <p class="timeline__text"><?php echo esc_html($row['body']); ?></p>
                <?php if (!empty($row['move'])) : ?>
                  <p class="timeline__move"><?php echo esc_html($row['move']); ?></p>
                <?php endif; ?>
              </div>
            </li>
          <?php endforeach; ?>
        </ol>
      <?php endif; ?>

      <aside class="makeTwoDays">
        <h2 class="makeTwoDays__title">Make it two days</h2>
        <p class="makeTwoDays__text">Stay overnight and the town empties out. These are the stays we scored nearby.</p>
        <a class="button button--outline" href="<?php echo esc_url(get_post_type_archive_link('ryokan')); ?>">See quiet stays</a>
      </aside>

      <?php get_template_part('template-parts/faq'); ?>
      <?php get_template_part('template-parts/author-box'); ?>
    <?php endwhile; ?>
  </div>
</main>

<?php get_footer(); ?>
