<?php
function custom_cache_control_header() {
    header("Cache-Control: max-age=180"); // 设置缓存有效期为1小时
}
add_action('send_headers', 'custom_cache_control_header');

//注册导航栏菜单
register_nav_menus(array(
    'PrimaryMenu' => '导航', //左边是别名,右边是后台菜单界面显示的名字
    'friendlinks' => '友情链接',
    'footer_nav' => '页脚导航'));
add_theme_support('nav_menus');

// 自定义侧边栏
register_sidebar(
    array(
        'name' => '侧边栏', //侧边栏名称
        'id' => 'custom-side-bar', //侧边栏ID
        'description' => '这里是侧边栏的描述', //侧边栏描述
        'before_widget' => '<div class="widget-content">', //侧边栏前面的代码
        'after_widget' => "</div>", //侧边栏后面的代码
        'before_title' => '<h3 class="widget-title">', //侧边栏标题的前面的代码
        'after_title' => '</h3>', //侧边栏标题的后面的代码
    )
);
function custom_comment($comment, $args, $depth)
{
    $GLOBALS['comment'] = $comment;?>

<li class="comment clearfix">
    <div class="gravatar">
        <?php echo get_avatar($comment, '48'); ?>
    </div>
    <div class="comment_content">
        <div class="comment_author">
            <a href="<?php echo get_comment_author_link(); ?>"><?php echo get_comment_author(); ?></a>
        </div>
        <div class="comment_text">
            <?php comment_text();?>
        </div>
        <div class="comment_time">
            <?php echo get_comment_time('Y-m-d H:i'); ?>
        </div>
    </div>
</li>
<?php
}
// 获取文章的阅读次数
function get_post_views($post_id)
{

    $count_key = 'views';
    $count = get_post_meta($post_id, $count_key, true);

    if ($count == '') {
        delete_post_meta($post_id, $count_key);
        add_post_meta($post_id, $count_key, '0');
        $count = '0';
    }

    echo number_format_i18n($count);

}
// 在WordPress首页被访问时更新访问量
function update_site_visits()
{
    global $wpdb;

    // 更新visits字段的值加1
    $table_name = $wpdb->prefix . 'site_visits';

    // 检查表是否存在
    if ($wpdb->get_var("SHOW TABLES LIKE '$table_name'") != $table_name) {
        return;
    }

    $wpdb->query("UPDATE $table_name SET visits = visits + 1 WHERE id = 1");
}

// 添加钩子，在首页加载时触发更新访问量函数
add_action('wp', 'update_site_visits');

// 显示总访问量
function display_site_visits()
{
    global $wpdb;

    // 获取visits字段的值
    $table_name = $wpdb->prefix . 'site_visits';
    $visits = $wpdb->get_var("SELECT visits FROM $table_name WHERE id = 1");

    // 显示总访问量
    echo '<span class="visits">' . $visits . '</span>';
}

// 自定义函数，用于在首页展示循环播放的图片
function display_image_loop()
{
    $args = array(
        'post_type' => 'attachment',
        'post_mime_type' => 'image',
        'post_status' => 'inherit',
        'posts_per_page' => -1,
    );
    $attachments = get_posts($args);

    if ($attachments) {
        $image_count = count($attachments);
        $image_index = 0;
        $html = '<div style="width: 200px; height: 200px; overflow: hidden;">';
        $html .= '<img id="loop-image" src="' . wp_get_attachment_url($attachments[$image_index]->ID) . '" alt="" style="width: 100%; height: 100%; object-fit: cover;">';
        $html .= '</div>';

        echo $html;
        ?>
        <script type="text/javascript">
            var imageIndex = <?php echo $image_index; ?>;
            var imageCount = <?php echo $image_count; ?>;
            var imageUrlArray = [<?php
$image_urls = array();
        foreach ($attachments as $attachment) {
            $image_urls[] = esc_url(wp_get_attachment_url($attachment->ID));
        }
        echo "'" . implode("', '", $image_urls) . "'";
        ?>];

            function changeImage() {
                imageIndex = (imageIndex + 1) % imageCount;
                var img = document.getElementById('loop-image');
                img.src = imageUrlArray[imageIndex];
            }

            setInterval(changeImage, 3000);
        </script>
    <?php
}
}

function custom_category_template($template)
{
    if (is_category()) {
        $new_template = locate_template(array('category.php'));
        if (!empty($new_template)) {
            return $new_template;
        }
    }
    return $template;
}
add_filter('category_template', 'custom_category_template');

// 创建自定义函数来获取音乐列表数据
// 在主页上显示音乐播放列表
function display_music_playlist() {
    $args = array(
        'post_type'      => 'attachment',
        'post_mime_type' => 'audio',
        'post_status'    => 'inherit',
        'posts_per_page' => -1,
    );
    $query = new WP_Query($args);

    if ($query->have_posts()) {
        echo '<ul class="music-playlist">';
        while ($query->have_posts()) {
            $query->the_post();
            $url = wp_get_attachment_url(get_the_ID());
            $title = get_the_title();
            echo '<li><a href="' . esc_url($url) . '">' . esc_html($title) . '</a></li>';
        }
        echo '<ul class="music-playlist">';

    }

    wp_reset_postdata();
}

add_theme_support('automatic-feed-links');


// 设置更新文章的阅读次数
function set_post_views()
{

    global $post;

    $post_id = $post->ID;
    $count_key = 'views';
    $count = get_post_meta($post_id, $count_key, true);

    if (is_single() || is_page()) {

        if ($count == '') {
            delete_post_meta($post_id, $count_key);
            add_post_meta($post_id, $count_key, '0');
        } else {
            update_post_meta($post_id, $count_key, $count + 1);
        }

    }

}
add_action('get_header', 'set_post_views');

function add_content_type_options_header() {
    header("X-Content-Type-Options: nosniff");
}
add_action('send_headers', 'add_content_type_options_header');
?>
