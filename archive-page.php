<?php
/*
Plugin Name: Archive Page
Plugin URI: https://wp-plugins.in/archive-page
Description: Make archive page easily with full customize and in all languages of the world.
Version: 1.0.3
Author: Alobaidi
Author URI: https://wp-plugins.in
License: GPLv2 or later
*/

/*  Copyright 2025 Alobaidi (email: wp-plugins@outlook.com)

    This program is free software; you can redistribute it and/or modify
    it under the terms of the GNU General Public License, version 2, as 
    published by the Free Software Foundation.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with this program; if not, write to the Free Software
    Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
*/


defined( 'ABSPATH' ) or die( 'Silence of gold.' );


function alobaidi_archive_page_plugin_row_meta( $links, $file ) {

	if ( $file == plugin_basename(__FILE__) ) {
		
		$new_links = array(
						'<a href="https://wp-plugins.in/archive-page" target="_blank">Explanation of Use</a>',
						'<a href="https://wordpress.org/plugins/video-popup/" target="_blank" style="font-weight:700;">Video Popup</a>',
						'<a href="https://wordpress.org/plugins/the-preloader/" target="_blank" style="font-weight:700;">Preloader</a>'
					);
		
		$links = array_merge( $links, $new_links );
		
	}
	
	return $links;
	
}
add_filter( 'plugin_row_meta', 'alobaidi_archive_page_plugin_row_meta', 10, 2 );


// Include shortcodes page
include(plugin_dir_path(__FILE__).'/shortcodes-page.php');


// Check if blog posts equal 1 or more than 1
function obi_ch_more_than_1_post(){
	$count_posts = wp_count_posts();
	$get_posts_count = $count_posts->publish;
	return $get_posts_count >= 1;
}


// Check if blog pages equal 1 or more than 1
function obi_ch_more_than_1_page(){
	$count_pages = wp_count_posts('page');
	$get_pages_count = $count_pages->publish;
	return $get_pages_count >= 1;
}


// Get latest posts
function obi_get_latest_posts($posts_number = '10'){
	$posts_number = trim($posts_number);
	$posts_number = intval($posts_number);
	$posts_number = $posts_number > 0 ? $posts_number : '10';

	$latest_post_args = array( 'numberposts' => $posts_number, 'post_type' => 'post', 'post_status' => 'publish' );
	$recent_posts = wp_get_recent_posts( $latest_post_args );
	$html = '';
	
	foreach( $recent_posts as $recent ){
		$html .= '<li><a href="'.esc_url(get_permalink($recent["ID"])).'" title="'.esc_attr($recent["post_title"]).'">'.esc_html($recent["post_title"]).'</a></li>';
	}
	
	return $html;
}


// Get tags list
function obi_get_tags_list($tags_number = '10'){
	$tags_number = trim($tags_number);
	$tags_number = intval($tags_number);
	$tags_number = $tags_number > 0 ? $tags_number : '10';

	$tags = get_tags("orderby=count&hide_empty=1&number=$tags_number");
	$html = '';
	
	foreach ( $tags as $tag ) {
		$tag_link = get_tag_link( $tag->term_id );	
		$html .= "<li><a href='".esc_url($tag_link)."' title='".esc_attr($tag->name)." Tag'>".esc_html($tag->name)."</a></li>";
	}
	
	return $html;
}


// Validate heading tag
function obi_validate_heading($heading) {
	$heading = trim($heading);
    $allowed_headings = array('h1', 'h2', 'h3', 'h4', 'h5', 'h6');
    return in_array(strtolower($heading), $allowed_headings) ? strtolower($heading) : 'h3';
}


// Validate list tag
function obi_validate_list($list) {
	$list = trim($list);
    $allowed_lists = array('ul', 'ol');
    return in_array(strtolower($list), $allowed_lists) ? strtolower($list) : 'ol';
}


// Daily archive shortcode
function obi_daily_archive( $atts, $content = null ){

	extract(
		shortcode_atts(
			array(
				"number"		=>	'', // default is empty (no limit).
				"heading"		=>	'h3', // default is <h3></h3>.
				"list"			=>	'ul', // default is unordered list <ul></ul>.
				"title"			=>	'Daily Archive' // default title is Daily Archive.
			),$atts
		)
	);

	$title = trim($title);
	$number = trim($number);
	
	?>
		<?php if ( obi_ch_more_than_1_post() ) : ?>
			<?php
				$number = !empty($number) && intval($number) > 0 ? intval($atts['number']) : '';
				$heading = obi_validate_heading($heading);
				$list = obi_validate_list($list);
				
				$result  = "<{$heading} class=\"obi-archive-title obi-archive-daily-t\">".esc_html($title)."</{$heading}>";
				$result .= "<{$list} class=\"obi-archive-list obi-archive-daily-l\">";
				$result .= wp_get_archives( array( 'type' => 'daily', 'limit' => $number, 'echo' => 0 ) );
				$result .= "</{$list}>";
				return $result;
            ?>
		<?php endif; ?>
    <?php

}
add_shortcode("obi_daily_archive", "obi_daily_archive");


