<?php get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
  <?php
  // Pega a categoria do produto (use a taxonomia padrão 'category' ou troque pelo slug da sua taxonomia customizada)
  $terms     = get_the_terms(get_the_ID(), 'category');
  $term_obj  = (!empty($terms) && !is_wp_error($terms)) ? $terms[0] : null;
  $cat_slug  = $term_obj ? $term_obj->slug : 'hematomas'; // fallback
  $cat_name  = $term_obj ? $term_obj->name : '';

  // Campos do ACF Pro
  $subtitulo_hero   = get_field('subtitulo_hero');
  $texto_legal_hero = get_field('texto_legal_hero');
  $titulo_sobre     = get_field('titulo_sobre') ?: 'Sobre o Produto';
  $nota_sobre       = get_field('nota_rodape_sobre');
  $como_usar        = get_field('como_usar_texto');
  $sku_api          = get_field('produto_sku_api');
  ?>

  <!-- A classe tema-{$cat_slug} controla todas as cores da página automaticamente -->
  <main class="single-product-page theme--<?php echo esc_attr($cat_slug); ?>">

    <!-- 1. Breadcrumb -->
    <section class="product-breadcrumb-bar">
      <div class="container">
        <nav aria-label="breadcrumb" class="page-breadcrumb">
          <ol class="breadcrumb-list">
            <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
            <li class="separator">&gt;</li>
            <li><a href="<?php echo esc_url(home_url('/onde-comprar/')); ?>">Produtos</a></li>
            <li class="separator">&gt;</li>
            <li class="current" aria-current="page"><?php the_title(); ?></li>
          </ol>
        </nav>
      </div>
    </section>

    <!-- 2. Hero / Cabeçalho do Produto -->
    <section class="product-hero-section">
      <div class="container hero-grid">
        
        <div class="hero-image-col">
          <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('large', ['class' => 'product-hero-img']); ?>
          <?php endif; ?>
        </div>

        <div class="hero-info-col">
          <h1 class="hero-title"><?php the_title(); ?></h1>

          <?php if ($subtitulo_hero) : ?>
            <p class="hero-subtitle"><?php echo esc_html($subtitulo_hero); ?></p>
          <?php endif; ?>

          <!-- Tags do ACF Repeater -->
          <?php if (have_rows('tags_hero')) : ?>
            <div class="hero-tags">
              <?php while (have_rows('tags_hero')) : the_row(); 
                $tag_texto = get_sub_field('texto_tag');
                $tag_cor   = get_sub_field('cor_tag') ?: 'primaria';
              ?>
                <span class="hero-tag tag--<?php echo esc_attr($tag_cor); ?>">
                  <?php echo esc_html($tag_texto); ?>
                </span>
              <?php endwhile; ?>
            </div>
          <?php endif; ?>

          <!-- Botão que desce suavemente até a seção das farmácias -->
          <a href="#onde-comprar-produto" class="btn-hero-buy js-scroll-to-buy">
            Onde Comprar
          </a>

          <?php if ($texto_legal_hero) : ?>
            <p class="hero-legal"><?php echo esc_html($texto_legal_hero); ?></p>
          <?php endif; ?>
        </div>

      </div>
    </section>

    <!-- 3. Banner Colorido "Sobre o Produto" (ACF Repeater) -->
    <section class="product-about-banner">
      <div class="container">
        <h2 class="about-banner-title"><?php echo esc_html($titulo_sobre); ?></h2>

        <?php if (have_rows('diferenciais')) : ?>
          <div class="about-features-grid">
            <?php while (have_rows('diferenciais')) : the_row();
              $icone = get_sub_field('icone');
              $texto = get_sub_field('texto');
            ?>
              <div class="feature-item">
                <?php if ($icone) : ?>
                  <div class="feature-icon-circle">
                    <img src="<?php echo esc_url($icone['url']); ?>" alt="<?php echo esc_attr($icone['alt']); ?>">
                  </div>
                <?php endif; ?>
                <p class="feature-text"><?php echo esc_html($texto); ?></p>
              </div>
            <?php endwhile; ?>
          </div>
        <?php endif; ?>

        <?php if ($nota_sobre) : ?>
          <p class="about-banner-footnote"><?php echo esc_html($nota_sobre); ?></p>
        <?php endif; ?>
      </div>
    </section>

    <!-- 4. Seção "Como Usar" (ACF) -->
    <?php if ($como_usar) : ?>
      <section class="product-how-to-use">
        <div class="container">
          <h2 class="section-heading-colored">Como Usar</h2>
          <div class="how-to-use-content">
            <?php echo wp_kses_post($como_usar); ?>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <!-- 5. Seção de Dúvidas (Reaproveitada da página de Dúvidas, sem filtro de categoria) -->
    <section class="product-faq-section">
      <div class="container faq-narrow-container">
        <h2 class="faq-section-title">Dúvidas</h2>

        <!-- Faixa de Busca -->
        <form id="faqAjaxSearchForm" class="faq-search-form" autocomplete="off">
          <div class="search-input-box">
            <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="11" cy="11" r="8"></circle>
              <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
            </svg>
            <input type="text" id="faqSearchInput" placeholder="Buscar dúvidas..." aria-label="Buscar dúvidas">
          </div>
          <button type="submit" class="btn-faq-search">Buscar</button>
        </form>

        <?php
        $faq_query = new WP_Query([
          'post_type'      => 'duvida',
          'posts_per_page' => -1,
          'orderby'        => 'menu_order',
          'order'          => 'ASC'
        ]);
        ?>

        <div class="results-meta">
          <span id="faqResultsCount">Resultados (<?php echo $faq_query->found_posts; ?>)</span>
          <span id="faqLoadingIndicator" class="loading-spinner" style="display: none;">Buscando...</span>
        </div>

        <div class="accordion faq-accordion-list" id="hirudoidFaqAccordion">
          <?php if ($faq_query->have_posts()) : 
            $i = 0;
            while ($faq_query->have_posts()) : $faq_query->the_post();
              $i++;
              $is_first    = ($i === 1);
              $collapse_id = 'faqCollapse-' . get_the_ID();
              $heading_id  = 'faqHeading-' . get_the_ID();
          ?>
            <div class="accordion-item">
              <h2 class="accordion-header" id="<?php echo $heading_id; ?>">
                <button 
                  class="accordion-button <?php echo $is_first ? '' : 'collapsed'; ?>" 
                  type="button" 
                  data-bs-toggle="collapse" 
                  data-bs-target="#<?php echo $collapse_id; ?>" 
                  aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>" 
                  aria-controls="<?php echo $collapse_id; ?>"
                >
                  <span class="question-text"><?php the_title(); ?></span>
                  <span class="chevron-circle">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                      <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                  </span>
                </button>
              </h2>
              <div 
                id="<?php echo $collapse_id; ?>" 
                class="accordion-collapse collapse <?php echo $is_first ? 'show' : ''; ?>" 
                aria-labelledby="<?php echo $heading_id; ?>" 
                data-bs-parent="#hirudoidFaqAccordion"
              >
                <div class="accordion-body">
                  <?php the_content(); ?>
                </div>
              </div>
            </div>
          <?php endwhile; wp_reset_postdata(); endif; ?>
        </div>
      </div>
    </section>

    <!-- 6. Seção "Onde Comprar este produto" (Carregada via API) -->
    <section id="onde-comprar-produto" class="product-buy-section">
      <div class="container">
        <h2 class="section-heading-colored">Onde Comprar este produto</h2>
        <p class="buy-section-subtitle">Escolha sua farmácia de preferência para comprar online.</p>

        <!-- Container preenchido via JS com o retorno da API -->
        <div id="productPharmaciesGrid" class="pharmacies-grid" data-sku="<?php echo esc_attr($sku_api); ?>">
          <p class="loading-pharmacies">Carregando farmácias parceiras...</p>
        </div>

        <!-- Botão opcional para abrir o modal "Onde você quer comprar?" -->
        <div class="text-center" style="margin-top: 24px;">
          <button type="button" class="btn-open-buy-modal" data-bs-toggle="modal" data-bs-target="#buyProductModal">
            Ver todas as opções de compra
          </button>
        </div>
      </div>
    </section>

    <!-- 7. Seção "Conteúdo Relacionado" (Posts da mesma categoria do produto) -->
    <section class="product-related-blog">
      <div class="container">
        <h2 class="section-heading-colored">Conteúdo Relacionado</h2>

        <div class="related-blog-grid">
          <?php
          $blog_args = [
            'post_type'      => 'post',
            'posts_per_page' => 3,
            'post_status'    => 'publish',
          ];
          if ($term_obj) {
            $blog_args['category_name'] = $cat_slug;
          }

          $blog_query = new WP_Query($blog_args);

          if ($blog_query->have_posts()) :
            while ($blog_query->have_posts()) : $blog_query->the_post();
          ?>
              <article class="related-blog-card">
                <a href="<?php the_permalink(); ?>" class="card-thumb">
                  <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('medium_large'); ?>
                  <?php endif; ?>
                </a>
                <div class="card-body">
                  <?php if ($cat_name) : ?>
                    <span class="cat-badge"><?php echo esc_html($cat_name); ?></span>
                  <?php endif; ?>
                  <h3 class="card-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                  </h3>
                  <p class="card-excerpt">
                    <?php echo wp_trim_words(get_the_excerpt(), 16, '...'); ?>
                  </p>
                  <a href="<?php the_permalink(); ?>" class="read-more-link">Ler mais &rarr;</a>
                </div>
              </article>
          <?php
            endwhile;
            wp_reset_postdata();
          endif;
          ?>
        </div>
      </div>
    </section>

  </main>

  <!-- 8. Modal Bootstrap: "Onde você quer comprar?" -->
  <div class="modal fade buy-modal" id="buyProductModal" tabindex="-1" aria-labelledby="buyProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h3 class="modal-title" id="buyProductModalLabel">Onde você quer comprar?</h3>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
        </div>

        <div class="modal-body">
          <!-- Resumo do Produto -->
          <div class="modal-product-summary">
            <div class="summary-img">
              <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('medium'); ?>
              <?php endif; ?>
            </div>
            <div class="summary-info">
              <h4><?php the_title(); ?></h4>
              <?php if ($subtitulo_hero) : ?>
                <p><?php echo esc_html(wp_trim_words($subtitulo_hero, 6, '')); ?></p>
              <?php endif; ?>
            </div>
          </div>

          <p class="modal-instruction">Selecione uma farmácia parceira para continuar.</p>

          <!-- Grid de Farmácias dentro do Modal (preenchido via mesma API) -->
          <div id="modalPharmaciesGrid" class="modal-pharmacies-grid">
            <!-- Itens renderizados via JS -->
          </div>

          <p class="modal-disclaimer">
            Você será redirecionado ao site da farmácia selecionada. Disponibilidade e entrega são de responsabilidade da drogaria.
          </p>
        </div>
      </div>
    </div>
  </div>

  <!-- Configurações de API para o JS -->
  <script>
    const WP_API_CONFIG = {
      endpoint: '<?php echo esc_url(rest_url('wp/v2/duvidas')); ?>',
      pharmaciesApi: 'https://sua-api.com.br/farmacias' // Troque pelo endpoint real da sua API
    };
  </script>

<?php endwhile; endif; ?>

<?php get_footer(); ?>