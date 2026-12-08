<?php
/**
 * トップページ
 */
get_header();

$latest = new WP_Query(array(
    'post_type'      => array('ryokan', 'trip', 'guide'),
    'posts_per_page' => 3,
    'post_status'    => 'publish',
));
$areas = get_terms(array('taxonomy' => 'area', 'hide_empty' => false));
$features = get_terms(array('taxonomy' => 'ryokan_feature', 'hide_empty' => false));
?>

<main class="top">
  <section class="topHero">
    <div class="topHero__photo">
      <?php echo restful_japan_photo_placeholder('one wide, quiet scene. Natural light, low saturation.', 'hero'); ?>
    </div>
    <div class="topHero__inner l-wrapper">
      <div class="topHero__text">
        <h2 class="topHero__title fade-in-up">Quiet places to rest in Japan.</h2>
        <p class="topHero__lead">Ryokan, onsen towns, and slow journeys — visited in person, measured honestly, and scored for quiet.</p>
        <a class="button button--primary" href="<?php echo esc_url(get_post_type_archive_link('ryokan')); ?>">Find a quiet stay</a>
      </div>
      <p class="topHero__vertical" aria-hidden="true">静かに、休む</p>
    </div>
  </section>

  <section class="topWays l-section">
    <div class="l-wrapper">
      <h2 class="sectionTitle">Three ways to rest</h2>
      <div class="topWays__grid">
        <article class="topWays__card fade-in-up">
          <?php echo restful_japan_photo_placeholder('the room at dusk', 'card'); ?>
          <p class="topWays__num">01</p>
          <h3 class="topWays__heading">Ryokan &amp; onsen</h3>
          <p class="topWays__text">Stays scored for sleep, baths, food, ease, quiet, and value.</p>
          <a class="topWays__link" href="<?php echo esc_url(get_post_type_archive_link('ryokan')); ?>">Browse stays</a>
        </article>
        <article class="topWays__card fade-in-up">
          <?php echo restful_japan_photo_placeholder('a quiet street in the morning', 'card'); ?>
          <p class="topWays__num">02</p>
          <h3 class="topWays__heading">Small trips</h3>
          <p class="topWays__text">Model courses timed to miss the crowds, with real costs.</p>
          <a class="topWays__link" href="<?php echo esc_url(get_post_type_archive_link('trip')); ?>">See courses</a>
        </article>
        <article class="topWays__card fade-in-up">
          <?php echo restful_japan_photo_placeholder('steam rising from an open-air bath', 'card'); ?>
          <p class="topWays__num">03</p>
          <h3 class="topWays__heading">Practical guides</h3>
          <p class="topWays__text">Booking, onsen etiquette, luggage — the worries, answered.</p>
          <a class="topWays__link" href="<?php echo esc_url(get_post_type_archive_link('guide')); ?>">Read guides</a>
        </article>
      </div>
    </div>
  </section>

  <?php if ($features && !is_wp_error($features)) : ?>
    <section class="topFind l-section">
      <div class="l-wrapper">
        <h2 class="sectionTitle">Find a stay by what matters to you</h2>
        <ul class="tagList tagList--links">
          <?php foreach ($features as $term) : ?>
            <li><a class="tagList__item tagList__item--link" href="<?php echo esc_url(get_term_link($term)); ?>"><?php echo esc_html($term->name); ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </section>
  <?php endif; ?>

  <?php if ($latest->have_posts()) : ?>
    <section class="topLatest l-section">
      <div class="l-wrapper">
        <h2 class="sectionTitle">Latest from the road</h2>
        <div class="postGrid">
          <?php while ($latest->have_posts()) : $latest->the_post(); ?>
            <article class="postCard">
              <a class="postCard__link" href="<?php the_permalink(); ?>">
                <?php echo restful_japan_thumbnail_or_placeholder('a quiet scene from the trip', 'medium_large', 'card'); ?>
                <p class="postCard__meta"><?php echo esc_html(get_post_type_object(get_post_type())->labels->singular_name); ?> · <?php echo esc_html(get_the_date('j M Y')); ?></p>
                <h3 class="postCard__title"><?php the_title(); ?></h3>
              </a>
            </article>
          <?php endwhile; ?>
        </div>
      </div>
    </section>
    <?php wp_reset_postdata(); ?>
  <?php endif; ?>

  <?php if ($areas && !is_wp_error($areas)) : ?>
    <section class="topAreas l-section">
      <div class="l-wrapper">
        <h2 class="sectionTitle">By area</h2>
        <div class="areaTiles">
          <?php foreach ($areas as $term) : ?>
            <a class="areaTiles__tile" href="<?php echo esc_url(get_term_link($term)); ?>">
              <span class="areaTiles__name"><?php echo esc_html($term->name); ?></span>
              <span class="areaTiles__count"><?php echo esc_html($term->count); ?> articles</span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  <?php endif; ?>

  <section class="topPhilosophy l-section">
    <div class="l-wrapper">
      <p class="topPhilosophy__text">Better one hand filled with rest than both hands full of work.</p>
      <a class="topPhilosophy__link" href="<?php echo restful_japan_page_url('about'); ?>">How we travel</a>
    </div>
  </section>
</main>

<?php get_footer(); ?>
