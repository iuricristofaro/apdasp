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
