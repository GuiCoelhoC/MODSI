<?php /** @var array $f  @var string $separador */
$separadores = ['festival' => ['validar', 'staff.validar'], 'participantes' => ['participantes', 'staff.participantes'], 'entradas' => ['entradas', 'staff.historico']];
?>
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(url('staff/index')) ?>"><?= e(t('menu.entradas')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e($f['nome']) ?></li>
  </ol>
</nav>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0"><?= e($f['nome']) ?></h1>
  <?php if ($f['decorre_hoje']): ?>
    <span class="badge text-bg-success"><?= e(t('staff.decorre_hoje')) ?></span>
  <?php else: ?>
    <span class="badge text-bg-secondary"><?= e(data_fmt($f['data_inicio'])) ?> – <?= e(data_fmt($f['data_fim'])) ?></span>
  <?php endif; ?>
</div>
<ul class="nav nav-tabs mb-4">
  <?php foreach ($separadores as $rota => [$chave, $texto]): ?>
    <li class="nav-item"><a class="nav-link<?= $separador === $chave ? ' active' : '' ?>" href="<?= e(url('staff/' . $rota, ['id' => $f['id_festival']])) ?>"><?= e(t($texto)) ?></a></li>
  <?php endforeach; ?>
</ul>
