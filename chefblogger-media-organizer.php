<?php
/*
Plugin Name: Chefblogger Media Organizer
Plugin URI: https://www.chefblogger.me
Description: Add tags to your media files and filter the media library by them in list view and grid view.
Version: 1.1
Author: Eric-Oliver Mächler
Author URI: https://www.ericmaechler.com
Requires at least: 6.0
Requires PHP: 8.3
Text Domain: chefblogger-media-organizer
Domain Path: /languages
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
*/

if (! defined('ABSPATH')) {
	exit;
}

add_action('init', 'chwpcmo_register_taxonomy');

function chwpcmo_register_taxonomy()
{
	register_taxonomy(
		'chwpcmo_media_keyword',
		'attachment',
		array(
			'labels' => array(
				'name'          => __('Tags', 'chefblogger-media-organizer'),
				'singular_name' => __('Tag', 'chefblogger-media-organizer'),
			),
			'public'       => true,
			'hierarchical' => false,
			'show_ui'      => true,
			'query_var'    => true,
			'rewrite'      => false,
		)
	);
}

// WordPress shows the slugs in the media dialog. We show the names as they were entered.
add_filter('attachment_fields_to_edit', 'chwpcmo_show_names', 10, 2);

function chwpcmo_show_names($form_fields, $post)
{
	if (isset($form_fields['chwpcmo_media_keyword'])) {
		$form_fields['chwpcmo_media_keyword']['value'] = implode(', ', wp_get_object_terms($post->ID, 'chwpcmo_media_keyword', array('fields' => 'names')));
	}

	return $form_fields;
}

// Filter dropdown in the list view.
add_action('restrict_manage_posts', 'chwpcmo_list_filter', 10, 2);

function chwpcmo_list_filter($post_type, $which)
{
	if ('attachment' !== $post_type || 'bar' !== $which) {
		return;
	}

	echo '<label class="screen-reader-text" for="chwpcmo_media_keyword">' . esc_html__('Tags', 'chefblogger-media-organizer') . '</label>';

	wp_dropdown_categories(
		array(
			'taxonomy'        => 'chwpcmo_media_keyword',
			'name'            => 'chwpcmo_media_keyword',
			'id'              => 'chwpcmo_media_keyword',
			'value_field'     => 'slug',
			'show_option_all' => __('All tags', 'chefblogger-media-organizer'),
			'selected'        => isset($_GET['chwpcmo_media_keyword']) ? sanitize_text_field(wp_unslash($_GET['chwpcmo_media_keyword'])) : '',
		)
	);
}

// Filter dropdown in the grid view.
add_action('admin_enqueue_scripts', 'chwpcmo_scripts');

function chwpcmo_scripts($hook)
{
	if ('upload.php' !== $hook) {
		return;
	}

	$keywords = array();

	foreach (get_terms(array('taxonomy' => 'chwpcmo_media_keyword')) as $term) {
		$keywords[] = array(
			'slug' => $term->slug,
			'name' => $term->name,
		);
	}

	wp_enqueue_script('chwpcmo-media-keywords', plugin_dir_url(__FILE__) . 'assets/media-keywords.js', array('media-grid'), '1.0', true);
	wp_localize_script('chwpcmo-media-keywords', 'chwpcmoMediaKeywords', array(
		'terms'    => $keywords,
		'label'    => __('Tags', 'chefblogger-media-organizer'),
		'allLabel' => __('All tags', 'chefblogger-media-organizer'),
	));
}
