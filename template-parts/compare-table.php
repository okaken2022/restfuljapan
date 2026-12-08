<?php
/**
 * 比較表（一覧ページ）。$args['posts'] に WP_Post 配列を渡す。
 */
if (!defined('ABSPATH')) {
    exit;
}
$ryokan_posts = isset($args['posts']) ? $args['posts'] : array();
if (empty($ryokan_posts)) {
    return;
}
$feature_names = function ($post_id) {
    $terms = get_the_terms($post_id, 'ryokan_feature');
    if (!$terms || is_wp_error($terms)) {
        return array();
    }
    return wp_list_pluck($terms, 'slug');
};
?>
<div class="compareTable">
  <table class="compareTable__table">
    <thead>
      <tr>
        <th data-sort="text">Ryokan</th>
        <th data-sort="text">From, per person, with dinner &amp; breakfast</th>
        <th>Private bath</th>
        <th>Tattoo</th>
        <th data-sort="text">From Tokyo</th>
        <th data-sort="num">Quiet</th>
        <th data-sort="num">Sleep</th>
        <th data-sort="num">Bath</th>
        <th data-sort="num">Food</th>
        <th data-sort="num">Ease</th>
        <th data-sort="num">Value</th>
        <th>Book</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($ryokan_posts as $item) : ?>
        <?php $slugs = $feature_names($item->ID); ?>
        <tr>
          <td class="compareTable__name">
            <a href="<?php echo esc_url(get_permalink($item)); ?>"><?php echo esc_html(get_the_title($item)); ?></a>
            <span class="compareTable__area"><?php echo esc_html(restful_japan_area_label($item->ID)); ?></span>
          </td>
          <td data-label="From"><?php echo esc_html(restful_japan_meta('rj_price_from', $item->ID)); ?></td>
          <td data-label="Private bath"><?php echo in_array('private-bath', $slugs, true) ? 'Yes' : '—'; ?></td>
          <td data-label="Tattoo"><?php echo in_array('tattoo-ok', $slugs, true) ? 'OK' : '—'; ?></td>
          <td data-label="From Tokyo"><?php echo esc_html(restful_japan_meta('rj_from_tokyo', $item->ID)); ?></td>
          <td class="compareTable__quiet" data-label="Quiet"><?php echo restful_japan_score_dots(restful_japan_meta('rj_quiet_score', $item->ID), 'vermilion'); ?></td>
          <?php foreach (array('sleep', 'bath', 'food', 'ease', 'value') as $axis) : ?>
            <td data-label="<?php echo esc_attr(ucfirst($axis)); ?>"><?php echo restful_japan_score_dots(restful_japan_meta('rj_score_' . $axis, $item->ID), 'moss'); ?></td>
          <?php endforeach; ?>
          <td class="compareTable__book">
            <?php if (restful_japan_meta('rj_booking_url', $item->ID)) : ?>
              <a class="button button--primary button--small" href="<?php echo esc_url(restful_japan_meta('rj_booking_url', $item->ID)); ?>" rel="nofollow sponsored noopener" target="_blank">Check</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p class="compareTable__note">Each review also lists Rakuten Travel.</p>
</div>
