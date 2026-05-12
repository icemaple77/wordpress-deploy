<?php get_header(); ?>

<main>

<h2 class="article-title">页面不存在</h2>

<?php

if (have_posts()) :

    while (have_posts()) :

        the_post();

        get_template_part('parts/content');

    endwhile;

else :

    echo '<p>暂无内容。</p>';

endif;

?>

</main>

<?php get_footer(); ?>
