<article>
  <h2>
    <a href="<?php the_permalink(); ?>">
      <?php the_title(); ?>
    </a>
  </h2>

  <div class="post-meta">
    <span class="post-date">🗓️ <?php echo get_the_date('F j, Y'); ?></span>
    <span class="post-author">by <?php the_author(); ?></span>
  </div>

  <p>
    <?php echo wp_trim_words(get_the_excerpt(), 30); ?>
  </p>
</article>
