<div class="comments-wrapper" style="background-color: #150818;">
   <h3 class="comments-title">共有 <?php echo get_comments_number(); ?> 条评论</h3>

   <ol class="comment-list">
      <?php wp_list_comments();?>
   </ol>

   <?php the_comments_navigation();?>

   <div class="comment-form-wrapper">
      <?php comment_form();?>
   </div>
</div>
