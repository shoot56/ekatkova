<?php
/**
 * Front page — block-composed content.
 *
 * @package ekatkova
 */

get_header();
?>

<?php
while ( have_posts() ) :
	the_post();
	the_content();
endwhile;
?>

<?php
get_footer();
