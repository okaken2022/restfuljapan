<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="header">
  <div class="header__inner l-wrapper">
    <?php $restful_japan_logo_tag = is_front_page() ? 'h1' : 'p'; ?>
    <<?php echo $restful_japan_logo_tag; ?> class="header__logo">
      <a href="<?php echo esc_url(home_url('/')); ?>" class="header__logoLink">
        <?php get_template_part('template-parts/logo-mark'); ?>
        <span class="header__logoText"><?php bloginfo('name'); ?></span>
      </a>
    </<?php echo $restful_japan_logo_tag; ?>>

    <button class="header__toggle" type="button" aria-controls="global-nav" aria-expanded="false" aria-label="Open menu">
      <span class="header__toggleLine"></span>
      <span class="header__toggleLine"></span>
      <span class="header__toggleLine"></span>
    </button>

    <nav class="header__nav" id="global-nav" aria-label="Global navigation">
      <ul class="header__navList">
        <?php foreach (restful_japan_nav_items() as $item) : ?>
          <li class="header__navItem">
            <a
              href="<?php echo restful_japan_page_url($item['slug']); ?>"
              class="header__navLink<?php echo restful_japan_is_current($item['slug']) ? ' header__navLink--current' : ''; ?>"
              <?php echo restful_japan_is_current($item['slug']) ? 'aria-current="page"' : ''; ?>
            ><?php echo esc_html($item['label']); ?></a>
          </li>
        <?php endforeach; ?>
        <li class="header__navItem header__navItem--lang">
          <?php if (function_exists('pll_the_languages')) : ?>
            <?php pll_the_languages(array('show_flags' => 0, 'show_names' => 1, 'hide_current' => 0)); ?>
          <?php else : ?>
            <span class="header__lang" aria-current="true">EN</span>
          <?php endif; ?>
        </li>
      </ul>
    </nav>
  </div>
</header>
