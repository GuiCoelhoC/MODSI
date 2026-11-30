<?php /** UC11 @var array $i  @var array $tentativas */ ?>
<h1 class="h3 mb-3"><?= e(t('pagamento.titulo')) ?></h1>

<div class="row g-4">
  <div class="col-lg-7">
    <div class="card">
      <div class="card-body">
        <h2 class="h5"><?= e($i['festival']) ?></h2>
        <p class="text-muted mb-3"><?= e($i['localizacao']) ?> · <?= e(data_fmt($i['data_inicio'])) ?></p>
        <p class="fs-4 fw-semibold"><?= e(t('inscricao.valor')) ?>: <?= e(dinheiro($i['valor'])) ?></p>

        <form method="post" action="<?= e(url('participante/pagar', ['id' => $i['id_inscricao']])) ?>">
          <?= csrf_campo() ?>
          <fieldset class="mb-3">
            <legend class="form-label fs-6"><?= e(t('pagamento.metodo')) ?></legend>
            <?php foreach (Inscricao::METODOS as $n => $m): ?>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="metodo" id="metodo-<?= e($m) ?>" value="<?= e($m) ?>"<?= $n === 0 ? ' checked' : '' ?>>
                <label class="form-check-label" for="metodo-<?= e($m) ?>"><?= e(t('pagamento.' . $m)) ?></label>
              </div>
            <?php endforeach; ?>
          </fieldset>
          <div class="form-check mb-3 p-3 ps-5 bg-light rounded border">
            <input class="form-check-input" type="checkbox" name="simular_recusa" id="simular_recusa" value="1">
            <label class="form-check-label" for="simular_recusa"><?= e(t('pagamento.simular_recusa')) ?></label>
          </div>
          <button class="btn btn-primary" type="submit"><i class="bi bi-lock"></i> <?= e(t('pagamento.confirmar', ['valor' => dinheiro($i['valor'])])) ?></button>
          <a class="btn btn-link" href="<?= e(url('participante/index')) ?>"><?= e(t('pagamento.mais_tarde')) ?></a>
        </form>
        <p class="small text-muted mt-3 mb-0"><i class="bi bi-info-circle"></i> <?= e(t('app.pagamentos_simulados')) ?></p>
      </div>
    </div>
  </div>

  <?php if ($tentativas): ?>
    <div class="col-lg-5">
      <h2 class="h6"><?= e(t('pagamento.tentativas')) ?></h2>
      <ul class="list-group">
        <?php foreach ($tentativas as $p): ?>
          <li class="list-group-item d-flex justify-content-between">
            <span><?= e(data_fmt($p['criado_em'], true)) ?> · <?= e(t('pagamento.' . $p['metodo'])) ?></span>
            <span class="badge text-bg-<?= $p['resultado'] === 'aprovado' ? 'success' : 'danger' ?>"><?= e(t('pagamento.resultado_' . $p['resultado'])) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>
</div>
