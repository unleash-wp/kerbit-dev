<?php
/**
 * Title: More from the journal
 * Slug: uwp-kerbit/hidden-journal-more
 * Inserter: no
 */

defined( 'ABSPATH' ) || exit;

// Shows only below a short archive, see inc/journal.php.
?>
<!-- wp:query {"query":{"perPage":2,"postType":"post","inherit":false,"uwpKerbitMore":true},"align":"wide","className":"uwp-kerbit-more"} -->
<div class="wp-block-query alignwide uwp-kerbit-more"><!-- wp:heading {"className":"uwp-title uwp-title--section uwp-reveal"} -->
<h2 class="wp-block-heading uwp-title uwp-title--section uwp-reveal"><?php esc_html_e( 'More from the journal', 'kerbit-dev' ); ?></h2>
<!-- /wp:heading -->
<!-- wp:post-template {"className":"uwp-kerbit-journal"} -->
<!-- wp:group {"className":"uwp-kerbit-journal__entry","style":{"spacing":{"blockGap":"0"}},"layout":{"type":"default"}} -->
<div class="wp-block-group uwp-kerbit-journal__entry"><!-- wp:post-featured-image {"className":"uwp-media","isLink":false,"aspectRatio":"4/3","sizeSlug":"full"} /-->
<!-- wp:post-date /-->
<!-- wp:post-title {"isLink":true,"level":3,"className":"uwp-title uwp-title--card"} /-->
<!-- wp:post-excerpt /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query -->
