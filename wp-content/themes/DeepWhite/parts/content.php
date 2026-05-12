<article <?php post_class(); ?>>
    <div class="article-header">
        <a href="<?php echo esc_url(get_permalink()); ?>">
            <?php the_title("<h2 class='article-title'>", "</h2>");?>
        </a>
        <div class="article-date"><?php echo get_the_date();?></div>
    </div>
    <div class="post-content">
        <?php the_content();?>
    </div>
    <?php
// Display post tags
display_index_post_tags();
?>
    <div class='divid'>+</div>
</article>