// Monthly archive shortcode
function obi_monthly_archive( $atts, $content = null ){

	extract(
		shortcode_atts(
			array(
				"number"		=>	'', // default is empty (no limit).
				"heading"		=>	'h3', // default is <h3></h3>.
				"list"			=>	'ul', // default is unordered list <ul></ul>.
				"title"			=>	'Monthly Archive' // default title is Monthly Archive.
			),$atts
		)
	);

	$title = trim($title);
	$number = trim($number);
	
	?>
		<?php if ( obi_ch_more_than_1_post() ) : ?>
			<?php
				$number = !empty($number) && intval($number) > 0 ? intval($atts['number']) : '';
				$heading = obi_validate_heading($heading);
				$list = obi_validate_list($list);
				
				$result  = "<{$heading} class=\"obi-archive-title obi-archive-monthly-t\">".esc_html($title)."</{$heading}>";
				$result .= "<{$list} class=\"obi-archive-list obi-archive-monthly-l\">";
				$result .= wp_get_archives( array( 'type' => 'monthly', 'limit' => $number, 'echo' => 0 ) );
				$result .= "</{$list}>";
				return $result;
            ?>
		<?php endif; ?>
    <?php

}
add_shortcode("obi_monthly_archive", "obi_monthly_archive");


// Yearly archive shortcode
function obi_yearly_archive( $atts, $content = null ){

	extract(
		shortcode_atts(
			array(
				"number"		=>	'', // default is empty (no limit).
				"heading"		=>	'h3', // default is <h3></h3>.
				"list"			=>	'ul', // default is unordered list <ul></ul>.
				"title"			=>	'Yearly Archive' // default title is Yearly Archive.
			),$atts
		)
	);

	$title = trim($title);
	$number = trim($number);
	
	?>
		<?php if ( obi_ch_more_than_1_post() ) : ?>
			<?php
				$number = !empty($number) && intval($number) > 0 ? intval($atts['number']) : '';
				$heading = obi_validate_heading($heading);
				$list = obi_validate_list($list);
				
				$result  = "<{$heading} class=\"obi-archive-title obi-archive-yearly-t\">".esc_html($title)."</{$heading}>";
				$result .= "<{$list} class=\"obi-archive-list obi-archive-yearly-l\">";
				$result .= wp_get_archives( array( 'type' => 'yearly', 'limit' => $number, 'echo' => 0 ) );
				$result .= "</{$list}>";
				return $result;
            ?>
		<?php endif; ?>
    <?php

}
add_shortcode("obi_yearly_archive", "obi_yearly_archive");


// Latest posts shortcode
function obi_latest_posts( $atts, $content = null ){

	extract(
		shortcode_atts(
			array(
				"number"		=>	'10', // default is 10 posts.
				"heading"		=>	'h3', // default is <h3></h3>.
				"list"			=>	'ul', // default is unordered list <ul></ul>.
				"title"			=>	'Latest Posts' // default title is Latest Posts.
			),$atts
		)
	);

	$title = trim($title);
	$number = trim($number);
	
	?>
		<?php if ( obi_ch_more_than_1_post() ) : ?>
			<?php
				$number = !empty($number) && intval($number) > 0 ? intval($atts['number']) : '10';
				$heading = obi_validate_heading($heading);
				$list = obi_validate_list($list);
				
				$result  = "<{$heading} class=\"obi-archive-title obi-archive-latest-posts-t\">".esc_html($title)."</{$heading}>";
				$result .= "<{$list} class=\"obi-archive-list obi-archive-latest-posts-l\">";
				$result .= obi_get_latest_posts($number);
				$result .= "</{$list}>";
				return $result;
            ?>
		<?php endif; ?>
    <?php

}
add_shortcode("obi_latest_posts", "obi_latest_posts");


