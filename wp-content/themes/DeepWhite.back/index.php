<?php get_header(); ?>

<main>

<?php get_template_part('parts/categories'); ?>

<?php

if (have_posts()) :

    while (have_posts()) :

        the_post();

        get_template_part('parts/content');

    endwhile;

else :

    echo '<p>No posts found.</p>';

endif;

?>

<?php get_template_part('parts/pages'); ?>

</main>

<?php get_footer(); ?>
