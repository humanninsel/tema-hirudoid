<?php

  show_admin_bar(false);



  add_theme_support('post-thumbnails');



  function replace_core_jquery_version()

  {

      wp_deregister_script('jquery');

      // Change the URL if you want to load a local copy of jQuery from your own server.

      wp_register_script('jquery', "https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js", array(), '3.4.1');

  }

  add_action('wp_enqueue_scripts', 'replace_core_jquery_version');







function custom_excerpt_length( $length ) {

    

	return 15;

}

add_filter( 'excerpt_length', 'custom_excerpt_length', 999 );



    

/**
 * Registra o Custom Post Type 'produtos' e a taxonomia 'categoria_produto'.
 */
function tema_registrar_produtos_e_taxonomia() {
	register_post_type('produtos', array(
		'labels' => array(
			'name'               => 'Produtos',
			'singular_name'      => 'Produto',
			'menu_name'          => 'Produtos',
			'add_new'            => 'Adicionar Novo',
			'add_new_item'       => 'Adicionar Novo Produto',
			'edit_item'          => 'Editar Produto',
			'new_item'           => 'Novo Produto',
			'view_item'          => 'Ver Produto',
			'search_items'       => 'Buscar Produtos',
			'not_found'          => 'Nenhum produto encontrado',
			'not_found_in_trash' => 'Nenhum produto encontrado na lixeira',
		),
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'has_archive'        => true,
		'menu_icon'          => 'dashicons-products',
		'supports'           => array('title', 'editor', 'thumbnail'),
		'rewrite'            => array('slug' => 'produtos'),
	));

	register_taxonomy('categoria_produto', array('produtos'), array(
		'labels' => array(
			'name'              => 'Categorias de Produtos',
			'singular_name'     => 'Categoria de Produto',
			'search_items'      => 'Buscar Categorias',
			'all_items'         => 'Todas as Categorias',
			'parent_item'       => 'Categoria Pai',
			'parent_item_colon' => 'Categoria Pai:',
			'edit_item'         => 'Editar Categoria',
			'update_item'       => 'Atualizar Categoria',
			'add_new_item'      => 'Adicionar Nova Categoria',
			'new_item_name'     => 'Nova Categoria',
			'menu_name'         => 'Categorias',
		),
		'hierarchical'      => true,
		'public'            => true,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'query_var'         => true,
		'rewrite'           => array('slug' => 'categoria-produto'),
	));
}
add_action('init', 'tema_registrar_produtos_e_taxonomia');

/**
 * Registra os campos ACF locais para o CPT 'produtos'.
 */
function tema_registrar_acf_produtos() {
	if (!function_exists('acf_add_local_field_group')) {
		return;
	}

	acf_add_local_field_group(array(
		'key'    => 'group_produtos_info',
		'title'  => 'Informações do Produto',
		'fields' => array(
			// ==========================================
			// SEUS CAMPOS ORIGINAIS
			// ==========================================
			array(
				'key'   => 'field_produto_tag',
				'label' => 'Tag do Produto',
				'name'  => 'tag_produto',
				'type'  => 'text',
			),
			array(
				'key'       => 'field_produto_mensagem',
				'label'     => 'Mensagem do Produto',
				'name'      => 'mensagem_produto',
				'type'      => 'textarea',
				'rows'      => 3,
				'new_lines' => 'br',
			),

			// ==========================================
			// CABEÇALHO (HERO)
			// ==========================================
			array(
				'key'       => 'field_subtitulo_hero',
				'label'     => 'Subtítulo do Hero',
				'name'      => 'subtitulo_hero',
				'type'      => 'textarea',
				'rows'      => 3,
				'new_lines' => 'br',
			),
			array(
				'key'          => 'field_tags_hero',
				'label'        => 'Tags do Hero',
				'name'         => 'tags_hero',
				'type'         => 'repeater',
				'layout'       => 'table',
				'button_label' => 'Adicionar Tag',
				'sub_fields'   => array(
					array(
						'key'   => 'field_tags_hero_texto',
						'label' => 'Texto da Tag',
						'name'  => 'texto_tag',
						'type'  => 'text',
					),
					array(
						'key'           => 'field_tags_hero_cor',
						'label'         => 'Cor da Tag',
						'name'          => 'cor_tag',
						'type'          => 'select',
						'choices'       => array(
							'primaria'   => 'Primária (cor da categoria)',
							'secundaria' => 'Secundária (cinza)',
						),
						'default_value' => 'primaria',
					),
				),
			),
			array(
				'key'   => 'field_texto_legal_hero',
				'label' => 'Texto Legal (abaixo do botão Onde Comprar)',
				'name'  => 'texto_legal_hero',
				'type'  => 'text',
			),

			// ==========================================
			// BANNER COLORIDO ("SOBRE O PRODUTO")
			// ==========================================
			array(
				'key'           => 'field_titulo_sobre',
				'label'         => 'Título do Banner (Sobre o Produto)',
				'name'          => 'titulo_sobre',
				'type'          => 'text',
				'default_value' => 'Sobre o Produto',
			),
			array(
				'key'          => 'field_diferenciais',
				'label'        => 'Diferenciais (Banner Colorido)',
				'name'         => 'diferenciais',
				'type'         => 'repeater',
				'layout'       => 'block',
				'button_label' => 'Adicionar Diferencial',
				'sub_fields'   => array(
					array(
						'key'           => 'field_diferenciais_icone',
						'label'         => 'Ícone',
						'name'          => 'icone',
						'type'          => 'image',
						'return_format' => 'array',
						'preview_size'  => 'thumbnail',
						'library'       => 'all',
					),
					array(
						'key'   => 'field_diferenciais_texto',
						'label' => 'Texto',
						'name'  => 'texto',
						'type'  => 'textarea',
						'rows'  => 2,
					),
				),
			),
			array(
				'key'   => 'field_nota_rodape_sobre',
				'label' => 'Nota de Rodapé do Banner',
				'name'  => 'nota_rodape_sobre',
				'type'  => 'text',
			),

			// ==========================================
			// COMO USAR
			// ==========================================
			array(
				'key'          => 'field_como_usar_texto',
				'label'        => 'Como Usar',
				'name'         => 'como_usar_texto',
				'type'         => 'wysiwyg',
				'tabs'         => 'all',
				'toolbar'      => 'basic',
				'media_upload' => 0,
			),

			// ==========================================
			// REPEATER DE SKUs E VARIAÇÕES (PARA API)
			// ==========================================
			array(
				'key'          => 'field_skus_produto',
				'label'        => 'SKUs e Variações do Produto',
				'name'         => 'skus_produto',
				'type'         => 'repeater',
				'layout'       => 'table',
				'button_label' => 'Adicionar SKU / Variação',
				'sub_fields'   => array(
					array(
						'key'         => 'field_sku_codigo',
						'label'       => 'SKU / EAN',
						'name'        => 'sku',
						'type'        => 'text',
						'placeholder' => 'Ex: 7891234567890',
					),
					array(
						'key'         => 'field_sku_variacao',
						'label'       => 'Variação',
						'name'        => 'variacao',
						'type'        => 'text',
						'placeholder' => 'Ex: Bisnaga 40g',
					),
				),
			),
		),
		'location' => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'produtos',
				),
			),
		),
	));
}
add_action('acf/init', 'tema_registrar_acf_produtos');

