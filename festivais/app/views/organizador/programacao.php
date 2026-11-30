<?php /** UC19 @var array $f  @var array $atuacoes  @var array $palcos  @var array $artistas  @var array $form */
$separador = 'programacao'; require APP . '/views/organizador/_menu.php';
$editavel = in_array($f['estado'], ['rascunho', 'publicado'], true);
$acaoUrl = url('organizador/programacao', ['id' => $f['id_festival']]);
$porDia = [];
foreach ($atuacoes as $a) { $porDia[$a['dia']][] = $a; }
?>
<div class="row g-4">
  <div class="col-lg-7">
    <?php if (!$atuacoes): ?>
      <p class="text-muted"><?= e(t('atuacao.nenhuma')) ?></p>
    <?php endif; ?>
    <?php foreach ($porDia as $dia => $lista): ?>
      <h2 class="h6 dia-programacao ps-2 mt-3"><?= e(data_fmt($dia)) ?></h2>
      <table class="table table-sm align-middle">
        <tbody>
          <?php foreach ($lista as $a): ?>
            <tr<?= (int) $form['id_atuacao'] === (int) $a['id_atuacao'] ? ' class="table-primary"' : '' ?>>
              <td class="hora text-muted"><?= e(hora_fmt($a['inicio'])) ?>–<?= e(hora_fmt($a['fim'])) ?></td>
              <td><strong><?= e($a['artista']) ?></strong></td>
              <td><span class="badge text-bg-light border"><?= e($a['palco']) ?></span></td>
              <?php if ($editavel): ?>
                <td class="text-end text-nowrap">
                  <a class="btn btn-sm btn-outline-primary" href="<?= e(url('organizador/programacao', ['id' => $f['id_festival'], 'editar' => $a['id_atuacao']])) ?>"><i class="bi bi-pencil"></i><span class="visually-hidden"><?= e(t('comum.editar')) ?></span></a>
                  <form class="d-inline" method="post" action="<?= e($acaoUrl) ?>" data-confirmar="<?= e(t('atuacao.confirmar_remover')) ?>">
                    <?= csrf_campo() ?>
                    <input type="hidden" name="acao" value="remover">
                    <input type="hidden" name="id_atuacao" value="<?= (int) $a['id_atuacao'] ?>">
                    <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash"></i><span class="visually-hidden"><?= e(t('comum.remover')) ?></span></button>
                  </form>
                </td>
              <?php endif; ?>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endforeach; ?>
  </div>

  <?php if ($editavel): ?>
    <div class="col-lg-5">
      <div class="card">
        <div class="card-header"><?= e(t($form['id_atuacao'] ? 'atuacao.editar' : 'atuacao.nova')) ?></div>
        <div class="card-body">
          <?php if (!$palcos || !$artistas): ?>
            <p class="small text-muted mb-0"><?= e(t('atuacao.precisa_palco_artista')) ?></p>
          <?php else: ?>
            <form method="post" action="<?= e($acaoUrl) ?>">
              <?= csrf_campo() ?>
              <input type="hidden" name="id_atuacao" value="<?= e($form['id_atuacao']) ?>">
              <div class="mb-2">
                <label class="form-label" for="id_artista"><?= e(t('festival.artista')) ?></label>
                <select class="form-select" id="id_artista" name="id_artista" required>
                  <?php foreach ($artistas as $a): ?>
                    <option value="<?= (int) $a['id_artista'] ?>"<?= (int) $form['id_artista'] === (int) $a['id_artista'] ? ' selected' : '' ?>><?= e($a['nome']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="mb-2">
                <label class="form-label" for="id_palco"><?= e(t('festival.palco')) ?></label>
                <select class="form-select" id="id_palco" name="id_palco" required>
                  <?php foreach ($palcos as $p): ?>
                    <option value="<?= (int) $p['id_palco'] ?>"<?= (int) $form['id_palco'] === (int) $p['id_palco'] ? ' selected' : '' ?>><?= e($p['nome']) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="row g-2 mb-3">
                <div class="col-6">
                  <label class="form-label" for="inicio"><?= e(t('atuacao.inicio')) ?></label>
                  <input class="form-control" type="datetime-local" id="inicio" name="inicio" value="<?= e($form['inicio']) ?>"
                         min="<?= e($f['data_inicio']) ?>T00:00" max="<?= e($f['data_fim']) ?>T23:59" required>
                </div>
                <div class="col-6">
                  <label class="form-label" for="fim"><?= e(t('atuacao.fim')) ?></label>
                  <input class="form-control" type="datetime-local" id="fim" name="fim" value="<?= e($form['fim']) ?>" required>
                </div>
              </div>
              <button class="btn btn-primary" type="submit"><?= e(t('comum.guardar')) ?></button>
              <?php if ($form['id_atuacao']): ?>
                <a class="btn btn-link" href="<?= e($acaoUrl) ?>"><?= e(t('comum.cancelar')) ?></a>
              <?php endif; ?>
              <p class="small text-muted mt-2 mb-0"><?= e(t('atuacao.ajuda')) ?></p>
            </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>
