<?php get_header();?>
<main>
    <?php get_sidebar();?>
    <div class="side">
        <?php get_template_part('template-parts/banner');?>

        <div>
        <header class="page-header">
<h1 class="page-title">
    <?php
echo '关于 【 ';
echo esc_html(get_search_query()); //输出您所搜索的文字
echo ' 】 的搜索结果';
?>
</h1>
</header>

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
    'mid_size' => 2, //当前页码数的 两边 显示几个页码。
    'prev_text' => 'Prev', //上一页
    'next_text' => 'Next', //下一页
));
?></div>
        </div>
        <div class="sorts phoenix">
            <a href="http://www.chenyun.org"><img src="<?php echo get_template_directory_uri(); ?>/assets/byphoenix.jpg"
                    width="70" height="17" border="0" /></a>
        </div>
    </div>
</main>
</div>
<?php
get_footer();
?>



