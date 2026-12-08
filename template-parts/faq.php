<?php
/**
 * FAQ（details/summary、JSなし）
 */
if (!defined('ABSPATH')) {
    exit;
}
$rows = restful_japan_meta_rows('rj_faq');
if (empty($rows)) {
    return;
}
?>
<section class="faq" aria-label="Frequently asked questions">
  <h2 class="faq__heading">Questions</h2>
  <?php foreach ($rows as $row) : ?>
    <details class="faq__item">
      <summary class="faq__question"><?php echo esc_html($row['q']); ?></summary>
      <div class="faq__answer"><?php echo wpautop(esc_html($row['a'])); ?></div>
    </details>
  <?php endforeach; ?>
</section>
