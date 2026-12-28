<?php
/**
 * Title: Rodapé da loja
 * Slug: si5-bip/rodape
 * Categories: si5-bip
 */
defined( 'ABSPATH' ) || exit;
?>
<?php
$si5bip_p    = fn( $x ) => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( $x ) : home_url( '/' );
$si5bip_loja = $si5bip_p( 'shop' );
$si5bip_conta = fn( $e ) => function_exists( 'wc_get_account_endpoint_url' ) ? wc_get_account_endpoint_url( $e ) : home_url( '/' );
$si5bip_marcas = function_exists( 'si5bip_paginas' ) ? ( si5bip_paginas()['marcas'] ?? null ) : null;
$si5bip_marcas = $si5bip_marcas && 'publish' === $si5bip_marcas->post_status ? get_permalink( $si5bip_marcas ) : '';
?>
<!-- wp:group {"align":"full","className":"bip-rodape","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull bip-rodape"><!-- wp:group {"align":"wide","className":"bip-rodape__col","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide bip-rodape__col"><!-- wp:group {"className":"bip-rodape__marca","layout":{"type":"default"}} -->
<div class="wp-block-group bip-rodape__marca"><!-- wp:site-logo {"width":220} /--><!-- wp:site-title {"level":0} /--><!-- wp:site-tagline /--><!-- wp:si5bip/redes /--></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Comprar', 'si5-bip' ); ?></h2>
<!-- /wp:heading --><!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( $si5bip_loja ); ?>"><?php esc_html_e( 'Todos os produtos', 'si5-bip' ); ?></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="<?php echo esc_url( add_query_arg( 'orderby', 'date', $si5bip_loja ) ); ?>"><?php esc_html_e( 'Novidades', 'si5-bip' ); ?></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="<?php echo esc_url( add_query_arg( 'orderby', 'popularity', $si5bip_loja ) ); ?>"><?php esc_html_e( 'Mais vendidos', 'si5-bip' ); ?></a></li>
<!-- /wp:list-item --><?php if ( $si5bip_marcas ) : ?><!-- wp:list-item -->
<li><a href="<?php echo esc_url( $si5bip_marcas ); ?>"><?php esc_html_e( 'Marcas', 'si5-bip' ); ?></a></li>
<!-- /wp:list-item --><?php endif; ?></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Minha conta', 'si5-bip' ); ?></h2>
<!-- /wp:heading --><!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><a href="<?php echo esc_url( $si5bip_p( 'myaccount' ) ); ?>"><?php esc_html_e( 'Entrar ou criar conta', 'si5-bip' ); ?></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="<?php echo esc_url( $si5bip_conta( 'orders' ) ); ?>"><?php esc_html_e( 'Meus pedidos', 'si5-bip' ); ?></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="<?php echo esc_url( $si5bip_conta( 'edit-address' ) ); ?>"><?php esc_html_e( 'Endereços', 'si5-bip' ); ?></a></li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li><a href="<?php echo esc_url( $si5bip_p( 'cart' ) ); ?>"><?php esc_html_e( 'Carrinho', 'si5-bip' ); ?></a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:si5bip/paginas /--></div>
<!-- /wp:group -->

<!-- wp:si5bip/empresa {"align":"wide"} /-->

<!-- wp:group {"align":"wide","className":"bip-rodape__pe","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide bip-rodape__pe"><!-- wp:paragraph -->
<p>© <?php echo esc_html( wp_date( 'Y' ) . ' ' . get_bloginfo( 'name' ) ); ?></p>
<!-- /wp:paragraph -->
<?php echo si5_bip_selo(); // phpcs:ignore WordPress.Security.EscapeOutput — credito do tema, removivel editando este rodape ?></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
