<?php function deepwhite_theme_setup()
{
    add_theme_support('title-tag');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
}
add_action('after_setup_theme', 'deepwhite_theme_setup');

function deepwhite_enqueue_styles()
{
    wp_enqueue_style('deepwhite-style', get_stylesheet_uri(), array(), wp_get_theme()->get('Version'));
    wp_enqueue_style('deepwhite-bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), '5.3.0');
}
add_action('wp_enqueue_scripts', 'deepwhite_enqueue_styles');

function deepwhite_enqueue_comment_reply_script()
{
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'deepwhite_enqueue_comment_reply_script');

// Custom function to display tags in single post
// Custom function to display tags in index page
function display_index_post_tags()
{
    $tags = get_the_tags();
    if ($tags) {
        echo '<div class="post-tags">Tags: ';
        foreach ($tags as $tag) {
            echo '<a href="' . get_tag_link($tag->term_id) . '">' . $tag->name . '</a>';
        }
        echo '</div>';
    }
}

// Custom comment callback for DeepWhite dark theme
function deepwhite_comment($comment, $args, $depth)
{
    $GLOBALS['comment'] = $comment; ?>
<li <?php comment_class('clearfix'); ?> id="comment-<?php comment_ID(); ?>">
    <div class="comment-avatar">
        <?php echo get_avatar($comment, 48); ?>
    </div>
    <div class="comment-body">
        <div class="comment-author">
            <?php comment_author_link(); ?>
        </div>
        <?php if ($comment->comment_approved == '0') : ?>
            <em class="comment-awaiting-moderation">您的评论正在等待审核。</em>
        <?php endif; ?>
        <div class="comment-text">
            <?php comment_text(); ?>
        </div>
        <div class="comment-meta">
            <time datetime="<?php comment_time('c'); ?>"><?php comment_time('Y-m-d H:i'); ?></time>
            <?php comment_reply_link(array_merge($args, array('depth' => $depth, 'max_depth' => $args['max_depth']))); ?>
        </div>
    </div>
</li>
<?php
}
?>