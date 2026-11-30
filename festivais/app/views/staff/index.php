<?php /** UC22 @var array $festivais */ ?>
<h1 class="h3 mb-3"><?= e(t('staff.meus_festivais')) ?></h1>
<?php if (!$festivais): ?>
  <div class="alert alert-light border text-center py-5"><?= e(t('staff.sem_associacoes')) ?></div>
<?php else: ?>
  <div class="list-group">
    <?php foreach ($festivais as $f): ?>
      <a class="list-group-item list-group-item-action d-flex justify-content-between align-items-center flex-wrap gap-2"
         href="<?= e(url('staff/festival', ['id' => $f['id_festival']])) ?>">
        <span>
          <strong><?= e($f['nome']) ?></strong>
          <span class="text-muted small d-block"><?= e($f['localizacao']) ?> · <?= e(data_fmt($f['data_inicio'])) ?> – <?= e(data_fmt($f['data_fim'])) ?></span>
        </span>
        <?php if ($f['decorre_hoje']): ?>
          <span class="badge text-bg-success fs-6"><i class="bi bi-qr-code-scan"></i> <?= e(t('staff.decorre_hoje')) ?></span>
        <?php elseif ($f['data_fim'] < date('Y-m-d')): ?>
          <span class="badge text-bg-secondary"><?= e(t('estado.terminado')) ?></span>
        <?php else: ?>
          <span class="badge text-bg-light border"><?= e(t('staff.brevemente')) ?></span>
        <?php endif; ?>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>
