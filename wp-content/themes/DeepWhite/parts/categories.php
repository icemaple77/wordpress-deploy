<div class="sorts">
  <?php
    $categories = get_categories(); // 获取所有分类
    echo '<a href="' . esc_url(home_url('/')) . '">首页</a>';
    foreach ($categories as $category) {
        echo '<a href="' . esc_url(get_category_link($category->term_id)) . '">' . esc_html($category->name) . '</a>';
    }
  ?>
</div>