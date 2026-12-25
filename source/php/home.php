<?php
the_post();

get_header();

$paged = max(1, get_query_var('paged'), get_query_var('page'));
$blog_url = get_permalink(get_option('page_for_posts')) ?: home_url('/blog');
$current_cat = is_category() ? get_queried_object() : null;
?>



 <!-- 1. Cabeçalho Interno (Breadcrumb + Título) -->
  <section class="internal-page-header">
    <div class="container">
      <nav aria-label="breadcrumb" class="page-breadcrumb">
        <ol class="breadcrumb-list">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
          <li class="separator">&gt;</li>
          <?php if ($current_cat) : ?>
            <li><a href="<?php echo esc_url($blog_url); ?>">Blog</a></li>
            <li class="separator">&gt;</li>
            <li class="current" aria-current="page"><?php echo esc_html($current_cat->name); ?></li>
          <?php else : ?>
            <li class="current" aria-current="page">Blog</li>
          <?php endif; ?>
        </ol>
      </nav>

      <h1 class="page-main-title">
        <?php echo $current_cat ? esc_html($current_cat->name) : 'Blog Hirudoid'; ?>
      </h1>
      <p class="page-subtitle">
        Explore dicas de bem-estar e cuidados
      </p>
    </div>
  </section>

  <!-- 2. Filtros de Categoria -->
  <section class="blog-filters-section">
    <div class="container">
      <div class="blog-filter-pills">
        <a href="<?php echo esc_url($blog_url); ?>" 
           class="filter-pill pill-todos <?php echo !$current_cat ? 'is-active' : ''; ?>">
          Todos
        </a>

        <?php
        $categories = get_categories([
          'orderby'    => 'name',
          'order'      => 'ASC',
          'hide_empty' => true,
        ]);

        // Mapeamento opcional de cores por slug de categoria
        $pill_colors = [
          'varizes'          => 'pill-orange',
          'hematomas'        => 'pill-purple',
          'cuidado-infantil' => 'pill-pink',
          'bem-estar'        => 'pill-green',
        ];

        foreach ($categories as $cat) :
          $is_active   = ($current_cat && $current_cat->term_id === $cat->term_id);
          $color_class = isset($pill_colors[$cat->slug]) ? $pill_colors[$cat->slug] : 'pill-default';
        ?>
          <a href="<?php echo esc_url(get_category_link($cat->term_id)); ?>" 
             class="filter-pill <?php echo esc_attr($color_class); ?> <?php echo $is_active ? 'is-active' : ''; ?>">
            <?php echo esc_html($cat->name); ?>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
    <?php
  // Query para o artigo em Destaque (apenas na primeira página)
  $featured_id = 0;
  if ($paged === 1) :
    $featured_args = [
      'post_type'      => 'post',
      'posts_per_page' => 1,
      'post_status'    => 'publish',
    ];
    if ($current_cat) {
      $featured_args['cat'] = $current_cat->term_id;
    }

    $featured_query = new WP_Query($featured_args);

    if ($featured_query->have_posts()) :
      while ($featured_query->have_posts()) : $featured_query->the_post();
        $featured_id = get_the_ID();
        $cats = get_the_category();
        $cat_name = !empty($cats) ? $cats[0]->name : '';
        $cat_slug = !empty($cats) ? $cats[0]->slug : '';
        $badge_class = isset($pill_colors[$cat_slug]) ? $pill_colors[$cat_slug] : 'pill-orange';
  ?>
        <!-- 3. Artigo em Destaque -->
        <section class="blog-featured-section">
          <div class="container">
            <span class="section-eyebrow">Destaque</span>

            <article class="featured-post-card">
              <a href="<?php the_permalink(); ?>" class="featured-image-col">
                <?php if (has_post_thumbnail()) : ?>
                  <?php the_post_thumbnail('large'); ?>
                <?php else : ?>
                  <img src="caminho/para/imagem-placeholder.jpg" alt="<?php the_title_attribute(); ?>">
                <?php endif; ?>
              </a>

              <div class="featured-content-col">
                <?php if ($cat_name) : ?>
                  <span class="post-badge <?php echo esc_attr($badge_class); ?>">
                    <?php echo esc_html($cat_name); ?>
                  </span>
                <?php endif; ?>

                <h2 class="featured-title">
                  <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h2>

                <p class="featured-excerpt">
                  <?php echo wp_trim_words(get_the_excerpt(), 28, '...'); ?>
                </p>

                <div class="featured-footer">
                  <span class="post-date"><?php echo get_the_date('d M Y'); ?></span>
                  <a href="<?php the_permalink(); ?>" class="read-more-link">
                    Ler mais <span aria-hidden="true">&rarr;</span>
                  </a>
                </div>
              </div>
            </article>
          </div>
        </section>
  <?php
      endwhile;
      wp_reset_postdata();
    endif;
  endif;
  ?>
<section class="blog blog-home">
  <div class="container">
    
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
  </div>
</section>





<?php get_footer() ?>