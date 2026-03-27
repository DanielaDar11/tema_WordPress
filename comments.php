<div class="comments">
    <?php
    if (have_comments()) : ?>
        <h3><?php comments_number('Fără comentarii', '1 comentariu', '% comentarii'); ?></h3>
        <ol>
            <?php wp_list_comments(); ?>
        </ol>
    <?php endif; ?>

    <?php comment_form(); ?>
</div>