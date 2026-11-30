<?php /** UC20 @var array $f  @var array $staff  @var array $disponiveis */
$separador = 'staff'; require APP . '/views/organizador/_menu.php';
$editavel = in_array($f['estado'], ['rascunho', 'publicado'], true);
$acaoUrl = url('organizador/staff', ['id' => $f['id_festival']]);
?>
<div class="row g-4">
  <div class="col-lg-7">
    <?php if (!$staff): ?>
      <p class="text-muted"><?= e(t('staff.nenhum')) ?></p>
    <?php else: ?>
      <ul class="list-group">
        <?php foreach ($staff as $s): ?>
          <li class="list-group-item d-flex align-items-center gap-2<?= $s['ativo'] ? '' : ' text-muted' ?>">
            <div class="flex-grow-1">
              <strong><?= e($s['nome']) ?></strong> <span class="small"><?= e($s['email']) ?></span>
              <div class="small text-muted"><?= e(t('staff.associado_em', ['data' => data_fmt($s['associado_em'])])) ?></div>
            </div>
            <?php if (!$s['ativo']): ?>
              <span class="badge text-bg-secondary"><?= e(t('staff.removido')) ?></span>
            <?php elseif ($editavel): ?>
              <form method="post" action="<?= e($acaoUrl) ?>" data-confirmar="<?= e(t('staff.confirmar_remover', ['nome' => $s['nome']])) ?>">
                <?= csrf_campo() ?>
                <input type="hidden" name="acao" value="remover">
                <input type="hidden" name="id_utilizador" value="<?= (int) $s['id_utilizador'] ?>">
                <button class="btn btn-sm btn-outline-danger" type="submit"><?= e(t('comum.remover')) ?></button>
              </form>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
  <?php if ($editavel): ?>
    <div class="col-lg-5">
      <div class="card">
        <div class="card-header"><?= e(t('staff.associar')) ?></div>
        <div class="card-body">
          <?php if (!$disponiveis): ?>
            <p class="small text-muted mb-0"><?= e(t('staff.sem_disponiveis')) ?></p>
          <?php else: ?>
            <form method="post" action="<?= e($acaoUrl) ?>" class="d-flex gap-2">
              <?= csrf_campo() ?>
              <select class="form-select" name="id_utilizador" aria-label="<?= e(t('festival.staff')) ?>">
                <?php foreach ($disponiveis as $s): ?>
                  <option value="<?= (int) $s['id_utilizador'] ?>"><?= e($s['nome']) ?> (<?= e($s['email']) ?>)</option>
                <?php endforeach; ?>
              </select>
              <button class="btn btn-primary" type="submit"><?= e(t('staff.associar_botao')) ?></button>
            </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>
