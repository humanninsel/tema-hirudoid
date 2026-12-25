document.addEventListener('DOMContentLoaded', () => {
  const searchForm = document.getElementById('faqAjaxSearchForm');
  const searchInput = document.getElementById('faqSearchInput');
  const accordionContainer = document.getElementById('hirudoidFaqAccordion');
  const resultsCountEl = document.getElementById('faqResultsCount');
  const loadingEl = document.getElementById('faqLoadingIndicator');

  if (!searchForm || !accordionContainer || typeof WP_API_CONFIG === 'undefined') return;

  let debounceTimer;

  // Função que consulta a API REST do WordPress
  const fetchDuvidas = async (termo = '') => {
    loadingEl.style.display = 'inline-block';

    try {
      // Monta a URL da API REST com filtro de busca e ordenação
      const url = new URL(WP_API_CONFIG.endpoint);
      url.searchParams.append('per_page', '100');
      url.searchParams.append('orderby', 'menu_order');
      url.searchParams.append('order', 'asc');

      if (termo.trim() !== '') {
        url.searchParams.append('search', termo.trim());
      }

      const response = await fetch(url.toString());
      if (!response.ok) throw new Error('Erro ao consultar API REST');

      const posts = await response.json();
      renderAccordion(posts);

    } catch (error) {
      console.error('Erro na busca AJAX:', error);
      accordionContainer.innerHTML = '<p class="empty-message">Ocorreu um erro ao buscar as dúvidas. Tente novamente.</p>';
    } finally {
      loadingEl.style.display = 'none';
    }
  };

  // Renderiza o HTML dos acordeões do Bootstrap com o retorno JSON da API
  const renderAccordion = (posts) => {
    resultsCountEl.textContent = `Resultados (${posts.length})`;

    if (posts.length === 0) {
      accordionContainer.innerHTML = '<p class="empty-message">Nenhuma dúvida encontrada para sua busca.</p>';
      return;
    }

    const html = posts.map((post, index) => {
      const isFirst = index === 0;
      const collapseId = `faqCollapse-${post.id}`;
      const headingId = `faqHeading-${post.id}`;

      return `
        <div class="accordion-item">
          <h2 class="accordion-header" id="${headingId}">
            <button 
              class="accordion-button ${isFirst ? '' : 'collapsed'}" 
              type="button" 
              data-bs-toggle="collapse" 
              data-bs-target="#${collapseId}" 
              aria-expanded="${isFirst ? 'true' : 'false'}" 
              aria-controls="${collapseId}"
            >
              <span class="question-text">${post.title.rendered}</span>
              <span class="chevron-circle">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
              </span>
            </button>
          </h2>
          <div 
            id="${collapseId}" 
            class="accordion-collapse collapse ${isFirst ? 'show' : ''}" 
            aria-labelledby="${headingId}" 
            data-bs-parent="#hirudoidFaqAccordion"
          >
            <div class="accordion-body">
              ${post.content.rendered}
            </div>
          </div>
        </div>
      `;
    }).join('');

    accordionContainer.innerHTML = html;
  };

  // Evento ao submeter o formulário (botão Buscar ou Enter)
  searchForm.addEventListener('submit', (e) => {
    e.preventDefault();
    clearTimeout(debounceTimer);
    fetchDuvidas(searchInput.value);
  });

  // Busca dinâmica enquanto o usuário digita (com debounce)
  searchInput.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
      fetchDuvidas(searchInput.value);
    }, 350);
  });
});

