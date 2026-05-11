<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>且听风吟</title>
    <link rel="icon" href="<?php echo get_template_directory_uri(); ?>/favicon.ico" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link href="<?php echo get_template_directory_uri(); ?>/style.css" rel="stylesheet" type="text/css" />
    <link href="https://fonts.googleapis.com/css?family=LCD+Solid" rel="stylesheet">

    <?php wp_head();?>
</head>

<body>
    <div class="container text-center">
    <div class="banner">
    <img src="<?php echo get_template_directory_uri(); ?>/assets/img/banner.jpg" alt="bar"class="photo" />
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