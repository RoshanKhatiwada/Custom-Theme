<?php if (post_password_required()) {
    return;
} ?>
<section class="comments-area" id="comments"><?php if (have_comments()) : ?><h2>Discussion</h2>
        <ol class="comment-list"><?php wp_list_comments(['style' => 'ol', 'short_ping' => true]); ?></ol><?php the_comments_pagination();
                                                                                                            endif;
                                                                                                            comment_form(); ?>
</section>