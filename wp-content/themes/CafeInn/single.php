<?php get_header();?>
<main>
    <?php get_sidebar();?>
    <div class="side">
        <?php get_template_part('template-parts/banner');?>

        <div class="silde">
            <?php
while (have_posts()) {
    the_post();

    get_template_part('template-parts/content');
}
?>
            <?php
wp_list_comments(
    array(
        'callback' => 'custom_comment',
    )
);
?>
            <?php
//显示文章评论
comments_template();
?>

            <?php
// 添加分页
the_post_navigation(
    array(
        'prev_text' => '<div class="nav-item align-left">Prev：%title</div>',
        'next_text' => '<div class="nav-item align-right">Next：%title</div>',
        'screen_reader_text' => '', // 移除屏幕阅读器文本
    )
);

?>
        </div>
        <div class="phoenix">
            <a href="https://www.chenyun.org"><img src="<?php echo get_template_directory_uri(); ?>/assets/byphoenix.jpg" alt="byphoenix"
                    width="70" height="17" border="0" /></a>
        </div>
    </div>
</main>
</div>
<?php get_footer();?>
