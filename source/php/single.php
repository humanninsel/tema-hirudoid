<?php get_header(); ?>

<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
  <?php
  // Pega a primeira categoria do post
  $categories = get_the_category();
  $cat_obj    = !empty($categories) ? $categories[0] : null;
  $cat_name   = $cat_obj ? $cat_obj->name : '';
  $cat_slug   = $cat_obj ? $cat_obj->slug : 'hematomas'; // Fallback padrão
  $cat_link   = $cat_obj ? get_category_link($cat_obj->term_id) : '#';

  // Configuração do Banner Dinâmico por Categoria de Produto
  $banners_config = [
    'hematomas' => [
      'class' => 'banner--hematomas',
      'title' => 'Hirudoid® Gel / Pomada',
      'text'  => 'Auxilia na absorção de hematomas e edemas, aliviando a dor e a sensação de peso após traumas e pancadas.',
      'img'   => get_template_directory_uri() . '/assets/img/produtos/hirudoid-hematomas.png',
      'link'  => home_url('/produto/hirudoid-hematomas/'),
    ],
    'varizes' => [
      'class' => 'banner--varizes',
      'title' => 'Hirudoid® Varizes',
      'text'  => 'Cuidado eficaz para os sintomas das varizes, ajudando a aliviar a dor, o inchaço e a sensação de pernas cansadas.',
      'img'   => get_template_directory_uri() . '/assets/img/produtos/hirudoid-varizes.png',
      'link'  => home_url('/produto/hirudoid-varizes/'),
    ],
    'infantil' => [
      'class' => 'banner--infantil',
      'title' => 'Hirudoid® Infantil',
      'text'  => 'Cuidado suave e eficaz para pequenos hematomas e batidas do dia a dia das crianças.',
      'img'   => get_template_directory_uri() . '/assets/img/produtos/hirudoid-infantil.png',
      'link'  => home_url('/produto/hirudoid-infantil/'),
    ],
    'revitaliza' => [
      'class' => 'banner--revitaliza',
      'title' => 'Hirudoid® Revitaliza',
      'text'  => 'Sensação de frescor, hidratação e alívio para pernas e pés cansados no dia a dia.',
      'img'   => get_template_directory_uri() . '/assets/img/produtos/hirudoid-revitaliza.png',
      'link'  => home_url('/produto/hirudoid-revitaliza/'),
    ],
  ];

  // Seleciona o banner correspondente ao slug da categoria (ou fallback para hematomas)
  $banner = isset($banners_config[$cat_slug]) ? $banners_config[$cat_slug] : $banners_config['hematomas'];

  // URL do blog para o breadcrumb
  $blog_url = get_permalink(get_option('page_for_posts')) ?: home_url('/blog');
  ?>

  <main class="single-article-page">

    <!-- 1. Cabeçalho do Artigo -->
    <article id="post-<?php the_ID(); ?>" <?php post_class('article-container'); ?>>
      
      <header class="article-header">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="page-breadcrumb">
          <ol class="breadcrumb-list">
            <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
            <li class="separator">&gt;</li>
            <li><a href="<?php echo esc_url($blog_url); ?>">Blog</a></li>
            <?php if ($cat_name) : ?>
              <li class="separator">&gt;</li>
              <li><a href="<?php echo esc_url($cat_link); ?>"><?php echo esc_html($cat_name); ?></a></li>
            <?php endif; ?>
            <li class="separator">&gt;</li>
            <li class="current" aria-current="page"><?php echo wp_trim_words(get_the_title(), 5, '...'); ?></li>
          </ol>
        </nav>

        <!-- Badge da Categoria -->
        <?php if ($cat_name) : ?>
          <a href="<?php echo esc_url($cat_link); ?>" class="article-badge badge--<?php echo esc_attr($cat_slug); ?>">
            <?php echo esc_html($cat_name); ?>
          </a>
        <?php endif; ?>

        <!-- Título -->
        <h1 class="article-title"><?php the_title(); ?></h1>

        <!-- Data e Tempo de Leitura -->
        <div class="article-meta">
          <span>Publicado em <?php echo get_the_date('d \d\e F \d\e Y'); ?></span>
        </div>

        <!-- Botões de Compartilhamento -->
        <div class="article-share">
          <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_permalink()); ?>" target="_blank" rel="noopener noreferrer" class="share-btn" aria-label="Compartilhar no Facebook">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path></svg>
          </a>
          <a href="https://api.whatsapp.com/send?text=<?php echo urlencode(get_the_title() . ' - ' . get_permalink()); ?>" target="_blank" rel="noopener noreferrer" class="share-btn" aria-label="Compartilhar no WhatsApp">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"></path></svg>
          </a>
          <button type="button" class="share-btn js-copy-link" data-url="<?php echo esc_url(get_permalink()); ?>" aria-label="Copiar link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg>
          </button>
        </div>
      </header>

      <!-- Imagem Destacada -->
      <?php if (has_post_thumbnail()) : ?>
        <div class="article-featured-image">
          <?php the_post_thumbnail('large'); ?>
        </div>
      <?php endif; ?>

      <!-- Conteúdo do Artigo -->
      <div class="article-content">
        <?php the_content(); ?>
      </div>

      <!-- 2. Banner Dinâmico do Produto (Antes das Referências) -->
      <section class="product-cta-banner <?php echo esc_attr($banner['class']); ?>">
        <div class="banner-image-col">
          <img src="<?php echo esc_url($banner['img']); ?>" alt="<?php echo esc_attr($banner['title']); ?>">
        </div>
        <div class="banner-content-col">
          <h3 class="banner-title"><?php echo esc_html($banner['title']); ?></h3>
          <p class="banner-text"><?php echo esc_html($banner['text']); ?></p>
          <a href="<?php echo esc_url($banner['link']); ?>" class="banner-btn">Saiba mais</a>
        </div>
      </section>

      <!-- 3. Referências (via Campo Personalizado / ACF 'referencias') -->
      <?php
      $referencias = get_field('referencias'); // Se usar ACF. Ou troque por get_post_meta(get_the_ID(), 'referencias', true);
      if (!empty($referencias)) : ?>
        <section class="article-references">
          <h4 class="references-title">Referências</h4>
          <div class="references-list">
            <?php echo wp_kses_post($referencias); ?>
          </div>
        </section>
      <?php endif; ?>

    </article>

    <!-- 4. Seção "Leia Também" (Posts Relacionados) -->
    <section class="related-posts-section">
      <div class="related-container">
        <div class="related-header">
          <div>
            <span class="related-eyebrow">Continue explorando</span>
            <h2 class="related-title">Leia Também</h2>
          </div>
          <a href="<?php echo esc_url($blog_url); ?>" class="related-all-link">Ver todos os artigos &rarr;</a>
        </div>

        <div class="related-grid">
          <?php
          $related_args = [
            'post_type'      => 'post',
            'posts_per_page' => 3,
            'post__not_in'   => [get_the_ID()],
            'orderby'        => 'date',
            'order'          => 'DESC',
          ];
          if ($cat_obj) {
            $related_args['cat'] = $cat_obj->term_id;
          }
          $related_query = new WP_Query($related_args);

          if ($related_query->have_posts()) :
            while ($related_query->have_posts()) : $related_query->the_post();
              $r_cats = get_the_category();
              $r_name = !empty($r_cats) ? $r_cats[0]->name : '';
              $r_slug = !empty($r_cats) ? $r_cats[0]->slug : 'hematomas';
          ?>
              <article class="related-card">
                <a href="<?php the_permalink(); ?>" class="related-thumb">
                  <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('medium_large'); ?>
                  <?php endif; ?>
                </a>
                <div class="related-body">
                  <?php if ($r_name) : ?>
                    <span class="article-badge badge--<?php echo esc_attr($r_slug); ?>">
                      <?php echo esc_html($r_name); ?>
                    </span>
                  <?php endif; ?>
                  <h3 class="related-card-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                  </h3>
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

<?php endwhile; endif; ?>

<script>
  document.addEventListener('DOMContentLoaded', () => {
    const copyBtn = document.querySelector('.js-copy-link');
    if (copyBtn) {
      copyBtn.addEventListener('click', () => {
        navigator.clipboard.writeText(copyBtn.dataset.url);
        copyBtn.style.opacity = '0.5';
        setTimeout(() => copyBtn.style.opacity = '1', 800);
      });
    }
  });
</script>

<?php get_footer(); ?>