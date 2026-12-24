<?php
/**
 * Title: End of a post
 * Slug: uwp-kerbit/hidden-post-end
 * Inserter: no
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"wide","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group"><!-- wp:post-navigation-link {"type":"previous","showTitle":true,"label":"<?php esc_attr_e( 'Earlier', 'kerbit-dev' ); ?>"} /-->
<!-- wp:post-navigation-link {"showTitle":true,"label":"<?php esc_attr_e( 'Later', 'kerbit-dev' ); ?>"} /--></div>
<!-- /wp:group -->
<!-- wp:comments -->
<div class="wp-block-comments"><!-- wp:comments-title {"level":2,"className":"uwp-title uwp-title--card"} /-->
<!-- wp:comment-template -->
<!-- wp:comment-author-name /-->
<!-- wp:comment-date /-->
<!-- wp:comment-content /-->
<!-- wp:comment-reply-link /-->
<!-- /wp:comment-template -->
<!-- wp:comments-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<!-- wp:comments-pagination-previous /-->
<!-- wp:comments-pagination-numbers /-->
<!-- wp:comments-pagination-next /-->
<!-- /wp:comments-pagination -->
<!-- wp:post-comments-form /--></div>
<!-- /wp:comments --></div>
<!-- /wp:group -->
