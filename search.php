<?php get_header(); ?>

<main>
  <h1>Search results for "<?php echo get_search_query(); ?>"</h1>

  <?php while (have_posts()) : the_post(); ?>
    <?php get_template_part('templates/content/excerpt'); ?>
  <?php endwhile; ?>
</main>

<?php get_footer(); ?>
