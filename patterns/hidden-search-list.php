<?php
/**
 * Title: Search results
 * Slug: uwp-kerbit/hidden-search-list
 * Inserter: no
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:query {"query":{"inherit":true}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"uwp-kerbit-results"} -->
<!-- wp:group {"className":"uwp-kerbit-results__entry uwp-line uwp-line--sweep","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group uwp-kerbit-results__entry uwp-line uwp-line--sweep"><!-- wp:post-title {"isLink":true,"className":"uwp-title uwp-title--card"} /-->
<!-- wp:post-date /-->
<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"uwp-kerbit/dish","args":{"key":"price"}}}},"className":"uwp-kerbit-results__price"} -->
<p class="uwp-kerbit-results__price"></p>
<!-- /wp:paragraph -->
<!-- wp:post-excerpt /--></div>
<!-- /wp:group -->
<!-- /wp:post-template -->
<?php require get_theme_file_path( 'inc/list-end.php' ); ?>
</div>
<!-- /wp:query --></div>
<!-- /wp:group -->
