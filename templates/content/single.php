<article>
  <h1><?php the_title(); ?></h1>

  <div class="post-meta">
    <span class="post-date">🗓️ <?php echo get_the_date('F j, Y'); ?></span>
    <span class="post-author">by <?php the_author(); ?></span>
  </div>

  <?php the_content(); ?>

  <nav class="post-pagination">
    <div class="prev">
      <?php previous_post_link('%link', '« Previous'); ?>
    </div>
    <div class="next">
      <?php next_post_link('%link', 'Next »'); ?>
    </div>
  </nav>
</article>