/**
 * Renderiza o card de um produto dentro do loop de 'produtos'.
 */
function tema_render_produto_card() {
	$categorias = get_the_terms(get_the_ID(), 'categoria_produto');
	$categoria_slugs = array();
	$categoria_classes = '';
	if (!empty($categorias) && !is_wp_error($categorias)) {
		$categoria_slugs = array_map('sanitize_html_class', wp_list_pluck($categorias, 'slug'));
		$categoria_classes = ' ' . implode(' ', $categoria_slugs);
	}

	$tag_produto = function_exists('get_field') ? get_field('tag_produto') : '';
	$mensagem_produto = function_exists('get_field') ? get_field('mensagem_produto') : '';
	?>
	<div class="produto-card<?= esc_attr($categoria_classes) ?>" data-produto-id="<?= esc_attr(get_the_ID()) ?>" data-categoria="<?= esc_attr(implode(' ', $categoria_slugs)) ?>">
		<div class="cabecalho-produto">
			<?php if (has_post_thumbnail()) : ?>
				<?php the_post_thumbnail('full', array('class' => 'img-fluid')); ?>
			<?php endif; ?>
		</div>
		<?php if ($tag_produto) : ?>
			<div class="tag-produto"><?= esc_html($tag_produto) ?></div>
		<?php endif; ?>
		<h2 class="titulo-produto"><?php the_title(); ?></h2>
		<?php if ($mensagem_produto) : ?>
			<p class="mensagem-produto"><?= wp_kses_post($mensagem_produto) ?></p>
		<?php endif; ?>
		<div class="botoes">
			<a href="<?php the_permalink(); ?>" class="btn-cta saiba-mais">Saiba mais</a>
			<button type="button" class="btn-cta btn-onde-comprar" aria-expanded="false">Onde comprar</button>
		</div>
	</div>
	<?php
}

function registrar_cpt_duvidas() {
    $labels = array(
        'name'               => 'Dúvidas',
        'singular_name'      => 'Dúvida',
        'menu_name'          => 'Dúvidas Frequentes',
        'add_new'            => 'Adicionar Nova',
        'add_new_item'       => 'Adicionar Nova Dúvida',
        'edit_item'          => 'Editar Dúvida',
        'new_item'           => 'Nova Dúvida',
        'view_item'          => 'Ver Dúvida',
        'search_items'       => 'Buscar Dúvidas',
        'not_found'          => 'Nenhuma dúvida encontrada',
        'not_found_in_trash' => 'Nenhuma dúvida na lixeira'
    );

    $args = array(
        'labels'              => $labels,
        'public'              => true,
        'has_archive'         => false,
        'publicly_queryable'  => true,
        'show_ui'             => true,
        'show_in_menu'        => true,
        'show_in_rest'        => true, // OBRIGATÓRIO para funcionar na API REST
        'rest_base'           => 'duvidas', // Endpoint: /wp-json/wp/v2/duvidas
        'menu_icon'           => 'dashicons-editor-help',
        'supports'            => array('title', 'editor', 'page-attributes'),
    );

    register_post_type('duvida', $args);
}
add_action('init', 'registrar_cpt_duvidas');
?>

