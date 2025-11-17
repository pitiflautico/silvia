<?php
    //Check if open link in new window
    $ashton_topbar_social_link = get_theme_mod('ashton_topbar_social_link', true);
?>
<div class="social-profile-wrapper">
	<ul>
	 <?php
	 	$pp_facebook_url = get_theme_mod('ashton_facebook_url');
	 	
	 	if(!empty($pp_facebook_url))
	 	{
	 ?>
	 <li class="facebook"><a <?php if(!empty($ashton_footer_social_link)) { ?>target="_blank"<?php } ?> href="<?php echo esc_url($pp_facebook_url); ?>"><i class="fab fa-facebook"></i></a></li>
	 <?php
	 	}
	 ?>
	 <?php
	 	$pp_twitter_username = get_theme_mod('ashton_twitter_url');
	 	
	 	if(!empty($pp_twitter_username))
	 	{
	 ?>
	 <li class="twitter"><a <?php if(!empty($ashton_footer_social_link)) { ?>target="_blank"<?php } ?> href="<?php echo esc_url($pp_twitter_username); ?>"><i class="fab fa-twitter"></i></a></li>
	 <?php
	 	}
	 ?>
	 <?php
	 	$pp_flickr_username = get_theme_mod('ashton_flickr_url');
	 	
	 	if(!empty($pp_flickr_username))
	 	{
	 ?>
	 <li class="flickr"><a <?php if(!empty($ashton_footer_social_link)) { ?>target="_blank"<?php } ?> title="Flickr" href="<?php echo esc_url($pp_flickr_username); ?>"><i class="fab fa-flickr"></i></a></li>
	 <?php
	 	}
	 ?>
	 <?php
	 	$pp_youtube_url = get_theme_mod('ashton_youtube_url');
	 	
	 	if(!empty($pp_youtube_url))
	 	{
	 ?>
	 <li class="youtube"><a <?php if(!empty($ashton_footer_social_link)) { ?>target="_blank"<?php } ?> title="Youtube" href="<?php echo esc_url($pp_youtube_url); ?>"><i class="fab fa-youtube"></i></a></li>
	 <?php
	 	}
	 ?>
	 <?php
	 	$pp_vimeo_username = get_theme_mod('ashton_vimeo_url');
	 	
	 	if(!empty($pp_vimeo_username))
	 	{
	 ?>
	 <li class="vimeo"><a <?php if(!empty($ashton_footer_social_link)) { ?>target="_blank"<?php } ?> title="Vimeo" href="<?php echo esc_url($pp_vimeo_username); ?>"><i class="fab fa-vimeo-square"></i></a></li>
	 <?php
	 	}
	 ?>
	 <?php
	 	$pp_dribbble_username = get_theme_mod('ashton_dribbble_url');
	 	
	 	if(!empty($pp_dribbble_username))
	 	{
	 ?>
	 <li class="dribbble"><a <?php if(!empty($ashton_footer_social_link)) { ?>target="_blank"<?php } ?> title="Dribbble" href="<?php echo esc_url($pp_dribbble_username); ?>"><i class="fab fa-dribbble"></i></a></li>
	 <?php
	 	}
	 ?>
	 <?php
	 	$pp_linkedin_url = get_theme_mod('ashton_linkedin_url');
	 	
	 	if(!empty($pp_linkedin_url))
	 	{
	 ?>
	 <li class="linkedin"><a <?php if(!empty($ashton_footer_social_link)) { ?>target="_blank"<?php } ?> title="Linkedin" href="<?php echo esc_url($pp_linkedin_url); ?>"><i class="fab fa-linkedin"></i></a></li>
	 <?php
	 	}
	 ?>
	 <?php
	        $pp_pinterest_username = get_theme_mod('ashton_pinterest_url');
	        
	        if(!empty($pp_pinterest_username))
	        {
	    ?>
	    <li class="pinterest"><a <?php if(!empty($ashton_footer_social_link)) { ?>target="_blank"<?php } ?> title="Pinterest" href="<?php echo esc_url($pp_pinterest_username); ?>"><i class="fab fa-pinterest"></i></a></li>
	    <?php
	        }
	    ?>
	    <?php
	    	$pp_instagram_username = get_theme_mod('ashton_instagram_url');
	    	
	    	if(!empty($pp_instagram_username))
	    	{
	    ?>
	    <li class="instagram"><a <?php if(!empty($ashton_footer_social_link)) { ?>target="_blank"<?php } ?> title="Instagram" href="<?php echo esc_url($pp_instagram_username); ?>"><i class="fab fa-instagram"></i></a></li>
	    <?php
	    	}
	    ?>
	    <?php
	    	$pp_behance_username = get_theme_mod('ashton_behance_url');
	    	
	    	if(!empty($pp_behance_username))
	    	{
	    ?>
	    <li class="behance"><a <?php if(!empty($ashton_footer_social_link)) { ?>target="_blank"<?php } ?> title="Behance" href="<?php echo esc_url($pp_behance_username); ?>"><i class="fab fa-behance-square"></i></a></li>
	    <?php
	    	}
	    ?>
	    <?php
	     $pp_500px_url = get_theme_mod('ashton_500px_url');
	     
	     if(!empty($pp_500px_url))
	     {
	 ?>
	 <li class="500px"><a <?php if(!empty($ashton_footer_social_link)) { ?>target="_blank"<?php } ?> title="500px" href="<?php echo esc_url($pp_500px_url); ?>"><i class="fab fa-500px"></i></a></li>
	 <?php
	     }
	 ?>
	</ul>
</div>