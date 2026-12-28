<?php
defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'si5-bip', get_template_directory() . '/languages' );
	add_theme_support( 'woocommerce', array( 'thumbnail_image_width' => 480, 'single_image_width' => 900 ) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/tema.css' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'si5-bip', get_theme_file_uri( 'assets/css/tema.css' ), array(), wp_get_theme( get_template() )->get( 'Version' ) . '.' . filemtime( get_theme_file_path( 'assets/css/tema.css' ) ) );
} );

// a fonte aparece no primeiro texto da pagina: vale o preload
add_action( 'wp_head', function () {
	echo '<link rel="preload" as="font" type="font/woff2" crossorigin href="' . esc_url( get_theme_file_uri( 'assets/fonts/archivo.woff2' ) ) . '">' . "\n";
}, 2 );

add_action( 'init', function () {
	register_block_pattern_category( 'si5-bip', array( 'label' => 'SI5 Bip' ) );
} );

/** Recursos de vitrine do plugin SI5 Global disponiveis? */
function si5_bip_completo(): bool {
	return function_exists( 'si5bip_opcao' );
}

// convite (dispensavel) para instalar os plugins opcionais; nao bloqueia nada
add_action( 'admin_notices', function () {
	if ( si5_bip_completo() || ! current_user_can( 'install_plugins' ) || get_user_meta( get_current_user_id(), 'si5_bip_aviso', true ) ) {
		return;
	}
	$feito = wp_nonce_url( add_query_arg( 'si5_bip_aviso', '1' ), 'si5_bip_aviso' );
	printf(
		'<div class="notice notice-info is-dismissible"><p><strong>%s</strong> %s</p><p><a class="button button-primary" href="%s">%s</a> <a class="button-link" href="%s">%s</a></p></div>',
		esc_html__( 'Complete o tema SI5 Bip.', 'si5-bip' ),
		esc_html__( 'Com os plugins WooCommerce e SI5 Global voce ganha slides, busca pela camera, visualizacao rapida, favoritos e a etiqueta do produto.', 'si5-bip' ),
		esc_url( self_admin_url( 'plugin-install.php?tab=search&type=term&s=SI5+Global' ) ),
		esc_html__( 'Ver os plugins', 'si5-bip' ),
		esc_url( $feito ),
		esc_html__( 'Nao mostrar mais', 'si5-bip' )
	);
} );
add_action( 'admin_init', function () {
	if ( isset( $_GET['si5_bip_aviso'], $_GET['_wpnonce'] ) && wp_verify_nonce( sanitize_key( $_GET['_wpnonce'] ), 'si5_bip_aviso' ) ) {
		update_user_meta( get_current_user_id(), 'si5_bip_aviso', 1 );
		wp_safe_redirect( remove_query_arg( array( 'si5_bip_aviso', '_wpnonce' ) ) );
		exit;
	}
} );

/**
 * Credito do tema no rodape. E um unico link, comum e removivel:
 * para tirar, basta editar o padrao de rodape em Aparencia > Editor.
 */
function si5_bip_selo(): string {
	return '<p class="bip-selo">' . esc_html__( 'Loja feita com o tema', 'si5-bip' )
		. ' <a href="https://global.si5.com.br/" rel="nofollow">SI5&#160;Bip</a></p>';
}
