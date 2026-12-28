<?php
/**
 * Title: Faixa: bipe o produto
 * Slug: si5-bip/faixa-bip
 * Categories: si5-bip
 */
defined( 'ABSPATH' ) || exit;
?>
<?php if ( si5_bip_completo() ) : ?>
<!-- wp:group {"align":"wide","className":"bip-faixa bip-secao","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide bip-faixa bip-secao"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading"><?php esc_html_e( 'Acabou em casa? Bipe a embalagem.', 'si5-bip' ); ?></h2>
<!-- /wp:heading --><!-- wp:paragraph -->
<p><?php esc_html_e( 'Digite ou leia o código de barras e vá direto para o produto.', 'si5-bip' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --><!-- wp:si5bip/busca {"dica":"7891234567890"} /--></div>
<!-- /wp:group -->
<?php endif; ?>
