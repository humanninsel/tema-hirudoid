<?php
/* Template Name: Página de Dúvidas */
get_header();

// Chama a seção reutilizável de Título e Trilho de páginas
get_template_part('page-header');
?>

<main class="faq-page-main">
  <!-- Faixa de Busca -->
  <section class="faq-search-band">
    <div class="container">
      <form id="faqAjaxSearchForm" class="faq-search-form" autocomplete="off">
        <div class="search-input-box">
          <svg class="search-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
          <input 
            type="text" 
            id="faqSearchInput" 
            placeholder="Buscar dúvidas..." 
            aria-label="Buscar dúvidas"
          >
        </div>
        <button type="submit" class="btn-faq-search">Buscar</button>
      </form>
    </div>
  </section>

  <!-- Seção de Resultados e Acordeões -->
  <section class="faq-results-section">
    <div class="container faq-narrow-container">
      
      <?php
      // Carga inicial via PHP (SEO friendly + carregamento instantâneo)
      $args = array(
          'post_type'      => 'duvida',
          'posts_per_page' => -1,
          'orderby'        => 'menu_order',
          'order'          => 'ASC'
      );
      $faq_query = new WP_Query($args);
      $total_posts = $faq_query->found_posts;
      ?>

      <!-- Contador de Resultados -->
      <div class="results-meta">
        <span id="faqResultsCount">Resultados (<?php echo $total_posts; ?>)</span>
        <span id="faqLoadingIndicator" class="loading-spinner" style="display: none;">Buscando...</span>
      </div>

      <!-- Lista de Acordeões (Bootstrap 5) -->
      <div class="accordion faq-accordion-list" id="hirudoidFaqAccordion">
        <?php if ($faq_query->have_posts()) : 
            $i = 0;
            while ($faq_query->have_posts()) : $faq_query->the_post();
                $i++;
                $is_first    = ($i === 1); // Primeiro item inicia aberto conforme layout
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
        <?php endwhile; wp_reset_postdata(); ?>
        <?php else : ?>
          <p class="empty-message">Nenhuma dúvida cadastrada no momento.</p>
        <?php endif; ?>
      </div>

    </div>
  </section>
</main>

<!-- Passa a URL base da API REST para o JavaScript -->
<script>
  const WP_API_CONFIG = {
    endpoint: '<?php echo esc_url(rest_url('wp/v2/duvidas')); ?>'
  };
</script>

<?php get_footer(); ?>