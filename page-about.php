<?php
/**
 * About ページ（slug: about）
 */
get_header();
?>

<main class="about">
  <div class="l-wrapper l-wrapper--narrow">
    <p class="about__eyebrow">About</p>
    <h1 class="about__title">A quieter way to travel Japan</h1>
    <p class="about__lead">Restful Japan is a small, independent guide to resting well in Japan: ryokan, onsen towns, and slow journeys, visited in person and measured honestly.</p>

    <section class="about__section">
      <h2 class="sectionTitle">Three promises</h2>
      <ol class="steps">
        <li class="steps__item"><span class="steps__num">1</span><div class="steps__body"><h3 class="steps__title">We go first</h3><p class="steps__text">Every stay we score was visited and paid for by us. Researched guides are labelled as such until we have been.</p></div></li>
        <li class="steps__item"><span class="steps__num">2</span><div class="steps__body"><h3 class="steps__title">We measure</h3><p class="steps__text">Train times, real costs, check-in minutes, noise at night — the details that decide whether a trip actually rests you.</p></div></li>
        <li class="steps__item"><span class="steps__num">3</span><div class="steps__body"><h3 class="steps__title">We say the limits</h3><p class="steps__text">Japanese-only booking, no private bath, thin walls: limitations are marked, not hidden.</p></div></li>
      </ol>
    </section>

    <section class="about__section">
      <h2 class="sectionTitle">How the Quiet Score works</h2>
      <p>Each stay is scored on six things: Sleep, Bath, Food, Ease, Quiet, and Value. The Quiet Score is the headline: how quiet the stay felt, from the street outside to the corridor at midnight. A 5 means we heard almost nothing but water and wind.</p>
    </section>

    <section class="about__section">
      <h2 class="sectionTitle">Who writes this</h2>
      <p>Restful Japan is written by a Japanese couple who travel slowly, a few trips a year, and write down what the brochures leave out. Better one hand filled with rest than both hands full of work.</p>
      <div class="entryContent">
        <?php while (have_posts()) : the_post(); ?>
          <?php the_content(); ?>
        <?php endwhile; ?>
      </div>
    </section>
  </div>
</main>

<?php get_footer(); ?>
