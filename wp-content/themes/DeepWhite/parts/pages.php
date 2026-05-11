<div class="pagination">
  <?php
  $prev_link = get_previous_posts_link('上一页');
  $next_link = get_next_posts_link('下一页');
  $paged = get_query_var('paged') ? get_query_var('paged') : 1;
  $total_pages = $wp_query->max_num_pages;

  if ($prev_link || $next_link || $total_pages > 1) {
    echo '<div class="pagination-buttons">';
    echo $prev_link;

    if ($total_pages > 1) {
      echo '<div class="pagination-pages">';

      // Display first page
      if ($paged !== 1) {
        echo '<span class="page-number"><a href="' . get_pagenum_link(1) . '">1</a></span>';
        echo '<span class="page-number">&hellip;</span>';
      }

      // Display current page and its neighboring pages
      for ($i = max(1, $paged - 2); $i <= min($paged + 2, $total_pages); $i++) {
        if ($i === $paged) {
          echo '<span class="page-number current">' . $i . '</span>';
        } else {
          echo '<span class="page-number"><a href="' . get_pagenum_link($i) . '">' . $i . '</a></span>';
        }
      }

      // Display last page
      if ($paged !== $total_pages) {
        echo '<span class="page-number">&hellip;</span>';
        echo '<span class="page-number"><a href="' . get_pagenum_link($total_pages) . '">' . $total_pages . '</a></span>';
      }

      echo '</div>';
    }

    echo $next_link;
    echo '</div>';
  }
  ?>
</div>
