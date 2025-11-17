<?php
//Required password to comment
if ( post_password_required() ) { ?>
	<p><?php esc_html_e( 'This post is password protected. Enter the password to view comments.', 'ashton' ); ?></p>
<?php
	return;
}
?>
<?php 
//Display Comments
if( have_comments() ) : ?> 

<h4 class="comment-title"><?php comments_number(esc_html__( 'Leave A Reply', 'ashton' ), esc_html__( '1 Comment', 'ashton' ), '% '.esc_html__( 'Comments', 'ashton' )); ?></span></h4><br class="clear"/>
<div>
	<a name="comments"></a>
	<?php wp_list_comments( array('callback' => 'ashton_comment', 'avatar_size' => '40') ); ?>
</div>

<!-- End of thread -->  

<?php endif; ?> 


<?php if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) : // Are there comments to navigate through? ?>

<div class="pagination"><p><?php previous_comments_link(esc_html__( 'Previous', 'ashton' )); ?> <?php next_comments_link(esc_html__( 'Next', 'ashton' )); ?></p></div><br class="clear"/>

<?php endif; // check for comment navigation ?>


<?php 
//Display Comment Form
if ('open' == $post->comment_status) : ?> 

<?php 
	$args = array(
		'title_reply' => esc_html__( 'Leave A Reply', 'ashton' ),
 
        'comment_field' => '<p class="comment-form-comment input-wrapper"><textarea id="comment" name="comment" cols="45" rows="8" aria-required="true" class="input-effect" placeholder="' .esc_html__( 'Comment', 'ashton' ). '"></textarea><span class="focus-border"></span></p>',
 
  'fields' => apply_filters( 'comment_form_default_fields', array(
 

 
    'author' =>
 
      '<p class="comment-form-author input-wrapper">' .
 
      '<input id="author" name="author" type="text" value="' . esc_attr( $commenter['comment_author'] ) .
 
      '" size="30" aria-required="true" class="input-effect" placeholder="' .esc_html__( 'Name', 'ashton' ). '" /><span class="focus-border"></span></p>',
 

 
    'email' =>
 
      '<p class="comment-form-email input-wrapper">'.
 
      '<input id="email" name="email" type="text" value="' . esc_attr(  $commenter['comment_author_email'] ) .'" size="30" aria-required="true" class="input-effect" placeholder="' .esc_html__( 'Email', 'ashton' ). '" /><span class="focus-border"></span></p>',
 

 
    'url' =>
 
      '<p class="comment-form-url input-wrapper">' .
 
      '<input id="url" name="url" type="text" placeholder="' .
 
      esc_html__( 'Website', 'ashton' ). '" value="' .esc_attr( $commenter['comment_author_url'] ).'" size="30" class="input-effect" /><span class="focus-border"></span></p>'
 
    )
 
),
 
);
 
comment_form( $args );
?>
			
<?php endif; ?>