<?php
/**
 * Tema para exibir Comments.
 *
 * A área da página que contém os comentários atuais
 * E o formulário de comentário. A exibição real dos comentários é
 * Manipulado por um callback em tainacan_comments_callback() que é
 * Localizado no arquivo functions.php.
 *
 * @package WordPress
 * @subpackage Tainacan Interface
 */

global $current_user;
if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="tt2-comments">
	<!--show the form-->
	<?php if ( 'open' === $post->comment_status ) : ?>
		<div id="respond" class="tt2-respond 
		<?php
		if ( ! wp_is_mobile() ) {
			?>
			margin-two-column<?php } ?>">  
			<?php if ( get_option( 'comment_registration' ) && ! is_user_logged_in() ) : ?>
				<p>
				<?php
				printf(
					/* translators: 1: opening link tag, 2: closing link tag. */
					esc_html__( 'You must be %1$slogged%2$s in to post a comment.', 'tainacan-interface' ),
					'<a href="' . esc_url( wp_login_url( get_permalink() ) ) . '">',
					'</a>'
				);
				?>
				</p>        
			<?php else : ?>      
				<div for="comment" class="tt2-respond__head">
					<span class="title-leave"><?php esc_html_e( 'Leave your comment', 'tainacan-interface' ); ?></span>
					<?php if ( is_user_logged_in() ) { ?>
						<span class="authenticated tt2-from-sm">
						<?php
						esc_html_e( 'Authenticated as:', 'tainacan-interface' );
						echo ' <a href="' . esc_url( get_author_posts_url( $current_user->ID ) ) . '">' . esc_html( $current_user->display_name ) . '</a>';
						?>
					<?php } ?>
					</span>
				</div>

				<?php
					$user_link    = sprintf( '<a href="%1$s">%2$s</a>', esc_url( get_author_posts_url( $current_user->ID ) ), esc_html( $current_user->display_name ) );
					$comment_args = array(
						'logged_in_as'        => '<span class="authenticated tt2-below-sm">' .
						// translators: placeholder is the user name with link to its page.
						sprintf( __( 'Authenticated as %1$s', 'tainacan-interface' ), $user_link )
						. '</span>',
						'title_reply'         => '',
						'title_reply_before'  => '',
						'title_reply_after'   => '',
						'comment_field'       => sprintf(
							'<div class="tt2-comment-field"><div class="form-row--avartar"><img src="%1$s" alt="" class="tt2-avatar"></div>',
							esc_url( (string) get_avatar_url( $current_user->ID, array( 'size' => 60 ) ) )
						) . '<div class="form-row--textarea"><textarea name="comment" id="comment" required class="tt2-comment-field__input" rows="2"></textarea></div></div>',
						'cancel_reply_before' => '',
						'cancel_reply_after'  => '',
						'class_submit'        => 'wp-element-button comment-submit-link',
						'label_submit'        => __( 'Send', 'tainacan-interface' ),
					);
					comment_form( $comment_args );
					?>
			<?php endif; ?>
		</div>
		<?php if ( have_comments() ) : ?>
			<div class="tt2-comment-list 
			<?php
			if ( ! wp_is_mobile() ) {
				?>
				margin-two-column<?php } ?>">
				<div class="list-comments">
					<?php wp_list_comments( 'type=comment&callback=tainacan_comments_callback' ); ?>
				</div>
			</div>

			<?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : ?>
				<nav id="comment-nav-below" class="navigation" role="navigation">
					<div class="nav-previous">
						<?php previous_comments_link( __( 'Previous Comments', 'tainacan-interface' ), 0 ); ?>
					</div>
					<div class="nav-next">
						<?php next_comments_link( __( 'Next Comments', 'tainacan-interface' ), 0 ); ?>
					</div>
				</nav>
			<?php endif; // check for comment navigation. ?>

		<?php elseif ( ! comments_open() && 0 !== (int) get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) : ?>
			<p class="nocomments"><?php esc_html_e( 'Comments are closed.', 'tainacan-interface' ); ?></p>
		<?php endif; ?>
	<?php endif; ?>
</div>
