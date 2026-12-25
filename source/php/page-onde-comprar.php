<?php
/* Template Name: Página Onde Comprar */
get_header();
?>

<main class="where-to-buy-page">

  <!-- Cabeçalho Interno (Breadcrumb + Título) -->
  <section class="internal-page-header">
    <div class="container">
      <nav aria-label="breadcrumb" class="page-breadcrumb">
        <ol class="breadcrumb-list">
          <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
          <li class="separator">&gt;</li>
          <li class="current" aria-current="page">Onde Comprar</li>
        </ol>
      </nav>

      <h1 class="page-main-title">Compare preços ou encontre a farmácia mais próxima</h1>
      <p class="page-subtitle">
        Escolha a apresentação ideal do seu medicamento Hirudoid abaixo e compare ofertas nos maiores portais de e-commerce farmacêutico.
      </p>
    </div>
  </section>

  <!-- Seção de Produtos -->
  <section class="products-showcase-section">
    <div class="container">
      <h2 class="section-label">Selecione o Produto</h2>

      <div class="wtb-products-grid">
        <?php
        // Array de exemplo (você pode trocar facilmente por um Loop WP_Query de Custom Post Type ou ACF)
        $produtos = [
          [
            'nome'  => 'Hirudoid Gel 300',
            'desc'  => 'Bisnaga com 40g',
            'preco' => 'R$ XX,XX',
            'img'   => 'caminho/para/hirudoid-gel-300.png',
            'link'  => '#',
            'tags'  => [
              ['label' => 'USO ADULTO', 'class' => 'tag-purple'],
              ['label' => 'GEL',        'class' => 'tag-orange'],
            ]
          ],
          [
            'nome'  => 'Hirudoid Creme 300',
            'desc'  => 'Bisnaga com 40g',
            'preco' => 'R$ XX,XX',
            'img'   => 'caminho/para/hirudoid-creme-300.png',
            'link'  => '#',
            'tags'  => [
              ['label' => 'USO ADULTO', 'class' => 'tag-purple'],
              ['label' => 'CREME',      'class' => 'tag-orange'],
            ]
          ],
          [
            'nome'  => 'Hirudoid Gel 500',
            'desc'  => 'Bisnaga com 40g',
            'preco' => 'R$ XX,XX',
            'img'   => 'caminho/para/hirudoid-gel-500.png',
            'link'  => '#',
            'tags'  => [
              ['label' => 'FORTE', 'class' => 'tag-blue'],
              ['label' => 'GEL',   'class' => 'tag-orange'],
            ]
          ],
          [
            'nome'  => 'Hirudoid Creme 500',
            'desc'  => 'Bisnaga com 40g',
            'preco' => 'R$ XX,XX',
            'img'   => 'caminho/para/hirudoid-creme-500.png',
            'link'  => '#',
            'tags'  => [
              ['label' => 'FORTE', 'class' => 'tag-blue'],
              ['label' => 'CREME', 'class' => 'tag-purple'],
            ]
          ],
          [
            'nome'  => 'Hirudoid Gel 300 Duo',
            'desc'  => 'Embalagem econômica',
            'preco' => 'R$ XX,XX',
            'img'   => 'caminho/para/hirudoid-gel-300-duo.png',
            'link'  => '#',
            'tags'  => [
              ['label' => 'ECONÔMICO', 'class' => 'tag-blue'],
              ['label' => 'GEL',       'class' => 'tag-orange'],
            ]
          ],
          [
            'nome'  => 'Hirudoid Creme 300 Duo',
            'desc'  => 'Embalagem econômica',
            'preco' => 'R$ XX,XX',
            'img'   => 'caminho/para/hirudoid-creme-300-duo.png',
            'link'  => '#',
            'tags'  => [
              ['label' => 'ECONÔMICO', 'class' => 'tag-blue'],
              ['label' => 'CREME',     'class' => 'tag-purple'],
            ]
          ],
          [
            'nome'  => 'Hirudoid Infantil Gel',
            'desc'  => 'Bisnaga com 40g',
            'preco' => 'R$ XX,XX',
            'img'   => 'caminho/para/hirudoid-infantil.png',
            'link'  => '#',
            'tags'  => [
              ['label' => 'INFANTIL', 'class' => 'tag-blue'],
              ['label' => 'GEL',      'class' => 'tag-purple'],
            ]
          ],
          [
            'nome'  => 'Hirudoid Gel Roll-On',
            'desc'  => 'Aplicador prático 30g',
            'preco' => 'R$ XX,XX',
            'img'   => 'caminho/para/hirudoid-rollon.png',
            'link'  => '#',
            'tags'  => [
              ['label' => 'NOVIDADE', 'class' => 'tag-blue'],
              ['label' => 'ROLL-ON',  'class' => 'tag-orange'],
            ]
          ],
        ];

        foreach ($produtos as $produto) : ?>
          <article class="wtb-product-card">
            <div class="product-image-box">
              <img src="<?php echo esc_url($produto['img']); ?>" alt="<?php echo esc_attr($produto['nome']); ?>">
            </div>

            <div class="product-tags">
              <?php foreach ($produto['tags'] as $tag) : ?>
                <span class="badge-tag <?php echo esc_attr($tag['class']); ?>">
                  <?php echo esc_html($tag['label']); ?>
                </span>
              <?php endforeach; ?>
            </div>

            <h3 class="product-title"><?php echo esc_html($produto['nome']); ?></h3>
            <p class="product-subtitle"><?php echo esc_html($produto['desc']); ?></p>

            <div class="product-price-wrap">
              <span class="price-label">Menor preço online</span>
              <span class="price-value">a partir de <strong><?php echo esc_html($produto['preco']); ?></strong></span>
            </div>

            <a href="<?php echo esc_url($produto['link']); ?>" class="btn-buy">Comprar</a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Seção de Farmácias Parceiras -->
  <section class="partner-pharmacies-section">
    <div class="container">
      <h2 class="pharmacies-title">Encontre Hirudoid</h2>

      <div class="pharmacies-grid">
        <a href="#" class="pharmacy-card" target="_blank" rel="noopener noreferrer" aria-label="Drogaria São Paulo">
          <img src="caminho/para/logo-drogaria-sao-paulo.png" alt="Drogaria São Paulo">
        </a>
        <a href="#" class="pharmacy-card" target="_blank" rel="noopener noreferrer" aria-label="Pague Menos">
          <img src="caminho/para/logo-pague-menos.png" alt="Pague Menos">
        </a>
        <a href="#" class="pharmacy-card" target="_blank" rel="noopener noreferrer" aria-label="Droga Raia">
          <img src="caminho/para/logo-droga-raia.png" alt="Droga Raia">
        </a>
        <a href="#" class="pharmacy-card" target="_blank" rel="noopener noreferrer" aria-label="Drogasil">
          <img src="caminho/para/logo-drogasil.png" alt="Drogasil">
        </a>
        <a href="#" class="pharmacy-card" target="_blank" rel="noopener noreferrer" aria-label="Drogarias Pacheco">
          <img src="caminho/para/logo-pacheco.png" alt="Drogarias Pacheco">
        </a>
        <a href="#" class="pharmacy-card" target="_blank" rel="noopener noreferrer" aria-label="Drogaria Venancio">
          <img src="caminho/para/logo-venancio.png" alt="Drogaria Venancio">
        </a>
      </div>
    </div>
  </section>

</main>

<?php get_footer(); ?>