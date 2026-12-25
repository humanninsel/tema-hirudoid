<?php
/* Template Name: Home Humann */
the_post();

get_header(); ?>



<div class="banner-home">

  <?php if (have_rows('banners')): ?>


    <div class="d-block w-100">

      <div class="carrossell-banner">

        <?php while (have_rows('banners')):
          the_row();

          $image = get_sub_field('imagem_desktop');
          $imagemMobile = get_sub_field('imagem_mobile');
          $link = get_sub_field('link');

          ?>

          <div class="item">

            <a href="<?= $link ?>"><img src="<?= $image ?>" alt="" class="img-fluid d-none d-lg-block"></a>
            <a href="<?= $link ?>"><img src="<?= $imagemMobile ?>" alt="" class="img-fluid d-lg-none"></a>

          </div>

        <?php endwhile; ?>

      </div>

    </div>

  <?php endif; ?>

</div>

<section class="familiaHirudoid" id="familia">
  <div class="container">
    <div class="tag">Família HIRUDOID<sup>®</sup></div>
    <h2 class="titulo">Cuidado que acompanha gerações.</h2>
    <p class="subtitulo">Hirudoid® faz parte da rotina de cuidado de milhões de pessoas, com uma linha desenvolvida para
      diferentes necessidades e momentos.</p>
    <?php
    $produtos = new WP_Query(array(
      'post_type'      => 'produtos',
      'posts_per_page' => -1,
      'post_status'    => 'publish',
    ));
    ?>

    <div class="produtos d-lg-none">
      <div class="carrosel-produtos">
        <?php if ($produtos->have_posts()): ?>
          <?php while ($produtos->have_posts()): $produtos->the_post(); ?>
            <div class="item">
              <?php tema_render_produto_card(); ?>
            </div>
          <?php endwhile; ?>
          <?php $produtos->rewind_posts(); ?>
        <?php endif; ?>
      </div>
    </div>

    <div class="produtos d-none d-lg-block">
      <div class="row">
        <?php if ($produtos->have_posts()): ?>
          <?php while ($produtos->have_posts()): $produtos->the_post(); ?>
            <div class="col-lg-3">
              <?php tema_render_produto_card(); ?>
            </div>
          <?php endwhile; ?>
          <?php wp_reset_postdata(); ?>
        <?php endif; ?>
      </div>
    </div>

    <div id="produtoOndeComprarPopup" class="produto-popup" popover="auto" role="dialog" aria-modal="false" aria-labelledby="popupProdutoTitulo">
      <button type="button" class="produto-popup-close" aria-label="Fechar popup">
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" aria-hidden="true">
          <path d="M2 2L12 12M12 2L2 12" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" />
        </svg>
      </button>

      <div class="produto-popup-card">
        <div class="cabecalho-produto">
          <img src="" alt="" class="img-fluid popup-produto-img">
        </div>
        <div class="tag-produto popup-produto-tag"></div>
        <h2 class="titulo-produto popup-produto-titulo" id="popupProdutoTitulo"></h2>
        <p class="mensagem-produto popup-produto-mensagem"></p>

        <div class="farmacias-lista" aria-label="Farmácias disponíveis">
          <?php
          $farmacias_placeholder = array(
            array('nome' => 'Droga Raia', 'cor' => '#E30613', 'sigla' => 'DR', 'preco' => 'R$ 29,90'),
            array('nome' => 'Drogasil', 'cor' => '#D9252A', 'sigla' => 'DG', 'preco' => 'R$ 31,50'),
            array('nome' => 'Pague Menos', 'cor' => '#0056A6', 'sigla' => 'PM', 'preco' => 'R$ 28,40'),
            array('nome' => 'Drogaria SP', 'cor' => '#0071BC', 'sigla' => 'SP', 'preco' => 'R$ 30,90'),
            array('nome' => 'Panvel', 'cor' => '#004A99', 'sigla' => 'PV', 'preco' => 'R$ 32,00'),
            array('nome' => 'Venancio', 'cor' => '#E65100', 'sigla' => 'VN', 'preco' => 'R$ 29,50'),
            array('nome' => 'Pacheco', 'cor' => '#008BE0', 'sigla' => 'PC', 'preco' => 'R$ 30,20'),
            array('nome' => 'Araujo', 'cor' => '#0066B3', 'sigla' => 'AR', 'preco' => 'R$ 31,90'),
          );
          foreach ($farmacias_placeholder as $farmacia):
          ?>
            <a href="#" class="farmacia-btn" target="_blank" rel="noopener noreferrer">
              <span class="farmacia-logo">
                <span class="farmacia-logo-mark" style="--farmacia-cor: <?= esc_attr($farmacia['cor']) ?>;" aria-hidden="true"><?= esc_html($farmacia['sigla']) ?></span>
                <span class="farmacia-logo-nome"><?= esc_html($farmacia['nome']) ?></span>
              </span>
              <span class="farmacia-preco"><?= esc_html($farmacia['preco']) ?></span>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="blog blog-home">
  <div class="container">
    <div class="tag">Conteúdo e Saúde</div>
    <h2 class="titulo">Blog</h2>
    <p class="subtitulo">Informativos e dicas de especialistas para o seu bem-estar.</p>
    <div class="lista-artigos">
      <div class="row">
         <?php
      $grid_args = [
        'post_type'      => 'post',
        'posts_per_page' => 6,
        'paged'          => $paged,
        'post_status'    => 'publish',
      ];
      if ($featured_id) {
        $grid_args['post__not_in'] = [$featured_id];
      }
      if ($current_cat) {
        $grid_args['cat'] = $current_cat->term_id;
      }

      $grid_query = new WP_Query($grid_args);

      if ($grid_query->have_posts()) :
      ?>
      <?php
          while ($grid_query->have_posts()) : $grid_query->the_post();
            $cats = get_the_category();
            $cat_name = !empty($cats) ? $cats[0]->name : '';
            $cat_slug = !empty($cats) ? $cats[0]->slug : '';
            $badge_class = isset($pill_colors[$cat_slug]) ? $pill_colors[$cat_slug] : 'pill-purple';
          ?>
        <div class="col-lg-4 mb-4">
          <div class="artigo categoria1">
            <div class="cabecalho">
              <img src="<?= the_post_thumbnail('large')  ?>" alt="<?= the_title(); ?>">
            </div>
            <div class="corpo">
              <div class="tag <?= esc_attr($badge_class) ?>" ><?= $cat_name ?></div>
              <h3 class="titulo-artigo">
                <?php the_title(); ?>
              </h3>
              <p class="resumo"><?php echo wp_trim_words(get_the_excerpt(), 28, '...'); ?></p>
              <a href="<?php the_permalink(); ?>" class="link-artigo">Leia mais <i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
        <?php
      endwhile;
      wp_reset_postdata();
    endif;
  ?>
      </div>
    </div>
    <a href="<?php echo home_url('/blog/'); ?>" class="btn-cta-blog">Ver todos os artigos</a>
  </div>
</section>





<?php get_footer() ?>