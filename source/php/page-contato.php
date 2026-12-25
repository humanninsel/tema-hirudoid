<?php
/* Template Name: Página de Contato */
get_header();

// Chama a seção reutilizável de Título e Trilho de páginas (Home > Contato)
get_template_part('page-header');
?>

<main class="contact-page-main">
  
  <!-- Seção 1: Formulário Centralizado "Fale Conosco" -->
  <section class="contact-form-section">
    <div class="container contact-narrow-container">
      
      <div class="section-heading text-center">
        <h2 class="section-title">Fale Conosco</h2>
        <p class="section-subtitle">
          Deseja tirar uma dúvida sobre o nosso medicamento?<br>
          Entre em contato:
        </p>
      </div>

      <!-- Shororio) -->
      <div class="cf7-wrapper">
        <?php echo do_shortcode('[contact-form-7 id="146e31c" title="Formulário de contato 1"]'); ?>
      </div>

    </div>
  </section>

  <!-- Seção 2: Outros Canais de Atendimento -->
  <section class="contact-channels-section">
    <div class="container contact-narrow-container">
      
      <h3 class="channels-title">
        Caso prefira, você também pode utilizar outro canal de atendimento<br>
        para entrar em contato conosco:
      </h3>

      <div class="channels-grid">
        <!-- Canal Telefone -->
        <div class="channel-item">
          <div class="channel-icon-circle">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
            </svg>
          </div>
          <div class="channel-info">
            <span class="channel-label">Telefone</span>
            <a href="tel:08000556596" class="channel-value">0800 055 65 96</a>
          </div>
        </div>

        <!-- Canal E-mail -->
        <div class="channel-item">
          <div class="channel-icon-circle">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="12" r="4"></circle>
              <path d="M16 8v5a3 3 0 0 0 6 0v-1a10 10 0 1 0-3.92 7.94"></path>
            </svg>
          </div>
          <div class="channel-info">
            <span class="channel-label">E-mail</span>
            <a href="mailto:sac@daiichisankyo.com" class="channel-value">sac@daiichisankyo.com</a>
          </div>
        </div>
      </div>

    </div>
  </section>

</main>

<?php get_footer(); ?>