<?php get_header(); ?>

<main>

<?php

if (have_posts()) :

    while (have_posts()) :

        the_post();

        get_template_part('parts/content');

        if (comments_open() || get_comments_number()) {
            comments_template();
        }

    endwhile;

endif;

?>

<div class="post-navigation">

    <div class="prev-post">
        <?php previous_post_link(); ?>
    </div>

    <div class="next-post">
        <?php next_post_link(); ?>
    </div>

</div>

</main>

<?php get_footer(); ?>
