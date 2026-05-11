<article class="art">
    <div class="content">
        <a href="<?php echo get_permalink(); ?>">
            <?php the_title("<div class='title'>", "</div>");?>
        </a>
    </div>
    <div class='text-center'>
        <!-- 显示文章作者 -->
        <span class='mx-3'>作者: <a
                href="<?php echo get_author_posts_url(get_the_author_meta('ID')) ?>"><?php the_author();?></a></span>
        <!-- 显示文章发布时间 -->
        <span class='mx-3'>日期: <?php echo get_the_time('Y-m-d G:i:s'); ?></span>
        <span class='mx-3'>浏览: <?php echo get_post_views($post->ID); ?></span>
    </div>
    <?php the_content();?>
    <div class='divid'>+</div>
</article>
