  <script>
    // Menu mobile
    var botao = document.getElementById('menuBotao');
    var menu = document.getElementById('menu');
    botao.addEventListener('click', function () {
      var aberto = menu.classList.toggle('visivel');
      botao.setAttribute('aria-expanded', aberto);
    });

    // Dropdowns: clique/toque abre e fecha; Esc fecha
    var itens = document.querySelectorAll('.tem-sub');
    function fechar(exceto) {
      itens.forEach(function (li) {
        if (li !== exceto) {
          li.classList.remove('aberto');
          li.querySelector('button').setAttribute('aria-expanded', 'false');
        }
      });
    }
    itens.forEach(function (li) {
      var b = li.querySelector('button');
      b.addEventListener('click', function () {
        fechar(li);
        var aberto = li.classList.toggle('aberto');
        b.setAttribute('aria-expanded', aberto);
      });
    });
    document.addEventListener('click', function (e) { if (!e.target.closest('.menu')) fechar(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') fechar(); });
    document.getElementById('ano').textContent = new Date().getFullYear();

    // Slider de parceiros (responsivo: 2, 3, 4 ou 5 logos por vez)
    (function () {
      var raiz = document.getElementById('sliderParceiros');
      var trilho = raiz.querySelector('.slider-trilho');
      var slides = trilho.children;
      var pontosEl = document.getElementById('pontosParceiros');
      var prev = raiz.querySelector('.anterior');
      var next = raiz.querySelector('.proximo');
      var indice = 0, porVez = 5, timer = null;
      var reduzir = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      function calcularPorVez() {
        var l = raiz.clientWidth;
        return l < 480 ? 2 : l < 760 ? 3 : l < 980 ? 4 : 5;
      }
      function maxIndice() { return Math.max(0, slides.length - porVez); }

      function montarPontos() {
        pontosEl.innerHTML = '';
        for (var i = 0; i <= maxIndice(); i++) {
          var b = document.createElement('button');
          b.type = 'button';
          b.setAttribute('aria-label', 'Ir para posição ' + (i + 1));
          (function (n) { b.addEventListener('click', function () { ir(n); parar(); }); })(i);
          pontosEl.appendChild(b);
        }
      }

      function ir(n) {
        var max = maxIndice();
        indice = n > max ? 0 : n < 0 ? max : n; // volta ao início/fim
        trilho.style.transform = 'translateX(' + (-indice * (100 / porVez)) + '%)';
        Array.prototype.forEach.call(pontosEl.children, function (p, i) {
          p.classList.toggle('ativo', i === indice);
          p.setAttribute('aria-current', i === indice);
        });
      }

      function ajustar() {
        porVez = calcularPorVez();
        raiz.style.setProperty('--por-vez', porVez);
        montarPontos();
        ir(Math.min(indice, maxIndice()));
      }

      function iniciar() { if (!reduzir && !timer) timer = setInterval(function () { ir(indice + 1); }, 3500); }
      function parar() { clearInterval(timer); timer = null; }

      prev.addEventListener('click', function () { ir(indice - 1); parar(); });
      next.addEventListener('click', function () { ir(indice + 1); parar(); });
      raiz.addEventListener('mouseenter', parar);
      raiz.addEventListener('focusin', parar);
      raiz.addEventListener('mouseleave', iniciar);
      raiz.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowLeft') { ir(indice - 1); parar(); }
        if (e.key === 'ArrowRight') { ir(indice + 1); parar(); }
      });

      // Deslizar com o dedo
      var x0 = null;
      raiz.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; parar(); }, { passive: true });
      raiz.addEventListener('touchend', function (e) {
        if (x0 === null) return;
        var dx = e.changedTouches[0].clientX - x0;
        if (Math.abs(dx) > 40) ir(indice + (dx < 0 ? 1 : -1));
        x0 = null;
      });

      window.addEventListener('resize', ajustar);
      ajustar();
      iniciar();
    })();

    // Banner da Home: slider de destaques
    (function () {
      var raiz = document.getElementById('banner');
      var trilho = document.getElementById('bannerTrilho');
      var slides = Array.prototype.slice.call(trilho.children);
      var pontosEl = document.getElementById('bannerPontos');
      var pausa = document.getElementById('bannerPausa');
      var atual = 0, timer = null, rodando = false;
      var reduzir = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      slides.forEach(function (_, i) {
        var b = document.createElement('button');
        b.type = 'button';
        b.textContent = 'Slide ' + (i + 1);
        b.setAttribute('aria-label', 'Ir para o slide ' + (i + 1));
        b.addEventListener('click', function () { ir(i); parar(true); });
        pontosEl.appendChild(b);
      });

      function ir(n) {
        atual = (n + slides.length) % slides.length;
        trilho.style.transform = 'translateX(' + (-atual * 100) + '%)';
        slides.forEach(function (s, i) {
          if (i === atual) { s.removeAttribute('inert'); s.removeAttribute('aria-hidden'); }
          else { s.setAttribute('inert', ''); s.setAttribute('aria-hidden', 'true'); }
        });
        Array.prototype.forEach.call(pontosEl.children, function (p, i) { p.setAttribute('aria-current', i === atual); });
      }
      function iniciar() {
        if (reduzir || timer) return;
        timer = setInterval(function () { ir(atual + 1); }, 6000);
        rodando = true; pausa.textContent = 'Pausar'; pausa.setAttribute('aria-label', 'Pausar rotação automática');
      }
      function parar(definitivo) {
        clearInterval(timer); timer = null;
        if (definitivo) { rodando = false; pausa.textContent = 'Reproduzir'; pausa.setAttribute('aria-label', 'Retomar rotação automática'); }
      }

      document.getElementById('bannerAnt').addEventListener('click', function () { ir(atual - 1); parar(true); });
      document.getElementById('bannerProx').addEventListener('click', function () { ir(atual + 1); parar(true); });
      pausa.addEventListener('click', function () { if (timer) parar(true); else iniciar(); });
      raiz.addEventListener('mouseenter', function () { clearInterval(timer); timer = null; });
      raiz.addEventListener('mouseleave', function () { if (rodando) iniciar(); });
      raiz.addEventListener('focusin', function () { clearInterval(timer); timer = null; });
      raiz.addEventListener('focusout', function () { if (rodando) iniciar(); });
      raiz.addEventListener('keydown', function (e) {
        if (e.key === 'ArrowLeft') { ir(atual - 1); parar(true); }
        if (e.key === 'ArrowRight') { ir(atual + 1); parar(true); }
      });

      var x0 = null;
      raiz.addEventListener('touchstart', function (e) { x0 = e.touches[0].clientX; }, { passive: true });
      raiz.addEventListener('touchend', function (e) {
        if (x0 === null) return;
        var dx = e.changedTouches[0].clientX - x0;
        if (Math.abs(dx) > 50) { ir(atual + (dx < 0 ? 1 : -1)); parar(true); }
        x0 = null;
      });

      ir(0);
      if (reduzir) { rodando = false; pausa.textContent = 'Reproduzir'; pausa.setAttribute('aria-label', 'Iniciar rotação automática'); }
      else iniciar();
    })();
  </script>