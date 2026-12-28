<?php
/**
 * Title: Novidades
 * Slug: si5-bip/novidades
 * Categories: si5-bip
 */
defined( 'ABSPATH' ) || exit;
?>
<!-- wp:woocommerce/product-collection {"queryId":12,"query":{"perPage":8,"pages":1,"offset":0,"postType":"product","order":"desc","orderBy":"date","search":"","exclude":[],"inherit":false,"taxQuery":{},"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false},"tagName":"div","displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"collection":"woocommerce/product-collection/new-arrivals","hideControls":["inherit"],"queryContextIncludes":["collection"],"align":"wide","className":"bip-secao bip-com-cartaz"} -->
<div class="wp-block-woocommerce-product-collection alignwide bip-secao bip-com-cartaz">
<!-- wp:group {"align":"wide","className":"bip-cabeca","layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group alignwide bip-cabeca"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Acabou de chegar', 'si5-bip' ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( add_query_arg( 'orderby', 'date', function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ) ); ?>"><?php esc_html_e( 'Ver tudo', 'si5-bip' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
<?php if ( si5_bip_completo() ) : ?><!-- wp:si5bip/cartaz /--><?php endif; ?>
<!-- wp:woocommerce/product-template -->
<!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"thumbnail","isDescendentOfQueryLoop":true} -->
<!-- wp:woocommerce/product-sale-badge {"isDescendentOfQueryLoop":true,"align":"left"} /-->
<!-- /wp:woocommerce/product-image -->
<!-- wp:post-title {"level":3,"isLink":true,"__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->
<!-- wp:woocommerce/product-price {"isDescendentOfQueryLoop":true} /-->
<!-- wp:woocommerce/product-button {"isDescendentOfQueryLoop":true} /-->
<!-- /wp:woocommerce/product-template -->
</div>
<!-- /wp:woocommerce/product-collection -->
