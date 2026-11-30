<?php /** UC26 @var array $f  @var array $entradas  @var array $contadores */
require APP . '/views/staff/_menu.php';
?>
<p><?= e(t('staff.contador', ['entradas' => $contadores['entradas'], 'confirmadas' => $contadores['confirmadas']])) ?></p>
<?php if (!$entradas): ?>
  <div class="alert alert-light border text-center py-4"><?= e(t('staff.sem_entradas')) ?></div>
<?php else: ?>
  <div class="table-responsive">
    <table class="table table-sm align-middle">
      <thead><tr><th><?= e(t('staff.data_hora')) ?></th><th><?= e(t('perfil.PARTICIPANTE')) ?></th><th><?= e(t('staff.validado_por')) ?></th></tr></thead>
      <tbody>
        <?php foreach ($entradas as $e): ?>
          <tr><td class="text-nowrap"><?= e(data_fmt($e['validada_em'], true)) ?></td><td><?= e($e['participante']) ?></td><td class="small"><?= e($e['staff']) ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
<?php endif; ?>
