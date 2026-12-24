<?php
/**
 * Comments.
 *
 * @package Devsign
 */

if ( post_password_required() ) {
	return;
}
?>
<section class="container entry-content entry-content--page comments" id="comments">
	<?php if ( have_comments() ) : ?>
		<h2><?php comments_number(); ?></h2>
		<ol class="comment-list"><?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 44 ) ); ?></ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>
