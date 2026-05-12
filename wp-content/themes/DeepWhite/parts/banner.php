<div class="banner">
    <div class="left-content">
      <div class="banner-text">
        <span class="name">花开成海</span>
        <span class="year">2023.6.17</span>
      </div>
    </div>
    <div class="right-content">
      <div class="banner-text">
        <!-- <div class="name">Michael Chen</div> -->
        <div class="second-line">那些梦想 你是否都已经遗忘</div>
      </div>
    </div>
    <div class="login-link">
      <?php if (is_user_logged_in()) : ?>
        <a href="<?php echo admin_url(); ?>">后台</a>
      <?php else : ?>
        <a href="<?php echo wp_login_url(get_permalink()); ?>">登录</a>
      <?php endif; ?>
    </div>
  </div>