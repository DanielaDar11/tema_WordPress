<?php get_header(); ?>

<div class="content">
    <h2>Bine ai venit la Florărie!</h2>
    <p>Aici vei găsi cele mai atractive buchete și ornamente.</p>

    <?php
    $recent_posts = new WP_Query(array(
        'posts_per_page' => 5
    ));

    if ($recent_posts->have_posts()) :
        while ($recent_posts->have_posts()) : $recent_posts->the_post(); ?>
            <article class="post">
                <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>

                <?php if (has_post_thumbnail()) : ?>
                    <div class="post-thumbnail">
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail('medium'); ?>
                        </a>
                    </div>
                <?php endif; ?>

                <div class="post-excerpt">
                    <?php the_excerpt(); ?>
                </div>

                <div class="post-meta">
                    <span class="post-date">Publicat pe: <?php echo get_the_date(); ?></span>
                    <span class="post-author">de <?php the_author(); ?></span>
                </div>

                <a href="<?php the_permalink(); ?>" class="read-more">Citește mai mult →</a>
            </article>
        <?php endwhile;
        wp_reset_postdata();
    else : ?>
        <p>Nu există postări disponibile.</p>
    <?php endif; ?>
</div>

<?php get_footer(); ?>