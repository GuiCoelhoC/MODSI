<?php /** UC13 @var array $i */ ?>
<div class="mx-auto bilhete" style="max-width: 26rem;">
  <div class="card shadow-sm">
    <div class="card-header text-white py-3">
      <i class="bi bi-ticket-perforated"></i> <?= e(t('bilhete.titulo')) ?>
    </div>
    <div class="card-body text-center">
      <h1 class="h4 mb-1"><?= e($i['festival']) ?></h1>
      <p class="text-muted mb-3"><?= e($i['localizacao']) ?><br>
        <?= e(data_fmt($i['data_inicio'])) ?><?= $i['data_fim'] !== $i['data_inicio'] ? ' – ' . e(data_fmt($i['data_fim'])) : '' ?></p>

      <div id="qr" class="d-inline-block p-2 bg-white border rounded" data-codigo="<?= e($conteudoQr) ?>"
           role="img" aria-label="<?= e(t('bilhete.qr')) ?>"></div>

      <p class="mt-3 mb-1 small text-muted"><?= e(t('bilhete.codigo_manual')) ?></p>
      <p class="fs-5 font-monospace fw-semibold mb-3"><?= e(Inscricao::codigoManual($i['codigo_qr'])) ?></p>

      <p class="mb-0"><strong><?= e($i['participante']) ?></strong></p>
      <?php if ($i['entrou']): ?>
        <span class="badge text-bg-info mt-2"><?= e(t('bilhete.utilizado', ['data' => data_fmt($i['entrada_em'], true)])) ?></span>
      <?php endif; ?>
    </div>
    <div class="serrilha"></div>
    <div class="card-footer bg-transparent border-0 small text-muted text-center py-3"><i class="bi bi-shield-check"></i> <?= e(t('bilhete.uma_entrada')) ?></div>
  </div>
  <div class="text-center mt-3 nao-imprimir">
    <button class="btn btn-outline-primary" type="button" onclick="window.print()"><i class="bi bi-printer"></i> <?= e(t('bilhete.imprimir')) ?></button>
    <a class="btn btn-link" href="<?= e(url('participante/index')) ?>"><?= e(t('menu.minhas_inscricoes')) ?></a>
  </div>
</div>
