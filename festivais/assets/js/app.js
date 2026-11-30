/* Comportamento no navegador (RNF06). Sem JavaScript, os formulários continuam a funcionar. */
(function () {
  'use strict';

  var csrf = (document.querySelector('meta[name="csrf"]') || {}).content || '';
  var semAnimacoes = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ------------------------------------------------------------------
   * Notificações (flash): desaparecem sozinhas; os erros ficam mais tempo.
   * ------------------------------------------------------------------ */
  if (window.bootstrap) {
    document.querySelectorAll('.zona-notificacoes .toast').forEach(function (t) {
      var demora = t.dataset.tipo === 'danger' ? 9000 : 5000;
      window.bootstrap.Toast.getOrCreateInstance(t, { delay: demora }).show();
    });
  }

  /* ------------------------------------------------------------------
   * Números que "contam" até ao valor: <span data-contar="14">14</span>
   * ------------------------------------------------------------------ */
  if (!semAnimacoes) {
    document.querySelectorAll('[data-contar]').forEach(function (el) {
      var alvo = parseInt(el.dataset.contar, 10) || 0;
      if (alvo < 2) { return; }
      var inicio = null, duracao = 700;
      var passo = function (t) {
        if (!inicio) { inicio = t; }
        var p = Math.min(1, (t - inicio) / duracao);
        el.textContent = Math.round(alvo * (1 - Math.pow(1 - p, 3)));
        if (p < 1) { requestAnimationFrame(passo); }
      };
      el.textContent = '0';
      requestAnimationFrame(passo);
    });
  }

  /* ------------------------------------------------------------------
   * Confirmação antes de submeter: <form data-confirmar="Tem a certeza?">
   * ------------------------------------------------------------------ */
  document.addEventListener('submit', function (ev) {
    var form = ev.target;
    if (form.dataset && form.dataset.confirmar && !window.confirm(form.dataset.confirmar)) {
      ev.preventDefault();
    }
  });

  /* ------------------------------------------------------------------
   * UC02/UC03 — filtros de festivais: atualiza #resultados sem recarregar.
   * ------------------------------------------------------------------ */
  var form = document.getElementById('filtros-festivais');
  var resultados = document.getElementById('resultados');
  if (form && resultados) {
    var temporizador = null;
    var carregar = function (url) {
      resultados.classList.add('a-carregar');
      fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (r) { if (!r.ok) { throw new Error(r.status); } return r.text(); })
        .then(function (html) { resultados.innerHTML = html; history.replaceState(null, '', url); })
        .catch(function () { window.location = url; })
        .finally(function () { resultados.classList.remove('a-carregar'); });
    };
    var urlDoFormulario = function () {
      var params = new URLSearchParams(new FormData(form));
      return form.getAttribute('action').split('?')[0] + '?' + params.toString();
    };
    form.addEventListener('input', function () {
      clearTimeout(temporizador);
      temporizador = setTimeout(function () { carregar(urlDoFormulario()); }, 300);
    });
    form.addEventListener('submit', function (ev) { ev.preventDefault(); carregar(urlDoFormulario()); });
    resultados.addEventListener('click', function (ev) {
      var link = ev.target.closest('a[data-ajax]');
      if (link) { ev.preventDefault(); carregar(link.href); }
    });
  }

  /* ------------------------------------------------------------------
   * UC13 — desenha o código QR do bilhete.
   * ------------------------------------------------------------------ */
  var qr = document.getElementById('qr');
  if (qr && window.QRCode) {
    new window.QRCode(qr, { text: qr.dataset.codigo, width: 220, height: 220, correctLevel: window.QRCode.CorrectLevel.M });
  }

  /* ------------------------------------------------------------------
   * UC21/UC31 — gráficos: <canvas class="grafico" data-tipo data-rotulos
   *             data-valores | data-series data-legenda>
   * ------------------------------------------------------------------ */
  if (window.Chart) {
    var cores = ['#0d6efd', '#198754', '#ffc107', '#6c757d', '#dc3545', '#0dcaf0'];
    document.querySelectorAll('canvas.grafico').forEach(function (c) {
      var tipo = c.dataset.tipo || 'bar';
      var series = c.dataset.series
        ? JSON.parse(c.dataset.series)
        : [{ label: c.dataset.legenda || '', data: JSON.parse(c.dataset.valores || '[]') }];
      series.forEach(function (s, i) {
        s.backgroundColor = tipo === 'doughnut' ? cores : cores[i % cores.length];
      });
      new window.Chart(c, {
        type: tipo,
        data: { labels: JSON.parse(c.dataset.rotulos || '[]'), datasets: series },
        options: {
          plugins: { legend: { display: tipo === 'doughnut' || series.length > 1 } },
          scales: tipo === 'doughnut' ? {} : { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
      });
    });
  }

  /* ------------------------------------------------------------------
   * UC24/UC25 — validação de entradas (Staff): câmara ou código manual.
   * ------------------------------------------------------------------ */
  var painel = document.getElementById('validacao');
  if (painel) {
    var el = function (id) { return document.getElementById(id); };
    var codigoAtual = null;
    var ocupado = false;
    var leitor = null;
    var aLer = false;

    var pedir = function (url, codigo) {
      var dados = new URLSearchParams({ csrf: csrf, id: painel.dataset.festival, codigo: codigo });
      return fetch(url, {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Content-Type': 'application/x-www-form-urlencoded' },
        body: dados.toString()
      }).then(function (r) { return r.json(); });
    };

    /* Som curto e vibração: agudo = entrada registada; grave duplo = recusa. */
    var audio = null;
    var avisar = function (ok) {
      try {
        audio = audio || new (window.AudioContext || window.webkitAudioContext)();
        [0, ok ? null : 0.18].forEach(function (atraso) {
          if (atraso === null) { return; }
          var o = audio.createOscillator(), g = audio.createGain();
          o.frequency.value = ok ? 880 : 220;
          o.connect(g); g.connect(audio.destination);
          g.gain.setValueAtTime(0.15, audio.currentTime + atraso);
          g.gain.exponentialRampToValueAtTime(0.001, audio.currentTime + atraso + 0.15);
          o.start(audio.currentTime + atraso); o.stop(audio.currentTime + atraso + 0.16);
        });
      } catch (e) { /* sem som */ }
      if (navigator.vibrate) { navigator.vibrate(ok ? 80 : [120, 80, 120]); }
    };

    /* O QR tem um endereço (…&c=<código>): fica só o código de 64 caracteres. */
    var extrairCodigo = function (texto) {
      var m = String(texto).match(/[0-9a-f]{64}/i);
      return m ? m[0].toLowerCase() : String(texto).trim();
    };

    var mostrar = function (r) {
      var caixa = el('resultado');
      caixa.classList.remove('flash-ok', 'flash-erro');
      void caixa.offsetWidth;   // reinicia a animação
      if (r.resultado === 'ENTRADA_REGISTADA') { caixa.classList.add('flash-ok'); avisar(true); }
      else if (!r.valido) { caixa.classList.add('flash-erro'); avisar(false); }
      caixa.classList.remove('d-none', 'border-success', 'border-danger', 'border-primary');
      var registada = r.resultado === 'ENTRADA_REGISTADA';
      caixa.classList.add(registada ? 'border-success' : (r.valido ? 'border-primary' : 'border-danger'));
      el('resultado-icone').className = 'bi fs-1 ' + (registada ? 'bi-check-circle-fill text-success'
        : (r.valido ? 'bi-ticket-perforated text-primary' : 'bi-x-octagon-fill text-danger'));
      el('resultado-mensagem').textContent = r.mensagem || '';
      el('resultado-participante').textContent = r.participante || '';
      el('resultado-hora').textContent = r.entrada_em || '';
      el('btn-confirmar').classList.toggle('d-none', r.resultado !== 'VALIDO');
      el('btn-seguinte').classList.toggle('d-none', r.resultado === 'VALIDO');
      if (r.contadores) {
        el('cont-entradas').textContent = r.contadores.entradas;
        el('cont-confirmadas').textContent = r.contadores.confirmadas;
      }
    };

    var falha = function () {
      mostrar({ valido: false, mensagem: document.documentElement.lang === 'en'
        ? 'Communication error. Refresh the page.' : 'Erro de comunicação. Atualize a página.' });
      ocupado = false;
    };

    var verificar = function (codigo) {
      if (ocupado) { return; }
      ocupado = true;
      codigoAtual = extrairCodigo(codigo);
      codigo = codigoAtual;
      pedir(painel.dataset.urlVerificar, codigo)
        .then(function (r) { mostrar(r); if (r.resultado === 'VALIDO') { el('btn-confirmar').focus(); } })
        .catch(falha);
    };

    el('btn-confirmar').addEventListener('click', function () {
      el('btn-confirmar').disabled = true;
      pedir(painel.dataset.urlValidar, codigoAtual)
        .then(mostrar).catch(falha)
        .finally(function () { el('btn-confirmar').disabled = false; });
    });

    el('btn-seguinte').addEventListener('click', function () {
      el('resultado').classList.add('d-none');
      el('codigo').value = '';
      ocupado = false;
      if (!aLer) { el('codigo').focus(); }
    });

    el('form-codigo').addEventListener('submit', function (ev) {
      ev.preventDefault();
      ocupado = false;
      var c = el('codigo').value.trim();
      if (c) { verificar(c); }
    });

    // aberto a partir do QR lido com a câmara do telemóvel (staff/ler): verifica logo
    if (painel.dataset.codigoInicial) {
      el('codigo').value = painel.dataset.codigoInicial.substring(0, 12).toUpperCase().replace(/(.{4})(?=.)/g, '$1-');
      verificar(painel.dataset.codigoInicial);
    }

    var btnCamera = el('btn-camera');
    btnCamera.addEventListener('click', function () {
      if (!window.Html5Qrcode) { el('ajuda-camera').classList.add('text-danger'); return; }
      if (aLer) {
        leitor.stop().then(function () { aLer = false; btnCamera.textContent = btnCamera.dataset.textoIniciar; });
        return;
      }
      leitor = leitor || new window.Html5Qrcode('leitor');
      leitor.start({ facingMode: 'environment' }, { fps: 10, qrbox: 230 },
        function (texto) { if (!ocupado) { verificar(texto); } },
        function () {})
        .then(function () { aLer = true; btnCamera.textContent = btnCamera.dataset.textoParar; })
        .catch(function () { el('ajuda-camera').classList.add('text-danger'); });
    });
  }
})();
