<?php
/**
 * Title: Header with the name in the middle
 * Slug: uwp-kerbit/header-centered
 * Categories: header
 * Block Types: core/template-part/header
 */

defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"align":"full","className":"uwp-kerbit-header","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull uwp-kerbit-header"><!-- wp:group {"align":"wide","layout":{"type":"flex","orientation":"vertical","justifyContent":"center"}} -->
<div class="wp-block-group alignwide"><!-- wp:group {"className":"uwp-kerbit-brand","style":{"spacing":{"blockGap":"0.75rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group uwp-kerbit-brand"><!-- wp:icon {"icon":"uwp-kerbit/oak-leaf","textColor":"accent","className":"uwp-kerbit-brand__mark","style":{"dimensions":{"width":"1.5rem"}}} /-->
<!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group -->
<!-- wp:navigation {"overlayMenu":"never","className":"uwp-kerbit-header__row","layout":{"type":"flex","justifyContent":"center"}} /-->
<!-- wp:navigation {"overlayMenu":"always","overlay":"navigation-overlay","className":"uwp-kerbit-header__button","layout":{"type":"flex","justifyContent":"right"}} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
