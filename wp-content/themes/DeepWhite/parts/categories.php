<div class="sorts">
  <?php
    $categories = get_categories(); // 获取所有分类
    echo '<a href="/">首页</a>';
    foreach ($categories as $category) {
        echo '<a href="' . get_category_link($category->term_id) . '">' . $category->name . '</a>';
    }
  ?>
</div>