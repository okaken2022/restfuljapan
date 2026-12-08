<?php get_header(); ?>

<main class="notFound">
  <div class="l-wrapper l-wrapper--narrow">
    <p class="notFound__vertical" aria-hidden="true">道に迷ったら</p>
    <h1 class="notFound__title">This page has wandered off.</h1>
    <p class="notFound__lead">The page you are looking for may have moved, or the address may have a small mistake.</p>
    <form class="searchForm" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
      <input class="searchForm__input" type="search" name="s" placeholder="private bath" aria-label="Search">
      <button class="button button--primary" type="submit">Search</button>
    </form>
    <p class="notFound__links">
      <a href="<?php echo esc_url(get_post_type_archive_link('ryokan')); ?>">Quiet stays</a> ·
      <a href="<?php echo esc_url(get_post_type_archive_link('trip')); ?>">Small trips</a> ·
      <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
    </p>
  </div>
</main>

<?php get_footer(); ?>
