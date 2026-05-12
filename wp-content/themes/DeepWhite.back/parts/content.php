<article>

    <div class="article-header">

        <a href="<?php the_permalink(); ?>">
            <?php the_title("<h2 class='article-title'>", "</h2>"); ?>
        </a>

        <div class="article-date">
            <?php echo get_the_date(); ?>
        </div>

    </div>

    <?php if (has_post_thumbnail()) : ?>

        <div class="post-thumbnail">
            <?php the_post_thumbnail('large'); ?>
        </div>

    <?php endif; ?>

    <div class="post-content">
        <?php the_content(); ?>
    </div>

    <?php deepwhite_post_tags(); ?>

    <div class="divid"></div>

</article>
