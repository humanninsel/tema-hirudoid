<?php
the_post();

get_header();
get_template_part('page-header');
?>




<section class="blog blog-home">
  <div class="container">
    <div class="tag">Conteúdo e Saúde</div>
    <h2 class="titulo">Blog</h2>
    <p class="subtitulo">Informativos e dicas de especialistas para o seu bem-estar.</p>
    <div class="lista-artigos">
      <div class="row">
        <div class="col-lg-4 mb-4">
          <div class="artigo categoria1">
            <div class="cabecalho">
              <img src="<?= get_stylesheet_directory_uri(  ) ?>/dist/img/blog-1.png" alt="">
            </div>
            <div class="corpo">
              <div class="tag" style="background-color: #753687;">Hematomas</div>
              <h3 class="titulo-artigo">
                Como tratar hematomas de forma segura e rápida
              </h3>
              <p class="resumo">Descubra as principais causas e as melhores práticas de tratamento para sua recuperação.</p>
              <a href="" class="link-artigo">Leia mais <i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
        <div class="col-lg-4 mb-4">
          <div class="artigo categoria2">
            <div class="cabecalho">
              <img src="<?= get_stylesheet_directory_uri(  ) ?>/dist/img/blog-2.png" alt="">
            </div>
            <div class="corpo">
              <div class="tag" style="background-color: #EF7029;">Varizes</div>
              <h3 class="titulo-artigo">
                Prevenção de varizes: dicas simples para o dia a dia
              </h3>
              <p class="resumo">Pequenas mudanças de hábito podem aliviar sintomas e dores nas pernas.</p>
              <a href="" class="link-artigo">Leia mais <i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
        <div class="col-lg-4 mb-4">
          <div class="artigo categoria3">
            <div class="cabecalho">
              <img src="<?= get_stylesheet_directory_uri(  ) ?>/dist/img/blog-3.png" alt="">
            </div>
            <div class="corpo">
              <div class="tag" style="background-color: #88A369;">Revitaliza</div>
              <h3 class="titulo-artigo">
                Cuidado com a pele sensível no inverno
              </h3>
              <p class="resumo">Descubra as principais causas e as melhores práticas de tratamento para sua recuperação.</p>
              <a href="" class="link-artigo">Leia mais <i class="fa-solid fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>





<?php get_footer() ?>