document.addEventListener('DOMContentLoaded', () => {
  const popup = document.getElementById('produtoOndeComprarPopup');
  if (!popup) return;

  const supportsPopover = Object.prototype.hasOwnProperty.call(HTMLElement.prototype, 'popover');
  if (!supportsPopover) {
    const polyfillScript = document.createElement('script');
    polyfillScript.src = 'https://unpkg.com/@oddbird/popover-polyfill@latest/dist/popover.min.js';
    document.head.appendChild(polyfillScript);
  }

  const popupCard = popup.querySelector('.produto-popup-card');
  const popupImg = popup.querySelector('.popup-produto-img');
  const popupTag = popup.querySelector('.popup-produto-tag');
  const popupTitle = popup.querySelector('.popup-produto-titulo');
  const popupMsg = popup.querySelector('.popup-produto-mensagem');
  const closeBtn = popup.querySelector('.produto-popup-close');

  const knownCategories = ['hematomas', 'infantil', 'varizes', 'revitaliza'];
  let activeCard = null;
  let activeTrigger = null;
  let rafId = null;

  const isPopupOpen = () => {
    if (supportsPopover) {
      return popup.matches(':popover-open');
    }
    return popup.classList.contains('is-open') || popup.classList.contains(':popover-open');
  };

  const openPopup = () => {
    if (typeof popup.showPopover === 'function') {
      if (!isPopupOpen()) {
        popup.showPopover();
      }
    } else {
      popup.classList.add('is-open');
    }
  };

  const closePopup = () => {
    if (typeof popup.hidePopover === 'function') {
      if (isPopupOpen()) {
        popup.hidePopover();
      }
    } else {
      popup.classList.remove('is-open');
      clearActiveState();
    }
  };

  const clearActiveState = () => {
    if (activeTrigger) {
      activeTrigger.setAttribute('aria-expanded', 'false');
    }
    activeCard = null;
    activeTrigger = null;
  };

  const populatePopup = (card) => {
    const cardImg = card.querySelector('.cabecalho-produto img');
    const cardTag = card.querySelector('.tag-produto');
    const cardTitle = card.querySelector('.titulo-produto');
    const cardMsg = card.querySelector('.mensagem-produto');

    if (popupImg) {
      popupImg.src = cardImg ? cardImg.getAttribute('src') || '' : '';
      popupImg.alt = cardImg ? cardImg.getAttribute('alt') || '' : '';
    }
    if (popupTag) {
      popupTag.textContent = cardTag ? cardTag.textContent.trim() : '';
    }
    if (popupTitle) {
      popupTitle.textContent = cardTitle ? cardTitle.textContent.trim() : '';
    }
    if (popupMsg) {
      popupMsg.innerHTML = cardMsg ? cardMsg.innerHTML : '';
    }

    if (popupCard) {
      knownCategories.forEach((cat) => popupCard.classList.remove(cat));
      const categorias = (card.dataset.categoria || '').split(/\s+/).filter(Boolean);
      categorias.forEach((cat) => popupCard.classList.add(cat));
    }

    popup.dataset.produtoId = card.dataset.produtoId || '';
  };

  const positionPopup = () => {
    if (!activeCard || !isPopupOpen()) return;

    const gap = 16;
    const edge = 12;
    const vw = window.innerWidth;
    const vh = window.innerHeight;
    const cardRect = activeCard.getBoundingClientRect();
    const popupRect = popup.getBoundingClientRect();

    let left;
    let side = 'center';

    if (vw >= 992) {
      if (cardRect.right + gap + popupRect.width <= vw - edge) {
        left = cardRect.right + gap;
        side = 'right';
      } else if (cardRect.left - gap - popupRect.width >= edge) {
        left = cardRect.left - gap - popupRect.width;
        side = 'left';
      } else {
        left = Math.max(edge, Math.min((vw - popupRect.width) / 2, vw - popupRect.width - edge));
      }
    } else {
      left = Math.max(edge, (vw - popupRect.width) / 2);
    }

    let top;
    if (side === 'center') {
      top = Math.max(edge, (vh - popupRect.height) / 2);
    } else {
      top = cardRect.top;
      if (top + popupRect.height > vh - edge) {
        top = vh - edge - popupRect.height;
      }
      if (top < edge) {
        top = edge;
      }
    }

    popup.dataset.side = side;
    popup.style.left = `${Math.round(left)}px`;
    popup.style.top = `${Math.round(top)}px`;
  };

  const scheduleReposition = () => {
    if (!isPopupOpen() || rafId !== null) return;
    rafId = window.requestAnimationFrame(() => {
      rafId = null;
      positionPopup();
    });
  };

  document.addEventListener('click', (e) => {
    const trigger = e.target.closest('.btn-onde-comprar');
    if (trigger) {
      const card = trigger.closest('.produto-card');
      if (!card) return;

      if (activeTrigger === trigger && isPopupOpen()) {
        closePopup();
        return;
      }

      if (activeTrigger) {
        activeTrigger.setAttribute('aria-expanded', 'false');
      }

      activeCard = card;
      activeTrigger = trigger;
      activeTrigger.setAttribute('aria-expanded', 'true');

      populatePopup(card);
      openPopup();
      positionPopup();
      return;
    }

    if (!supportsPopover && isPopupOpen() && !popup.contains(e.target)) {
      closePopup();
    }
  });

  if (closeBtn) {
    closeBtn.addEventListener('click', () => {
      closePopup();
    });
  }

  popup.addEventListener('toggle', (e) => {
    if (e.newState === 'closed') {
      clearActiveState();
    }
  });

  window.addEventListener('resize', scheduleReposition);
  window.addEventListener('scroll', scheduleReposition, { passive: true });
});
document.addEventListener('DOMContentLoaded', () => {
  // 1. Scroll suave do botão "Onde Comprar" até a área das farmácias
  const scrollBtn = document.querySelector('.js-scroll-to-buy');
  const buySection = document.getElementById('onde-comprar-produto');

  if (scrollBtn && buySection) {
    scrollBtn.addEventListener('click', (e) => {
      e.preventDefault();
      buySection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  }

  // 2. Carregamento das farmácias via API (seção da página + modal)
  const pageGrid = document.getElementById('productPharmaciesGrid');
  const modalGrid = document.getElementById('modalPharmaciesGrid');

  if (!pageGrid || typeof WP_API_CONFIG === 'undefined') return;

  const sku = pageGrid.dataset.sku || '';

  const renderPharmacies = (farmacias) => {
    if (!farmacias || farmacias.length === 0) {
      pageGrid.innerHTML = '<p>Nenhuma farmácia disponível no momento.</p>';
      if (modalGrid) modalGrid.innerHTML = '<p>Nenhuma farmácia disponível no momento.</p>';
      return;
    }

    // Cards da seção na página (com logo)
    pageGrid.innerHTML = farmacias.map(f => `
      <a href="${f.url}" class="pharmacy-card" target="_blank" rel="noopener noreferrer" aria-label="${f.nome}">
        <img src="${f.logo}" alt="${f.nome}">
      </a>
    `).join('');

    // Botões do modal (conforme layout Comprar.jpg)
    if (modalGrid) {
      modalGrid.innerHTML = farmacias.map(f => `
        <a href="${f.url}" class="modal-pharmacy-btn" target="_blank" rel="noopener noreferrer">
          ${f.nome}
        </a>
      `).join('');
    }
  };

  // Chamada à API
  const loadPharmacies = async () => {
    try {
      const url = new URL(WP_API_CONFIG.pharmaciesApi);
      if (sku) url.searchParams.append('sku', sku);

      const response = await fetch(url.toString());
      if (!response.ok) throw new Error('Erro ao carregar farmácias');

      const data = await response.json();
      renderPharmacies(data);
    } catch (err) {
      console.error('Erro na API de farmácias:', err);
      pageGrid.innerHTML = '<p>Não foi possível carregar as farmácias agora. Tente novamente mais tarde.</p>';
    }
  };

  loadPharmacies();
});
jQuery(document).ready(function () {





  var sliderGaleria = tns({

    container: ".carrossell-banner",

    items: 1,

    loop: true,

    slideBy: "page",

    autoplayButtonOutput: false,

    autoplay: true,

    controls: true,

    controlsPosition: 'bottom',

    nav: false,

    controlsText: ['<img src="https://humannhealth.com.br/previews/hirudoid/wp-content/themes/tema-padrao/dist/img/btn-prev.png">', '<img src="https://humannhealth.com.br/previews/hirudoid/wp-content/themes/tema-padrao/dist/img/btn-next.png">']



  });

  var sliderGaleria = tns({

    container: ".carrosel-produtos",

    items: 1,

    loop: true,

    slideBy: "page",

    autoplayButtonOutput: false,

    autoplay: true,

    controls: false,


    nav: true,

    navPosition: 'bottom'


  });


});



