<footer class="footer">
  <div class="footer__inner l-wrapper">
    <div class="footer__col footer__col--brand">
      <p class="footer__logo">
        <?php get_template_part('template-parts/logo-mark'); ?>
        <span><?php bloginfo('name'); ?></span>
      </p>
      <p class="footer__desc">Quiet places to rest in Japan — ryokan, onsen towns, and slow journeys, visited in person.</p>
    </div>
    <nav class="footer__col" aria-label="Explore">
      <h2 class="footer__heading">Explore</h2>
      <ul class="footer__menu">
        <?php foreach (restful_japan_nav_items() as $item) : ?>
          <li class="footer__menuItem">
            <a href="<?php echo restful_japan_page_url($item['slug']); ?>" class="footer__menuLink"><?php echo esc_html($item['label']); ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <div class="footer__col">
      <h2 class="footer__heading">Affiliate disclosure</h2>
      <p class="footer__desc">Some links on this site are affiliate links. If you book through them, we may earn a commission at no extra cost to you. Prices are checked on the date shown and can change.</p>
      <p class="footer__desc">
        <a href="<?php echo restful_japan_page_url('privacy-policy'); ?>" class="footer__menuLink">Privacy Policy</a>
      </p>
    </div>
  </div>
  <p class="footer__copyright l-wrapper">
    <small>&copy; <?php echo esc_html(wp_date('Y')); ?> <?php bloginfo('name'); ?></small>
  </p>
</footer>

<a href="#" class="pageTop" aria-label="Back to top"></a>

<?php wp_footer(); ?>
</body>
</html>
