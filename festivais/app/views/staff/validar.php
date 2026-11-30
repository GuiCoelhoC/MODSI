<?php /** UC24 + UC25 @var array $f  @var array $contadores */
require APP . '/views/staff/_menu.php';
?>
<div id="validacao" class="row g-4"
     data-url-verificar="<?= e(url('staff/verificar')) ?>"
     data-url-validar="<?= e(url('staff/validar')) ?>"
     data-festival="<?= (int) $f['id_festival'] ?>"
     data-codigo-inicial="<?= e($codigoInicial) ?>">
  <div class="col-lg-6">
    <div class="card mb-3">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-camera"></i> <?= e(t('staff.ler_qr')) ?></span>
        <button class="btn btn-sm btn-outline-primary" type="button" id="btn-camera"
                data-texto-iniciar="<?= e(t('staff.ligar_camera')) ?>" data-texto-parar="<?= e(t('staff.desligar_camera')) ?>"><?= e(t('staff.ligar_camera')) ?></button>
      </div>
      <div class="card-body">
        <div id="leitor" class="bg-light rounded" style="min-height: 2rem"></div>
        <p class="small text-muted mt-2 mb-0" id="ajuda-camera"><?= e(t('staff.ajuda_camera')) ?></p>
      </div>
    </div>
    <form id="form-codigo" class="card card-body" autocomplete="off">
      <label class="form-label" for="codigo"><?= e(t('staff.codigo_manual')) ?></label>
      <div class="input-group">
        <input class="form-control font-monospace text-uppercase" id="codigo" name="codigo" placeholder="XXXX-XXXX-XXXX" maxlength="80" required>
        <button class="btn btn-primary" type="submit"><?= e(t('staff.verificar')) ?></button>
      </div>
    </form>
  </div>

  <div class="col-lg-6">
    <div id="resultado" class="card mb-3 d-none" aria-live="assertive">
      <div class="card-body text-center">
        <i id="resultado-icone" class="bi fs-1"></i>
        <p id="resultado-mensagem" class="fs-5 fw-semibold mb-1"></p>
        <p id="resultado-participante" class="mb-1"></p>
        <p id="resultado-hora" class="small text-muted mb-3"></p>
        <button id="btn-confirmar" class="btn btn-success btn-lg d-none" type="button"><i class="bi bi-door-open"></i> <?= e(t('staff.confirmar_entrada')) ?></button>
        <button id="btn-seguinte" class="btn btn-outline-secondary d-none" type="button"><?= e(t('staff.seguinte')) ?></button>
      </div>
    </div>
    <div class="card"><div class="card-body d-flex justify-content-around text-center">
      <div><div class="small text-muted"><?= e(t('festival.entradas')) ?></div><div class="fs-3 fw-semibold" id="cont-entradas"><?= (int) $contadores['entradas'] ?></div></div>
      <div><div class="small text-muted"><?= e(t('inscricao.confirmada')) ?></div><div class="fs-3 fw-semibold" id="cont-confirmadas"><?= (int) $contadores['confirmadas'] ?></div></div>
    </div></div>
    <?php if (!$f['decorre_hoje']): ?>
      <div class="alert alert-warning mt-3 small"><?= e(t('entrada.FESTIVAL_NAO_DECORRE')) ?></div>
    <?php endif; ?>
  </div>
</div>
