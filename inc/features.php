<?php
defined( 'ABSPATH' ) || exit;
/** Editable, niche-specific sections, rendered during import only. */
function newsbox_home_features( $site ) {
	$inside = '';
	$inside = '<!-- wp:query {"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":false}} --><div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} --><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"3/2"} /--><!-- wp:post-date /--><!-- wp:post-title {"isLink":true,"level":3} /--><!-- wp:post-excerpt {"excerptLength":25} /--><!-- /wp:post-template --></div><!-- /wp:query -->';
	return $inside ? newsbox_starter_group( 'cl-extra', $inside ) : '';
}
function newsbox_catalog_features( $site ) {
	$inside = '';
	$inside = '<!-- wp:search {"label":"Search stories","buttonText":"Search"} /--><!-- wp:categories /--><!-- wp:latest-posts {"postsToShow":6,"displayPostDate":true} /-->';
	return $inside ? newsbox_starter_group( 'cl-extra', $inside ) : '';
}
function newsbox_starter_samples_for_import( $slug, $site ) {
	if ( ! current_user_can( 'publish_posts' ) || get_posts( array( 'post_status' => 'any', 'numberposts' => 1 ) ) ) {
		return new WP_Error( 'existing', __( 'Only add examples to an empty blog. Clear the sample checkbox to use your own posts.', 'newsbox' ) );
	}
	return $site['items'];
}
function newsbox_add_samples( $rows, &$new ) {
	foreach ( $rows as $item ) {
		$id = wp_insert_post( wp_slash( array(
			'post_type' => 'post', 'post_status' => 'publish', 'post_title' => $item[0],
			'post_content' => newsbox_starter_text( $item[1] ), 'meta_input' => array( '_newsbox_sample' => 1 ),
		) ), true );
		if ( is_wp_error( $id ) ) {
			return $id;
		}
		$new[ $id ] = 'post';
	}
	return true;
}
