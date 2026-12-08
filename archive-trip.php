<?php
/**
 * モデルコース一覧
 */
get_header();
$areas = get_terms(array('taxonomy' => 'area', 'hide_empty' => false));
?>

<main class="archive">
  <div class="l-wrapper">
    <header class="archive__head">
      <h1 class="archive__title">Small Trips</h1>
      <p class="archive__lead">Model courses timed to miss the crowds, with the time and cost measured on the day.</p>
    </header>

    <?php if ($areas && !is_wp_error($areas)) : ?>
      <ul class="filterPills" aria-label="Filter by area">
        <li><a class="filterPills__item is-active" href="<?php echo esc_url(get_post_type_archive_link('trip')); ?>">All areas</a></li>
        <?php foreach ($areas as $term) : ?>
          <li><a class="filterPills__item" href="<?php echo esc_url(get_term_link($term)); ?>"><?php echo esc_html($term->name); ?></a></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <div class="postGrid">
      <?php while (have_posts()) : the_post(); ?>
        <article class="postCard">
          <a class="postCard__link" href="<?php the_permalink(); ?>">
            <?php echo restful_japan_thumbnail_or_placeholder('a quiet street on the route', 'medium_large', 'card'); ?>
            <?php if (restful_japan_area_label()) : ?>
              <p class="postCard__meta"><?php echo esc_html(restful_japan_area_label()); ?></p>
            <?php endif; ?>
            <h3 class="postCard__title"><?php the_title(); ?></h3>
            <p class="postCard__meta">
              <?php echo esc_html(restful_japan_meta('rj_total_time')); ?> · <?php echo esc_html(restful_japan_meta('rj_total_cost')); ?> · <?php echo esc_html(restful_japan_meta('rj_getting_around')); ?>
            </p>
          </a>
        </article>
      <?php endwhile; ?>
    </div>

    <?php the_posts_pagination(); ?>
  </div>
</main>

<?php get_footer(); ?>
