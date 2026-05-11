<?php get_header();?>
<main>
    <?php get_sidebar();?>
    <div class="mainside">
        <?php get_template_part('template-parts/banner');?>

        <div>
            <?php while (have_posts()): the_post();?>
	                <?php get_template_part('template-parts/content');?>
	            <?php endwhile;?>
            <div class="text-center">
                <?php the_posts_pagination(array(
    'mid_size' => 2,
    'prev_text' => 'Prev',
    'next_text' => 'Next',
));?>
            </div>
        </div>
        <div class="sorts phoenix">
            <a href="http://www.chenyun.org">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/byphoenix.jpg" alt="by" width="70" height="17" border="0" />
            </a>
        </div>
    </div>
</main>
</div>
<?php get_footer();?>
