<div class="banner">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/bar.png" alt="bar"class="photo" />
</div>

    <div class="sorts">
  <?php
$categories = get_categories(); // 获取所有分类
echo '<a href="/">首页</a>';
foreach ($categories as $category) {
    echo '<a href="' . get_category_link($category->term_id) . '">' . $category->name . '</a>';
}
?>
</div>
<div class="scroll">
    <p>2003-2010,这条线蔓延了7年。
    爱和写字是我最持久的两个动作。
    终于，我长成了你期望的样子，眼神淡定，笑容和煦。
    但还是执念于那些旧人旧事，不可自拔。
    我是如此的迷恋你，以至于看到一个眉眼像你的人就彻底沉溺了下去。
    这天空依旧清澈，只为你......</p>
</div>
    <hr />