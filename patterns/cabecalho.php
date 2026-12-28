<?php
/**
 * Title: Cabeçalho da loja
 * Slug: si5-bip/cabecalho
 * Categories: si5-bip
 */
defined( 'ABSPATH' ) || exit;
?>
<?php $si5bip_loja = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ); ?>
<!-- wp:si5bip/aviso /-->
<!-- wp:group {"align":"full","className":"bip-topo__fora","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull bip-topo__fora"><!-- wp:group {"align":"wide","className":"bip-topo__1","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide bip-topo__1"><!-- wp:group {"className":"bip-nome","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group bip-nome"><!-- wp:site-logo {"width":140} /--><!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group --><?php if ( si5_bip_completo() ) : ?><!-- wp:si5bip/busca /--><?php else : ?><!-- wp:search {"showLabel":false,"label":"<?php esc_attr_e( 'Buscar produtos', 'si5-bip' ); ?>","placeholder":"<?php esc_attr_e( 'Buscar produtos', 'si5-bip' ); ?>","query":{"post_type":"product"},"buttonPosition":"button-inside","buttonUseIcon":true} /--><?php endif; ?><!-- wp:group {"className":"bip-topo__acoes","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group bip-topo__acoes"><!-- wp:si5bip/atalhos /--><!-- wp:woocommerce/customer-account {"displayStyle":"icon_only","iconStyle":"line","iconClass":"wc-block-customer-account__account-icon"} /--><!-- wp:woocommerce/mini-cart {"miniCartIcon":"bag","hasHiddenPrice":true} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
<!-- wp:group {"align":"full","className":"bip-topo__2","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull bip-topo__2"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap"},"style":{"spacing":{"blockGap":"2rem"}}} -->
<div class="wp-block-group alignwide"><!-- wp:si5bip/departamentos /--><!-- wp:navigation {"overlayMenu":"never","layout":{"type":"flex"},"style":{"spacing":{"blockGap":"1.75rem"}}} -->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Todos os produtos', 'si5-bip' ); ?>","url":"<?php echo esc_url( $si5bip_loja ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Novidades', 'si5-bip' ); ?>","url":"<?php echo esc_url( add_query_arg( 'orderby', 'date', $si5bip_loja ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- wp:navigation-link {"label":"<?php esc_attr_e( 'Mais vendidos', 'si5-bip' ); ?>","url":"<?php echo esc_url( add_query_arg( 'orderby', 'popularity', $si5bip_loja ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
<!-- /wp:navigation --><!-- wp:si5bip/vantagens /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
