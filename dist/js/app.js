document.addEventListener("DOMContentLoaded",()=>{var e=document.getElementById("faqAjaxSearchForm");const t=document.getElementById("faqSearchInput"),i=document.getElementById("hirudoidFaqAccordion"),s=document.getElementById("faqResultsCount"),d=document.getElementById("faqLoadingIndicator");if(!e||!i||"undefined"==typeof WP_API_CONFIG)return;let o;const a=async(e="")=>{d.style.display="inline-block";try{var t=new URL(WP_API_CONFIG.endpoint),o=(t.searchParams.append("per_page","100"),t.searchParams.append("orderby","menu_order"),t.searchParams.append("order","asc"),""!==e.trim()&&t.searchParams.append("search",e.trim()),await fetch(t.toString()));if(!o.ok)throw new Error("Erro ao consultar API REST");var a=await o.json();n=a,s.textContent=`Resultados (${n.length})`,0===n.length?i.innerHTML='<p class="empty-message">Nenhuma dúvida encontrada para sua busca.</p>':(r=n.map((e,t)=>{var t=0===t,o="faqCollapse-"+e.id,a="faqHeading-"+e.id;return`
        <div class="accordion-item">
          <h2 class="accordion-header" id="${a}">
            <button 
              class="accordion-button ${t?"":"collapsed"}" 
              type="button" 
              data-bs-toggle="collapse" 
              data-bs-target="#${o}" 
              aria-expanded="${t?"true":"false"}" 
              aria-controls="${o}"
            >
              <span class="question-text">${e.title.rendered}</span>
              <span class="chevron-circle">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                  <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
              </span>
            </button>
          </h2>
          <div 
            id="${o}" 
            class="accordion-collapse collapse ${t?"show":""}" 
            aria-labelledby="${a}" 
            data-bs-parent="#hirudoidFaqAccordion"
          >
            <div class="accordion-body">
              ${e.content.rendered}
            </div>
          </div>
        </div>
      `}).join(""),i.innerHTML=r)}catch(e){console.error("Erro na busca AJAX:",e),i.innerHTML='<p class="empty-message">Ocorreu um erro ao buscar as dúvidas. Tente novamente.</p>'}finally{d.style.display="none"}var n,r};e.addEventListener("submit",e=>{e.preventDefault(),clearTimeout(o),a(t.value)}),t.addEventListener("input",()=>{clearTimeout(o),o=setTimeout(()=>{a(t.value)},350)})}),document.addEventListener("DOMContentLoaded",()=>{const d=document.getElementById("produtoOndeComprarPopup");if(!d)return;const i=Object.prototype.hasOwnProperty.call(HTMLElement.prototype,"popover");i||((e=document.createElement("script")).src="https://unpkg.com/@oddbird/popover-polyfill@latest/dist/popover.min.js",document.head.appendChild(e));const s=d.querySelector(".produto-popup-card"),l=d.querySelector(".popup-produto-img"),c=d.querySelector(".popup-produto-tag"),p=d.querySelector(".popup-produto-titulo"),u=d.querySelector(".popup-produto-mensagem");var e=d.querySelector(".produto-popup-close");const m=["hematomas","infantil","varizes","revitaliza"];let h=null,v=null,t=null;const g=()=>i?d.matches(":popover-open"):d.classList.contains("is-open")||d.classList.contains(":popover-open"),y=()=>{"function"==typeof d.hidePopover?g()&&d.hidePopover():(d.classList.remove("is-open"),o())},o=()=>{v&&v.setAttribute("aria-expanded","false"),h=null,v=null},f=()=>{if(h&&g()){var a=12,n=window.innerWidth,r=window.innerHeight,i=h.getBoundingClientRect(),s=d.getBoundingClientRect();let e,t="center";992<=n?i.right+16+s.width<=n-a?(e=i.right+16,t="right"):i.left-16-s.width>=a?(e=i.left-16-s.width,t="left"):e=Math.max(a,Math.min((n-s.width)/2,n-s.width-a)):e=Math.max(a,(n-s.width)/2);let o;"center"===t?o=Math.max(a,(r-s.height)/2):(o=(o=i.top)+s.height>r-a?r-a-s.height:o)<a&&(o=a),d.dataset.side=t,d.style.left=Math.round(e)+"px",d.style.top=Math.round(o)+"px"}};var a=()=>{g()&&null===t&&(t=window.requestAnimationFrame(()=>{t=null,f()}))};document.addEventListener("click",e=>{var t,o,a,n,r=e.target.closest(".btn-onde-comprar");if(r)return(t=r.closest(".produto-card"))?v===r&&g()?void y():(v&&v.setAttribute("aria-expanded","false"),h=t,(v=r).setAttribute("aria-expanded","true"),t=(r=t).querySelector(".cabecalho-produto img"),o=r.querySelector(".tag-produto"),a=r.querySelector(".titulo-produto"),n=r.querySelector(".mensagem-produto"),l&&(l.src=t&&t.getAttribute("src")||"",l.alt=t&&t.getAttribute("alt")||""),c&&(c.textContent=o?o.textContent.trim():""),p&&(p.textContent=a?a.textContent.trim():""),u&&(u.innerHTML=n?n.innerHTML:""),s&&(m.forEach(e=>s.classList.remove(e)),(r.dataset.categoria||"").split(/\s+/).filter(Boolean).forEach(e=>s.classList.add(e))),d.dataset.produtoId=r.dataset.produtoId||"","function"==typeof d.showPopover?g()||d.showPopover():d.classList.add("is-open"),void f()):void 0;i||!g()||d.contains(e.target)||y()}),e&&e.addEventListener("click",()=>{y()}),d.addEventListener("toggle",e=>{"closed"===e.newState&&o()}),window.addEventListener("resize",a),window.addEventListener("scroll",a,{passive:!0})}),document.addEventListener("DOMContentLoaded",()=>{var e=document.querySelector(".js-scroll-to-buy");const t=document.getElementById("onde-comprar-produto"),n=(e&&t&&e.addEventListener("click",e=>{e.preventDefault(),t.scrollIntoView({behavior:"smooth",block:"start"})}),document.getElementById("productPharmaciesGrid")),r=document.getElementById("modalPharmaciesGrid");if(n&&"undefined"!=typeof WP_API_CONFIG){const i=n.dataset.sku||"";(async()=>{try{var e=new URL(WP_API_CONFIG.pharmaciesApi),t=(i&&e.searchParams.append("sku",i),await fetch(e.toString()));if(!t.ok)throw new Error("Erro ao carregar farmácias");var o=await t.json();(a=o)&&0!==a.length?(n.innerHTML=a.map(e=>`
      <a href="${e.url}" class="pharmacy-card" target="_blank" rel="noopener noreferrer" aria-label="${e.nome}">
        <img src="${e.logo}" alt="${e.nome}">
      </a>
    `).join(""),r&&(r.innerHTML=a.map(e=>`
        <a href="${e.url}" class="modal-pharmacy-btn" target="_blank" rel="noopener noreferrer">
          ${e.nome}
        </a>
      `).join(""))):(n.innerHTML="<p>Nenhuma farmácia disponível no momento.</p>",r&&(r.innerHTML="<p>Nenhuma farmácia disponível no momento.</p>"))}catch(e){console.error("Erro na API de farmácias:",e),n.innerHTML="<p>Não foi possível carregar as farmácias agora. Tente novamente mais tarde.</p>"}var a})()}}),jQuery(document).ready(function(){tns({container:".carrossell-banner",items:1,loop:!0,slideBy:"page",autoplayButtonOutput:!1,autoplay:!0,controls:!0,controlsPosition:"bottom",nav:!1,controlsText:['<img src="https://humannhealth.com.br/previews/hirudoid/wp-content/themes/tema-padrao/dist/img/btn-prev.png">','<img src="https://humannhealth.com.br/previews/hirudoid/wp-content/themes/tema-padrao/dist/img/btn-next.png">']}),tns({container:".carrosel-produtos",items:1,loop:!0,slideBy:"page",autoplayButtonOutput:!1,autoplay:!0,controls:!1,nav:!0,navPosition:"bottom"})});