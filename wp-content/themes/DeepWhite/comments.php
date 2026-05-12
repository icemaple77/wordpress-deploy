<?php
if (post_password_required()) {
    return;
}
?>
<div id="comments" class="comments-area">
    <?php if (have_comments()) : ?>
        <h2 class="comments-title"><?php printf(_nx('1 条评论', '%1$s 条评论', get_comments_number(), 'comments title', 'deepwhite'), number_format_i18n(get_comments_number())); ?></h2>
        <ol class="comment-list">
            <?php
            wp_list_comments(array(
                'style'       => 'ol',
                'short_ping'  => true,
                'avatar_size' => 48,
                'callback'    => 'deepwhite_comment',
            ));
            ?>
        </ol>
        <?php the_comments_navigation(); ?>
    <?php endif; ?>

    <?php
    if (!comments_open() && get_comments_number() && post_type_supports(get_post_type(), 'comments')) :
        ?>
        <p class="no-comments"><?php _e('评论已关闭。', 'deepwhite'); ?></p>
    <?php endif; ?>

    <div class="comment-form-wrapper">
        <?php comment_form(); ?>
    </div>
</div>
