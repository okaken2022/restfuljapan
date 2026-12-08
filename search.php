<?php
/**
 * 検索結果
 */
get_header();
?>

<main class="archive">
  <div class="l-wrapper l-wrapper--narrow">
    <header class="archive__head">
      <h1 class="archive__title">Search</h1>
      <form class="searchForm" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
        <input class="searchForm__input" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="private bath" aria-label="Search">
        <button class="button button--primary" type="submit">Search</button>
      </form>
    </header>

    <?php if (have_posts()) : ?>
      <p class="archive__count"><?php echo esc_html($wp_query->found_posts); ?> results for “<?php echo esc_html(get_search_query()); ?>”</p>
      <div class="searchResults">
        <?php while (have_posts()) : the_post(); ?>
          <article class="searchResults__item">
            <p class="searchResults__type"><?php echo esc_html(get_post_type_object(get_post_type())->labels->singular_name); ?></p>
            <h2 class="searchResults__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <p class="searchResults__excerpt"><?php echo esc_html(get_the_excerpt()); ?></p>
          </article>
        <?php endwhile; ?>
      </div>
      <?php the_posts_pagination(); ?>
    <?php else : ?>
      <p class="archive__lead">Nothing matched that search. Try instead:</p>
      <ul class="tagList tagList--links">
        <li><a class="tagList__item tagList__item--link" href="<?php echo esc_url(get_post_type_archive_link('ryokan')); ?>">Quiet stays</a></li>
        <li><a class="tagList__item tagList__item--link" href="<?php echo esc_url(get_post_type_archive_link('trip')); ?>">Small trips</a></li>
        <li><a class="tagList__item tagList__item--link" href="<?php echo esc_url(get_post_type_archive_link('guide')); ?>">Practical guides</a></li>
      </ul>
    <?php endif; ?>
  </div>
</main>

<?php get_footer(); ?>
