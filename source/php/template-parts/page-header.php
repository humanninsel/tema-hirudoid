<section class="internal-page-header">
  <div class="container">
    <!-- Trilho de Páginas (Breadcrumb) -->
    <nav aria-label="breadcrumb" class="page-breadcrumb">
      <ol class="breadcrumb-list">
        <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
        <li class="separator">&gt;</li>
        <?php if (is_page() && $post->post_parent) : ?>
          <li>
            <a href="<?php echo esc_url(get_permalink($post->post_parent)); ?>">
              <?php echo esc_html(get_the_title($post->post_parent)); ?>
            </a>
          </li>
          <li class="separator">&gt;</li>
        <?php endif; ?>
        <li class="current" aria-current="page"><?php the_title(); ?></li>
      </ol>
    </nav>

    <!-- Título Principal da Página -->
    <h1 class="page-main-title"><?php the_title(); ?></h1>
  </div>
</section>