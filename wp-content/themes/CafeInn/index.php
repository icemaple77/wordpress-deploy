<?php get_header(); ?>
<main>
    <?php get_sidebar(); ?>
    <div class='line'></div>
    <div class="mainside">
        <?php get_template_part('template-parts/banner'); ?>

        <div>
            <?php
            while (have_posts()) {
                the_post();
                get_template_part('template-parts/content');
            }
            ?>
            <div class="text-center">
                <?php
                // 添加分页
                the_posts_pagination(array(
                    'mid_size'  => 2, // 当前页码数的两边显示几个页码。
                    'prev_text' => 'Prev', // 上一页
                    'next_text' => 'Next', // 下一页
                ));
                ?>
            </div>
        </div>
        <div class="sorts phoenix">
            <a href="http://www.chenyun.org">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/byphoenix.jpg" alt="byphoenix" width="70" height="17" border="0" />
            </a>
        </div>
    </div>
</main>
<?php get_footer(); ?>
