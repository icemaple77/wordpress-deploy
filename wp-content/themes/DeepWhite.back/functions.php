<?php

// ============================================
// DeepWhite Theme Setup
// ============================================

function deepwhite_setup()
{
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');

    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));

    register_nav_menus(array(
        'primary' => 'Primary Menu'
    ));
}

add_action('after_setup_theme', 'deepwhite_setup');


// ============================================
// Assets
// ============================================

function deepwhite_enqueue_assets()
{
    wp_enqueue_style(
        'bootstrap',
        get_template_directory_uri() . '/assets/css/bootstrap.min.css',
        array(),
        '5.3.0'
    );

    wp_enqueue_style(
        'deepwhite-style',
        get_stylesheet_uri(),
        array('bootstrap'),
        filemtime(get_template_directory() . '/style.css')
    );
}

add_action('wp_enqueue_scripts', 'deepwhite_enqueue_assets');


// ============================================
// Tags
// ============================================

function deepwhite_post_tags()
{
    $tags = get_the_tags();

    if ($tags) {

        echo '<div class="post-tags">';

        foreach ($tags as $tag) {

            echo '<a href="' . esc_url(get_tag_link($tag->term_id)) . '">';
            echo esc_html($tag->name);
            echo '</a>';

        }

        echo '</div>';
    }
}


// ============================================
// Comments
// ============================================

function deepwhite_comment($comment, $args, $depth)
{
    $GLOBALS['comment'] = $comment;
?>

<li <?php comment_class(); ?> id="comment-<?php comment_ID(); ?>">

    <div class="comment-body">

        <div class="comment-author">
            <?php echo get_avatar($comment, 48); ?>
            <?php comment_author_link(); ?>
        </div>

        <div class="comment-meta">
            <?php comment_time('Y-m-d H:i'); ?>
        </div>

        <div class="comment-text">
            <?php comment_text(); ?>
        </div>

    </div>

</li>

<?php
}
