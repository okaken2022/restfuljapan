<?php
/**
 * 著者ボックス
 */
if (!defined('ABSPATH')) {
    exit;
}
?>
<aside class="authorBox">
  <div class="authorBox__avatar" aria-hidden="true"></div>
  <div class="authorBox__body">
    <p class="authorBox__name">Written by <?php the_author(); ?></p>
    <p class="authorBox__bio"><?php echo esc_html(get_the_author_meta('description')); ?></p>
    <p class="authorBox__note">Every stay on this site was visited and paid for by us, unless stated otherwise.</p>
  </div>
</aside>
