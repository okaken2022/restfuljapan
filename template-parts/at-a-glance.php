<?php
/**
 * AT A GLANCE カード（宿レビュー冒頭）
 */
if (!defined('ABSPATH')) {
    exit;
}
$features = get_the_terms(get_the_ID(), 'ryokan_feature');
$limitations = array_filter(array_map('trim', explode(',', restful_japan_meta('rj_limitations'))));
$checked = restful_japan_meta('rj_price_checked');
?>
<section class="atGlance" aria-label="At a glance">
  <p class="atGlance__eyebrow">At a glance</p>
  <div class="atGlance__grid">
    <div class="atGlance__facts">
      <h2 class="atGlance__name">
        <?php the_title(); ?>
        <?php if (restful_japan_meta('rj_name_ja')) : ?>
          <span class="atGlance__nameJa"><?php echo esc_html(restful_japan_meta('rj_name_ja')); ?></span>
        <?php endif; ?>
      </h2>
      <dl class="atGlance__list">
        <?php if (restful_japan_area_label()) : ?>
          <div class="atGlance__row"><dt>Area</dt><dd><?php echo esc_html(restful_japan_area_label()); ?></dd></div>
        <?php endif; ?>
        <?php if (restful_japan_meta('rj_station')) : ?>
          <div class="atGlance__row"><dt>Nearest station</dt><dd><?php echo esc_html(restful_japan_meta('rj_station')); ?></dd></div>
        <?php endif; ?>
        <?php if (restful_japan_meta('rj_price_from')) : ?>
          <div class="atGlance__row">
            <dt>Price</dt>
            <dd>From <?php echo esc_html(restful_japan_meta('rj_price_from')); ?> per person, with dinner &amp; breakfast
              <?php if ($checked) : ?>
                <span class="atGlance__checked">Price checked <?php echo esc_html(date_i18n('j M Y', strtotime($checked))); ?></span>
              <?php endif; ?>
            </dd>
          </div>
        <?php endif; ?>
      </dl>
      <?php if (($features && !is_wp_error($features)) || !empty($limitations)) : ?>
        <ul class="tagList">
          <?php if ($features && !is_wp_error($features)) : ?>
            <?php foreach ($features as $term) : ?>
              <li class="tagList__item"><?php echo esc_html($term->name); ?></li>
            <?php endforeach; ?>
          <?php endif; ?>
          <?php foreach ($limitations as $limitation) : ?>
            <li class="tagList__item tagList__item--limitation"><span aria-hidden="true">⊖</span> Limitation: <?php echo esc_html($limitation); ?></li>
          <?php endforeach; ?>
        </ul>
        <?php if (!empty($limitations)) : ?>
          <p class="tagList__note">⊖ Dashed tags are limitations. See “Who it suits” below.</p>
        <?php endif; ?>
      <?php endif; ?>
    </div>
    <div class="atGlance__scores">
      <div class="quietScore">
        <p class="quietScore__label">Quiet Score <span class="quietScore__seal" aria-hidden="true">静</span></p>
        <?php echo restful_japan_score_dots(restful_japan_meta('rj_quiet_score'), 'vermilion'); ?>
        <?php if (restful_japan_meta('rj_quiet_note')) : ?>
          <p class="quietScore__note"><?php echo esc_html(restful_japan_meta('rj_quiet_note')); ?></p>
        <?php endif; ?>
      </div>
      <ul class="scoreList">
        <?php foreach (restful_japan_score_fields() as $key => $label) : ?>
          <li class="scoreList__item">
            <span class="scoreList__label"><?php echo esc_html($label); ?></span>
            <?php echo restful_japan_score_dots(restful_japan_meta('rj_score_' . $key), 'moss'); ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
  <div class="atGlance__booking">
    <?php if (restful_japan_meta('rj_booking_url')) : ?>
      <a class="button button--primary" href="<?php echo esc_url(restful_japan_meta('rj_booking_url')); ?>" rel="nofollow sponsored noopener" target="_blank">Check availability on Booking.com</a>
    <?php endif; ?>
    <?php if (restful_japan_meta('rj_rakuten_url')) : ?>
      <a class="button button--outline" href="<?php echo esc_url(restful_japan_meta('rj_rakuten_url')); ?>" rel="nofollow sponsored noopener" target="_blank">Compare on Rakuten Travel</a>
    <?php endif; ?>
    <p class="disclosure">Affiliate link. Prices and availability change, so always check on the partner site before booking.</p>
  </div>
</section>
