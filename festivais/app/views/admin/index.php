<?php /** UC31 @var array $ind  @var array $porPerfil  @var array $porMes */
$separador = 'index'; require APP . '/views/admin/_menu.php';
$cartoes = [
    ['admin.participantes', $ind['participantes'] ?? 0, 'bi-people'],
    ['admin.festivais_publicados', $ind['festivais_publicados'] ?? 0, 'bi-calendar-check'],
    ['admin.inscricoes_confirmadas', $ind['inscricoes_confirmadas'] ?? 0, 'bi-ticket-perforated'],
    ['admin.receita_simulada', dinheiro($ind['receita_simulada'] ?? 0), 'bi-cash-coin'],
];
?>
<div class="row row-cols-2 row-cols-lg-4 g-3 mb-4">
  <?php foreach ($cartoes as [$rotulo, $valor, $icone]): ?>
    <div class="col"><div class="card h-100 cartao-indicador"><div class="card-body">
      <div class="small text-muted"><i class="bi <?= $icone ?>"></i> <?= e(t($rotulo)) ?></div>
      <div class="fs-3 fw-semibold"<?= is_numeric($valor) ? ' data-contar="' . (int) $valor . '"' : '' ?>><?= e($valor) ?></div>
    </div></div></div>
  <?php endforeach; ?>
</div>

<div class="row g-4">
  <div class="col-lg-4">
    <div class="card h-100"><div class="card-body">
      <h2 class="h6"><?= e(t('admin.utilizadores_por_perfil')) ?></h2>
      <canvas class="grafico" data-tipo="doughnut"
              data-rotulos="<?= e(json_encode(array_map(function ($l) { return t('perfil.' . $l['rotulo']); }, $porPerfil))) ?>"
              data-valores="<?= e(json_encode(array_map('intval', array_column($porPerfil, 'total')))) ?>"></canvas>
    </div></div>
  </div>
  <div class="col-lg-4">
    <div class="card h-100"><div class="card-body">
      <h2 class="h6"><?= e(t('admin.inscricoes_por_estado')) ?></h2>
      <canvas class="grafico" data-tipo="doughnut"
              data-rotulos="<?= e(json_encode([t('inscricao.confirmada'), t('inscricao.pendente'), t('inscricao.cancelada')])) ?>"
              data-valores="<?= e(json_encode([(int) ($ind['inscricoes_confirmadas'] ?? 0), (int) ($ind['inscricoes_pendentes'] ?? 0), (int) ($ind['inscricoes_canceladas'] ?? 0)])) ?>"></canvas>
    </div></div>
  </div>
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="card-body pb-0"><h2 class="h6"><?= e(t('admin.resumo')) ?></h2></div>
      <ul class="list-group list-group-flush small">
        <?php foreach (['organizadores' => 'admin.organizadores', 'staff' => 'admin.staff', 'administradores' => 'admin.administradores',
                        'festivais_rascunho' => 'admin.festivais_rascunho', 'festivais_terminados' => 'admin.festivais_terminados',
                        'festivais_cancelados' => 'admin.festivais_cancelados', 'pagamentos_aprovados' => 'admin.pagamentos_aprovados',
                        'pagamentos_recusados' => 'admin.pagamentos_recusados'] as $chave => $rotulo): ?>
          <li class="list-group-item d-flex justify-content-between"><?= e(t($rotulo)) ?> <strong><?= (int) ($ind[$chave] ?? 0) ?></strong></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
  <div class="col-12">
    <div class="card"><div class="card-body">
      <h2 class="h6"><?= e(t('admin.pagamentos_por_mes')) ?></h2>
      <?php if (!$porMes): ?>
        <p class="text-muted small mb-0"><?= e(t('admin.sem_dados')) ?></p>
      <?php else: ?>
        <canvas class="grafico" height="80" data-tipo="bar"
                data-rotulos="<?= e(json_encode(array_column($porMes, 'mes'))) ?>"
                data-series="<?= e(json_encode([
                    ['label' => t('admin.pagamentos_aprovados'), 'data' => array_map('intval', array_column($porMes, 'aprovados'))],
                    ['label' => t('admin.pagamentos_recusados'), 'data' => array_map('intval', array_column($porMes, 'recusados'))],
                ])) ?>"></canvas>
      <?php endif; ?>
    </div></div>
  </div>
</div>
