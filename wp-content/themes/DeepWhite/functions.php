<?php function enqueue_bootstrap()
{
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), '5.3.0');
}
add_action('wp_enqueue_scripts', 'enqueue_bootstrap');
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