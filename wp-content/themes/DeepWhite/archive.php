<?php
get_header();
?>
<main>
    <?php get_template_part('parts/categories'); ?>
    <?php
    if (have_posts()) {
        while (have_posts()) {
            the_post();
            get_template_part('parts/content');
        }
    } else {
        ?>
        <p>No posts found.</p>
        <?php
    }
    ?>
    <?php get_template_part('parts/pages');?>
</main>

<?php
get_footer();
