<?php get_header(); ?>

<div class="content">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <article class="page">
                <h2><?php the_title(); ?></h2>

                <div class="page-content">
                    <?php the_content(); ?>
                </div>

                <?php

                if (comments_open() || get_comments_number()) {
                    comments_template();
                }
                ?>
            </article>
    <?php endwhile;
    endif; ?>
</div>

<?php get_sidebar(); ?>
<?php get_footer(); ?>