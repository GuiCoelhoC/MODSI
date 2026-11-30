<?php
/** Cabeçalho e separadores da gestão de um festival. @var array $f  @var string $separador */
$cores = ['rascunho' => 'secondary', 'publicado' => 'success', 'cancelado' => 'danger', 'terminado' => 'dark'];
$separadores = [
    'festival'    => 'festival.dados',
    'palcos'      => 'festival.palcos',
    'artistas'    => 'festival.artistas',
    'programacao' => 'festival.programacao',
    'staff'       => 'festival.staff',
    'inscricoes'  => 'festival.inscricoes',
];
?>
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(url('organizador/index')) ?>"><?= e(t('menu.meus_festivais')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e($f['nome']) ?></li>
  </ol>
</nav>
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
  <h1 class="h3 mb-0 me-2"><?= e($f['nome']) ?></h1>
  <span class="badge text-bg-<?= $cores[$f['estado']] ?>"><?= e(t('estado.' . $f['estado'])) ?></span>
  <?php if (!$f['ativo']): ?><span class="badge text-bg-warning"><?= e(t('festival.desativado_admin')) ?></span><?php endif; ?>
  <?php if ($f['estado'] === 'publicado' && $f['ativo']): ?>
    <a class="small ms-auto" href="<?= e(url('festivais/ver', ['id' => $f['id_festival']])) ?>" target="_blank" rel="noopener">
      <i class="bi bi-box-arrow-up-right"></i> <?= e(t('festival.ver_publico')) ?></a>
  <?php endif; ?>
</div>
<ul class="nav nav-tabs mb-4 flex-nowrap overflow-auto">
  <?php foreach ($separadores as $rota => $texto): ?>
    <li class="nav-item">
      <a class="nav-link text-nowrap<?= $separador === $rota ? ' active' : '' ?>"
         href="<?= e(url('organizador/' . $rota, ['id' => $f['id_festival']])) ?>"><?= e(t($texto)) ?></a>
    </li>
  <?php endforeach; ?>
</ul>
<?php if (!in_array($f['estado'], ['rascunho', 'publicado'], true)): ?>
  <div class="alert alert-secondary"><?= e(t('erro.FESTIVAL_NAO_EDITAVEL')) ?></div>
<?php endif; ?>
