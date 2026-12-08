<?php
/**
 * タクソノミー一覧（area / ryokan_feature）
 */
get_header();
$term = get_queried_object();
?>

<main class="archive">
  <div class="l-wrapper">
    <header class="archive__head">
      <h1 class="archive__title"><?php echo esc_html($term->name); ?></h1>
      <?php if ($term->description) : ?>
        <p class="archive__lead"><?php echo esc_html($term->description); ?></p>
      <?php endif; ?>
    </header>

    <div class="postGrid">
      <?php while (have_posts()) : the_post(); ?>
        <?php if ('ryokan' === get_post_type()) : ?>
          <?php get_template_part('template-parts/ryokan-card'); ?>
        <?php else : ?>
          <article class="postCard">
            <a class="postCard__link" href="<?php the_permalink(); ?>">
              <?php echo restful_japan_thumbnail_or_placeholder('a quiet scene', 'medium_large', 'card'); ?>
              <p class="postCard__meta"><?php echo esc_html(get_post_type_object(get_post_type())->labels->singular_name); ?></p>
              <h3 class="postCard__title"><?php the_title(); ?></h3>
            </a>
          </article>
        <?php endif; ?>
      <?php endwhile; ?>
    </div>

    <?php the_posts_pagination(); ?>
  </div>
</main>

<?php get_footer(); ?>
