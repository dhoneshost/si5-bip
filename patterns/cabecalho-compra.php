<?php
/**
 * Title: Cabeçalho da finalização
 * Slug: si5-bip/cabecalho-compra
 * Inserter: false
 */
defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"tagName":"header","align":"full","className":"bip-topo bip-topo--compra","layout":{"type":"constrained"}} -->
<header class="wp-block-group alignfull bip-topo bip-topo--compra"><!-- wp:group {"align":"wide","className":"bip-topo__1","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide bip-topo__1"><!-- wp:group {"className":"bip-nome","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group bip-nome"><!-- wp:site-logo {"width":140} /--><!-- wp:site-title {"level":0} /--></div>
<!-- /wp:group --><!-- wp:paragraph -->
<p><a href="<?php echo esc_url( function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' ) ); ?>"><?php esc_html_e( 'Voltar ao carrinho', 'si5-bip' ); ?></a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></header>
<!-- /wp:group -->
