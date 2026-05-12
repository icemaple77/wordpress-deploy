<div id="comments" class="comments-area">
    <h3 class="comments-title">共有 <?php echo get_comments_number(); ?> 条评论</h3>

    <?php if (have_comments()) : ?>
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

    <?php if (!comments_open() && get_comments_number()) : ?>
        <p class="no-comments">评论已关闭。</p>
    <?php endif; ?>

    <div class="comment-form-wrapper">
        <?php
        $commenter = wp_get_current_commenter();
        $req = get_option('require_name_email');
        $aria_req = ($req ? " aria-required='true'" : '');

        $args = array(
            'title_reply'          => '发表评论',
            'title_reply_to'       => '回复 %s',
            'cancel_reply_link'    => '取消回复',
            'class_submit'         => 'submit comment-submit',
            'comment_field'        => '<p class="comment-form-comment"><label for="comment">评论</label><textarea id="comment" name="comment" cols="45" rows="6" aria-required="true"></textarea></p>',
            'fields'               => array(
                'author' => '<p class="comment-form-author"><label for="author">姓名 <span class="required">*</span></label><input id="author" name="author" type="text" value="' . esc_attr($commenter['comment_author']) . '" size="30"' . $aria_req . ' /></p>',
                'email'  => '<p class="comment-form-email"><label for="email">邮箱 <span class="required">*</span></label><input id="email" name="email" type="email" value="' . esc_attr($commenter['comment_author_email']) . '" size="30"' . $aria_req . ' /></p>',
                'url'    => '<p class="comment-form-url"><label for="url">网站</label><input id="url" name="url" type="url" value="' . esc_attr($commenter['comment_author_url']) . '" size="30" /></p>',
            ),
        );
        comment_form($args);
        ?>
    </div>
</div>
