<?php
/**
 * Title: Journal list
 * Slug: uwp-kerbit/hidden-journal-list
 * Inserter: no
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:query {"query":{"inherit":true}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"uwp-kerbit-journal"} -->
<!-- wp:group {"className":"uwp-kerbit-journal__entry","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group uwp-kerbit-journal__entry"><!-- wp:post-featured-image {"className":"uwp-media","isLink":false,"aspectRatio":"4/3","sizeSlug":"full"} /-->
<!-- wp:post-date /-->
<!-- wp:post-title {"isLink":true,"className":"uwp-title uwp-title--card"} /-->
<!-- wp:post-excerpt /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<?php require get_theme_file_path( 'inc/list-end.php' ); ?>
</div>
<!-- /wp:query --></div>
<!-- /wp:group -->
