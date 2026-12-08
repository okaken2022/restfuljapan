<?php
/**
 * 宿レビュー詳細
 */
get_header();
?>

<main class="single">
  <div class="l-wrapper l-wrapper--narrow">
    <?php while (have_posts()) : the_post(); ?>
      <nav class="breadcrumb" aria-label="Breadcrumb">
        <a href="<?php echo esc_url(home_url('/')); ?>">Home</a> /
        <a href="<?php echo esc_url(get_post_type_archive_link('ryokan')); ?>">Ryokan &amp; Onsen</a>
        <?php if (restful_japan_area_label()) : ?> / <?php echo esc_html(restful_japan_area_label()); ?><?php endif; ?>
      </nav>

      <h1 class="single__title"><?php the_title(); ?></h1>
      <p class="single__meta">
        By <?php the_author(); ?>
        <?php if (restful_japan_meta('rj_stayed')) : ?> · Stayed <?php echo esc_html(restful_japan_meta('rj_stayed')); ?><?php endif; ?>
        · Updated <?php echo esc_html(get_the_modified_date('j M Y')); ?>
      </p>
      <?php echo restful_japan_disclosure(); ?>

      <div class="photoMosaic">
        <div class="photoMosaic__main"><?php echo restful_japan_thumbnail_or_placeholder('the room at dusk', 'large', 'wide'); ?></div>
        <div class="photoMosaic__sub"><?php echo restful_japan_photo_placeholder('the open-air bath', 'card'); ?></div>
        <div class="photoMosaic__sub"><?php echo restful_japan_photo_placeholder('dinner, served in the room', 'card'); ?></div>
      </div>

      <?php get_template_part('template-parts/at-a-glance'); ?>

      <?php
      $parsed = restful_japan_toc_and_content(apply_filters('the_content', get_the_content()));
      if (!empty($parsed['toc'])) :
      ?>
        <nav class="toc" aria-label="On this page">
          <p class="toc__label">On this page</p>
          <ul class="toc__list">
            <?php foreach ($parsed['toc'] as $item) : ?>
              <li><a class="toc__link" href="#<?php echo esc_attr($item['id']); ?>"><?php echo esc_html($item['label']); ?></a></li>
            <?php endforeach; ?>
          </ul>
        </nav>
      <?php endif; ?>

      <div class="entryContent">
        <?php echo $parsed['content']; ?>
      </div>

      <section class="bookBox">
        <h2 class="bookBox__title">Book this stay</h2>
        <?php if (restful_japan_meta('rj_price_from')) : ?>
          <p class="bookBox__price">From <?php echo esc_html(restful_japan_meta('rj_price_from')); ?> per person, with dinner &amp; breakfast</p>
        <?php endif; ?>
        <p class="bookBox__quiet">Quiet Score <?php echo esc_html(restful_japan_meta('rj_quiet_score')); ?>/5</p>
        <div class="bookBox__buttons">
          <?php if (restful_japan_meta('rj_booking_url')) : ?>
            <a class="button button--primary" href="<?php echo esc_url(restful_japan_meta('rj_booking_url')); ?>" rel="nofollow sponsored noopener" target="_blank">Check availability on Booking.com</a>
          <?php endif; ?>
          <?php if (restful_japan_meta('rj_rakuten_url')) : ?>
            <a class="button button--outline" href="<?php echo esc_url(restful_japan_meta('rj_rakuten_url')); ?>" rel="nofollow sponsored noopener" target="_blank">Compare on Rakuten Travel</a>
          <?php endif; ?>
        </div>
        <?php echo restful_japan_disclosure(); ?>
      </section>

      <?php get_template_part('template-parts/faq'); ?>
      <?php get_template_part('template-parts/author-box'); ?>

      <?php
      $related = new WP_Query(array(
          'post_type'      => 'ryokan',
          'posts_per_page' => 3,
          'post__not_in'   => array(get_the_ID()),
          'post_status'    => 'publish',
      ));
      if ($related->have_posts()) :
      ?>
        <section class="related">
          <h2 class="sectionTitle">More quiet stays</h2>
          <div class="postGrid">
            <?php while ($related->have_posts()) : $related->the_post(); ?>
              <?php get_template_part('template-parts/ryokan-card'); ?>
            <?php endwhile; ?>
          </div>
        </section>
        <?php wp_reset_postdata(); ?>
      <?php endif; ?>

      <div class="stickyCta">
        <span class="stickyCta__price">from <?php echo esc_html(restful_japan_meta('rj_price_from')); ?> per person</span>
        <span class="stickyCta__quiet">Quiet <?php echo esc_html(restful_japan_meta('rj_quiet_score')); ?>/5</span>
        <?php if (restful_japan_meta('rj_booking_url')) : ?>
          <a class="button button--primary button--small" href="<?php echo esc_url(restful_japan_meta('rj_booking_url')); ?>" rel="nofollow sponsored noopener" target="_blank">Check availability</a>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  </div>
</main>

<?php get_footer(); ?>
