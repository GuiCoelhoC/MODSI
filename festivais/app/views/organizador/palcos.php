<?php /** UC17 @var array $f  @var array $palcos */
$separador = 'palcos'; require APP . '/views/organizador/_menu.php';
$editavel = in_array($f['estado'], ['rascunho', 'publicado'], true);
$acaoUrl = url('organizador/palcos', ['id' => $f['id_festival']]);
?>
<div class="row g-4">
  <div class="col-lg-7">
    <?php if (!$palcos): ?>
      <p class="text-muted"><?= e(t('palco.nenhum')) ?></p>
    <?php else: ?>
      <ul class="list-group">
        <?php foreach ($palcos as $p): ?>
          <li class="list-group-item">
            <div class="d-flex flex-wrap gap-2 align-items-center">
              <?php if ($editavel): ?>
                <form class="d-flex gap-2 flex-grow-1" method="post" action="<?= e($acaoUrl) ?>">
                  <?= csrf_campo() ?>
                  <input type="hidden" name="id_palco" value="<?= (int) $p['id_palco'] ?>">
                  <input class="form-control form-control-sm" name="nome" value="<?= e($p['nome']) ?>" maxlength="100" required aria-label="<?= e(t('campo.nome')) ?>">
                  <button class="btn btn-sm btn-outline-primary" type="submit"><?= e(t('comum.guardar')) ?></button>
                </form>
              <?php else: ?>
                <span class="flex-grow-1"><?= e($p['nome']) ?></span>
              <?php endif; ?>
              <span class="badge text-bg-light border"><?= e(t('palco.atuacoes', ['n' => $p['atuacoes']])) ?></span>
              <?php if ($editavel): ?>
                <form method="post" action="<?= e($acaoUrl) ?>" data-confirmar="<?= e(t('palco.confirmar_remover', ['nome' => $p['nome']])) ?>">
                  <?= csrf_campo() ?>
                  <input type="hidden" name="acao" value="remover">
                  <input type="hidden" name="id_palco" value="<?= (int) $p['id_palco'] ?>">
                  <button class="btn btn-sm btn-outline-danger" type="submit"<?= $p['atuacoes'] ? ' disabled title="' . e(t('erro.PALCO_COM_ATUACOES')) . '"' : '' ?>><i class="bi bi-trash"></i><span class="visually-hidden"><?= e(t('comum.remover')) ?></span></button>
                </form>
              <?php endif; ?>
            </div>
          </li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
  </div>
  <?php if ($editavel): ?>
    <div class="col-lg-5">
      <div class="card">
        <div class="card-header"><?= e(t('palco.novo')) ?></div>
        <div class="card-body">
          <form method="post" action="<?= e($acaoUrl) ?>">
            <?= csrf_campo() ?>
            <label class="form-label" for="nome-palco"><?= e(t('campo.nome')) ?></label>
            <input class="form-control mb-3" id="nome-palco" name="nome" maxlength="100" required>
            <button class="btn btn-primary" type="submit"><i class="bi bi-plus-lg"></i> <?= e(t('palco.adicionar')) ?></button>
          </form>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>
