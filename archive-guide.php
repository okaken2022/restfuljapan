<?php
/**
 * 実用ガイド一覧
 */
get_header();
?>

<main class="archive">
  <div class="l-wrapper l-wrapper--narrow">
    <header class="archive__head">
      <h1 class="archive__title">Practical</h1>
      <p class="archive__lead">The worries first-time visitors actually have — booking, onsen etiquette, luggage, money — answered plainly.</p>
    </header>

    <ol class="guideList">
      <?php $n = 0; ?>
      <?php while (have_posts()) : the_post(); $n++; ?>
        <li class="guideList__item">
          <a class="guideList__link" href="<?php the_permalink(); ?>">
            <span class="guideList__num"><?php echo esc_html(str_pad((string) $n, 2, '0', STR_PAD_LEFT)); ?></span>
            <span class="guideList__body">
              <span class="guideList__title"><?php the_title(); ?></span>
              <span class="guideList__meta">Updated <?php echo esc_html(get_the_modified_date('M Y')); ?></span>
              <span class="guideList__excerpt"><?php echo esc_html(get_the_excerpt()); ?></span>
            </span>
          </a>
        </li>
      <?php endwhile; ?>
    </ol>

    <aside class="guideBanner">
      <h2 class="guideBanner__title">One more thing before you rest</h2>
      <p class="guideBanner__text">Start with how to book a ryokan when the website is Japanese-only.</p>
      <a class="button button--primary" href="<?php echo esc_url(get_post_type_archive_link('guide')); ?>">Read the guides</a>
    </aside>

    <?php the_posts_pagination(); ?>
  </div>
</main>

<?php get_footer(); ?>
