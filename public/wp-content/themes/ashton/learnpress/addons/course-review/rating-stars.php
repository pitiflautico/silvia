<?php
/**
 * Template for displaying rating stars.
 *
 *
 * @author ThemeGoods
 * version  1.0
 */

// Prevent loading this file directly
defined( 'ABSPATH' ) || exit;
//echo'<pre>alo ';print_r(sprintf(__( '%s out of 5 stars', 'learnpress-course-review'), $rated));die;

$percent = ( ! $rated ) ? 0 : min( 100, ( round( $rated * 2 ) / 2 ) * 20 );
//$title   = sprintf( esc_html_e( '%s out of 5 stars', 'ashton' ), $rated );
?>
<div class="review-stars-rated">
    <div class="review-stars empty"></div>
    <div class="review-stars filled" style="width:<?php echo intval($percent); ?>%;"></div>
</div>