// Get categories shortcode
function obi_get_cats( $atts, $content = null ){

	extract(
		shortcode_atts(
			array(
				"number"		=>	'', // default is empty (no limit).
				"heading"		=>	'h3', // default is <h3></h3>.
				"list"			=>	'ul', // default is unordered list <ul></ul>.
				"title"			=>	'Categories' // default title is Categories.
			),$atts
		)
	);

	$title = trim($title);
	$number = trim($number);
	
	?>
		<?php
			$number = !empty($number) && intval($number) > 0 ? intval($atts['number']) : '';
			$heading = obi_validate_heading($heading);
			$list = obi_validate_list($list);
			
			$result  = "<{$heading} class=\"obi-archive-title obi-archive-cats-t\">".esc_html($title)."</{$heading}>";
			$result .= "<{$list} class=\"obi-archive-list obi-archive-cats-l\">";
			$result .= wp_list_categories("title_li=0&number=$number&echo=0");
			$result .= "</{$list}>";
			return $result;
		?>
    <?php

}
add_shortcode("obi_get_cats", "obi_get_cats");


// Get tags shortcode
function obi_get_tags( $atts, $content = null ){

	extract(
		shortcode_atts(
			array(
				"number"		=>	'10', // default is 10 tags.
				"heading"		=>	'h3', // default is <h3></h3>.
				"list"			=>	'ul', // default is unordered list <ul></ul>.
				"title"			=>	'Tags' // default title is Tags.
			),$atts
		)
	);

	$title = trim($title);
	$number = trim($number);
	
	?>
    	<?php if( wp_count_terms( array('taxonomy' => 'post_tag', 'hide_empty' => true) ) >= 1 ) : ?>
			<?php
				$number = !empty($number) && intval($number) > 0 ? intval($atts['number']) : '10';
				$heading = obi_validate_heading($heading);
				$list = obi_validate_list($list);
				
				$result  = "<{$heading} class=\"obi-archive-title obi-archive-tags-t\">".esc_html($title)."</{$heading}>";
				$result .= "<{$list} class=\"obi-archive-list obi-archive-tags-l\">";
				$result .= obi_get_tags_list($number);
				$result .= "</{$list}>";
				return $result;
            ?>
        <?php endif; ?>
    <?php

}
add_shortcode("obi_get_tags", "obi_get_tags");


// Get pages shortcode
function obi_get_pages( $atts, $content = null ){

	extract(
		shortcode_atts(
			array(
				"number"		=>	'', // default is empty (no limit).
				"heading"		=>	'h3', // default is <h3></h3>.
				"list"			=>	'ul', // default is unordered list <ul></ul>.
				"title"			=>	'My Pages' // default title is My Pages.
			),$atts
		)
	);

	$title = trim($title);
	$number = trim($number);
	
	?>
    	<?php if( obi_ch_more_than_1_page() ) : ?>
			<?php
				$number = !empty($number) && intval($number) > 0 ? intval($atts['number']) : '';
				$heading = obi_validate_heading($heading);
				$list = obi_validate_list($list);
				
				$result  = "<{$heading} class=\"obi-archive-title obi-archive-pages-t\">".esc_html($title)."</{$heading}>";
				$result .= "<{$list} class=\"obi-archive-list obi-archive-pages-l\">";
				$result .= wp_list_pages("title_li=0&number=$number&echo=0");
				$result .= "</{$list}>";
				return $result;
            ?>
        <?php endif; ?>
    <?php

}
add_shortcode("obi_get_pages", "obi_get_pages");


// Get authors shortocode
function obi_get_authors( $atts, $content = null ){

	extract(
		shortcode_atts(
			array(
				"number"		=>	'', // default is empty (no limit).
				"heading"		=>	'h3', // default is <h3></h3>.
				"list"			=>	'ul', // default is unordered list <ul></ul>.
				"title"			=>	'Authors' // default title is Authors.
			),$atts
		)
	);

	$title = trim($title);
	$number = trim($number);
	
	?>
		<?php if ( obi_ch_more_than_1_post() ) : ?>
			<?php
				$number = !empty($number) && intval($number) > 0 ? intval($atts['number']) : '';
				$heading = obi_validate_heading($heading);
				$list = obi_validate_list($list);
				
				$result  = "<{$heading} class=\"obi-archive-title obi-archive-author-t\">".esc_html($title)."</{$heading}>";
				$result .= "<{$list} class=\"obi-archive-list obi-archive-author-l\">";
				$result .= wp_list_authors("hide_empty=1&show_fullname=1&style=list&optioncount=1&orderby=id&html=1&number=$number&echo=0");
				$result .= "</{$list}>";
				return $result;
            ?>
		<?php endif; ?>
    <?php

}
add_shortcode("obi_get_authors", "obi_get_authors");