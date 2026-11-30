<?php /** UC23 @var array $f  @var array $participantes  @var string $pesquisa */
require APP . '/views/staff/_menu.php';
?>
<form class="d-flex gap-2 mb-3" method="get" action="<?= e(url()) ?>" role="search">
  <input type="hidden" name="r" value="staff/participantes">
  <input type="hidden" name="id" value="<?= (int) $f['id_festival'] ?>">
  <input class="form-control" type="search" name="pesquisa" value="<?= e($pesquisa) ?>" maxlength="100"
         placeholder="<?= e(t('staff.pesquisar_participante')) ?>" aria-label="<?= e(t('festival.pesquisar')) ?>">
  <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i></button>
</form>
<p class="small text-muted"><?= e(t('inscricao.total', ['n' => count($participantes)])) ?></p>
<div class="table-responsive">
  <table class="table table-sm align-middle">
    <thead><tr>
      <th><?= e(t('campo.nome')) ?></th><th><?= e(t('campo.email')) ?></th>
      <th><?= e(t('bilhete.codigo_manual')) ?></th><th><?= e(t('festival.entradas')) ?></th>
    </tr></thead>
    <tbody>
      <?php foreach ($participantes as $p): ?>
        <tr>
          <td><?= e($p['participante']) ?></td>
          <td class="small"><?= e($p['email']) ?></td>
          <td class="font-monospace small"><?= e(Inscricao::codigoManual($p['codigo_qr'])) ?></td>
          <td><?= $p['entrou'] ? '<span class="badge text-bg-success">' . e(data_fmt($p['entrada_em'], true)) . '</span>' : '<span class="badge text-bg-light border">' . e(t('staff.ainda_nao')) . '</span>' ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$participantes): ?>
        <tr><td colspan="4" class="text-center text-muted py-4"><?= e(t('staff.participante_nao_encontrado')) ?></td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>
