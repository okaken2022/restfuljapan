<?php
/**
 * 宿カード（一覧・関連記事用）
 */
if (!defined('ABSPATH')) {
    exit;
}
$features = get_the_terms(get_the_ID(), 'ryokan_feature');
?>
<article class="ryokanCard">
  <a class="ryokanCard__link" href="<?php the_permalink(); ?>">
    <div class="ryokanCard__photo">
      <?php echo restful_japan_thumbnail_or_placeholder('the ryokan at dusk', 'medium_large', 'card'); ?>
    </div>
    <div class="ryokanCard__body">
      <?php if (restful_japan_area_label()) : ?>
        <p class="ryokanCard__area"><?php echo esc_html(restful_japan_area_label()); ?></p>
      <?php endif; ?>
      <h3 class="ryokanCard__title"><?php the_title(); ?></h3>
      <?php if ($features && !is_wp_error($features)) : ?>
        <ul class="tagList tagList--small">
          <?php foreach (array_slice($features, 0, 2) as $term) : ?>
            <li class="tagList__item"><?php echo esc_html($term->name); ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <p class="ryokanCard__scores">
        Quiet <?php echo esc_html(restful_japan_meta('rj_quiet_score')); ?>
        · Sleep <?php echo esc_html(restful_japan_meta('rj_score_sleep')); ?>
        · Bath <?php echo esc_html(restful_japan_meta('rj_score_bath')); ?>
        · Food <?php echo esc_html(restful_japan_meta('rj_score_food')); ?>
        · Ease <?php echo esc_html(restful_japan_meta('rj_score_ease')); ?>
        · Value <?php echo esc_html(restful_japan_meta('rj_score_value')); ?>
      </p>
      <?php if (restful_japan_meta('rj_price_from')) : ?>
        <p class="ryokanCard__price">from <?php echo esc_html(restful_japan_meta('rj_price_from')); ?> per person, with dinner &amp; breakfast</p>
      <?php endif; ?>
    </div>
  </a>
</article>
