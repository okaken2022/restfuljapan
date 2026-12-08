<?php
/**
 * 宿レビュー一覧（Cards / Compare table 切替）
 */
get_header();

$features = get_terms(array('taxonomy' => 'ryokan_feature', 'hide_empty' => false));
$ryokan_posts = array();
if (have_posts()) {
    while (have_posts()) {
        the_post();
        $ryokan_posts[] = get_post();
    }
}
?>

<main class="archive">
  <div class="l-wrapper">
    <header class="archive__head">
      <h1 class="archive__title">Ryokan &amp; Onsen</h1>
      <p class="archive__lead">Every stay below was visited in person. Scores are ours, prices are checked on the date shown.</p>
    </header>

    <?php if ($features && !is_wp_error($features)) : ?>
      <ul class="filterPills" aria-label="Filter by feature">
        <li><a class="filterPills__item is-active" href="<?php echo esc_url(get_post_type_archive_link('ryokan')); ?>">All</a></li>
        <?php foreach ($features as $term) : ?>
          <li><a class="filterPills__item" href="<?php echo esc_url(get_term_link($term)); ?>"><?php echo esc_html($term->name); ?></a></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <p class="archive__count"><?php echo esc_html(count($ryokan_posts)); ?> stays</p>

    <div class="viewToggle" role="group" aria-label="View">
      <button type="button" class="viewToggle__button is-active" data-view="cards">Cards</button>
      <button type="button" class="viewToggle__button" data-view="table">Compare table</button>
    </div>

    <div class="archive__cards" data-view-panel="cards">
      <div class="postGrid postGrid--twoCol">
        <?php rewind_posts(); ?>
        <?php while (have_posts()) : ?>
          <?php the_post(); ?>
          <?php get_template_part('template-parts/ryokan-card'); ?>
        <?php endwhile; ?>
      </div>
    </div>

    <div class="archive__table" data-view-panel="table" hidden>
      <?php get_template_part('template-parts/compare-table', null, array('posts' => $ryokan_posts)); ?>
    </div>

    <?php the_posts_pagination(); ?>
  </div>
</main>

<?php get_footer(); ?>
