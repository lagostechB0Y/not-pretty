<?php
get_header();
?>

<main>
    <?php if (have_posts()): ?>
        <?php while (have_posts()): the_post(); ?>
            <?php get_template_part('templates/content/excerpt'); ?>
        <?php endwhile; ?>
        <nav class="pagination">
            <?php
            echo paginate_links([
                'prev_text' => __('« Previous'),
                'next_text' => __('Next »'),
            ]);
            ?>
        </nav>
    <?php else : ?>
        <p>No content found.</p>
    <?php endif; ?>
</main>

<?php
get_footer();