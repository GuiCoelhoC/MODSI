<?php
/**
 * UC04 + UC05
 * @var array $f  @var array $programacao  @var array $artistas  @var ?array $inscricao
 */
?>
<nav aria-label="breadcrumb">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="<?= e(url('festivais/index')) ?>"><?= e(t('menu.festivais')) ?></a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= e($f['nome']) ?></li>
  </ol>
</nav>

<?php $c = contagem($f['data_inicio'], $f['data_fim']); $agora = date('Y-m-d H:i:s'); ?>
<header class="cabecalho-festival mb-4" style="--matiz: <?= matiz($f['id_festival']) ?>">
  <span class="badge rounded-pill <?= $c['tipo'] === 'ao_vivo' ? 'text-bg-light text-danger' : 'bg-dark bg-opacity-25' ?> mb-2">
    <?php if ($c['tipo'] === 'ao_vivo'): ?><span class="ponto-vivo"></span><?php endif; ?><?= e($c['texto']) ?>
  </span>
  <h1 class="display-6 fw-bold mb-2"><?= e($f['nome']) ?></h1>
  <p class="mb-0 opacity-75">
    <i class="bi bi-geo-alt"></i> <?= e($f['localizacao']) ?> &nbsp;·&nbsp;
    <i class="bi bi-calendar-event"></i> <?= e(data_fmt($f['data_inicio'])) ?><?= $f['data_fim'] !== $f['data_inicio'] ? ' – ' . e(data_fmt($f['data_fim'])) : '' ?>
  </p>
</header>

<div class="row g-4">
  <div class="col-lg-8">
    <p class="lead"><?= nl2br(e($f['descricao'])) ?></p>

    <ul class="nav nav-tabs mt-4" role="tablist">
      <li class="nav-item" role="presentation">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-programacao" type="button" role="tab"><?= e(t('festival.programacao')) ?></button>
      </li>
      <li class="nav-item" role="presentation">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-artistas" type="button" role="tab"><?= e(t('festival.artistas')) ?> (<?= count($artistas) ?>)</button>
      </li>
    </ul>

    <div class="tab-content border border-top-0 rounded-bottom p-3">
      <div class="tab-pane fade show active" id="tab-programacao" role="tabpanel">
        <?php if (!$programacao): ?>
          <p class="text-muted mb-0"><?= e(t('festival.programacao_em_breve')) ?></p>
        <?php else: ?>
          <?php foreach ($programacao as $dia => $atuacoes): ?>
            <h2 class="h6 dia-programacao ps-2 mt-3"><?= e(data_fmt($dia)) ?></h2>
            <div class="table-responsive">
              <table class="table table-sm align-middle mb-2">
                <thead class="visually-hidden">
                  <tr><th><?= e(t('festival.horario')) ?></th><th><?= e(t('festival.artista')) ?></th><th><?= e(t('festival.palco')) ?></th></tr>
                </thead>
                <tbody>
                  <?php foreach ($atuacoes as $a):
                      $aDecorrer = $a['inicio'] <= $agora && $agora < $a['fim'];
                      $passada = $a['fim'] <= $agora; ?>
                    <tr class="<?= $aDecorrer ? 'atuacao-agora' : ($passada ? 'atuacao-passada' : '') ?>">
                      <td class="hora text-muted"><?= e(hora_fmt($a['inicio'])) ?>–<?= e(hora_fmt($a['fim'])) ?></td>
                      <td>
                        <?php if ($aDecorrer): ?><span class="badge rounded-pill text-bg-danger me-1"><span class="ponto-vivo bg-white"></span><?= e(t('festival.agora')) ?></span><?php endif; ?>
                        <strong><?= e($a['artista']) ?></strong> <span class="text-muted small"><?= e($a['genero']) ?></span></td>
                      <td class="text-end"><span class="badge text-bg-light border"><?= e($a['palco']) ?></span></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <div class="tab-pane fade" id="tab-artistas" role="tabpanel">
        <?php if (!$artistas): ?>
          <p class="text-muted mb-0"><?= e(t('festival.programacao_em_breve')) ?></p>
        <?php else: ?>
          <div class="accordion accordion-flush" id="lista-artistas">
            <?php foreach ($artistas as $a): $idA = 'artista-' . (int) $a['id_artista']; ?>
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $idA ?>">
                    <?= e($a['nome']) ?> <span class="text-muted small ms-2"><?= e($a['genero']) ?></span>
                  </button>
                </h3>
                <div id="<?= $idA ?>" class="accordion-collapse collapse" data-bs-parent="#lista-artistas">
                  <div class="accordion-body"><?= nl2br(e($a['biografia'])) ?></div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card sticky-lg-top" style="top: 5rem">
      <div class="card-body">
        <p class="mb-2"><i class="bi bi-person-badge"></i> <?= e(t('festival.organizado_por', ['nome' => $f['organizador']])) ?></p>
        <p class="fs-4 fw-semibold mb-2"><?= e(dinheiro($f['preco'])) ?></p>
        <div class="mb-3"><?php require APP . '/views/festivais/_estado_inscricoes.php'; ?></div>
        <dl class="small mb-3">
          <dt><?= e(t('festival.periodo_inscricoes')) ?></dt>
          <dd><?= e(data_fmt($f['inscricoes_abrem'], true)) ?> – <?= e(data_fmt($f['inscricoes_fecham'], true)) ?></dd>
          <dt><?= e(t('festival.cancelamento_ate')) ?></dt>
          <dd class="mb-0"><?= e(data_fmt($f['cancelamento_ate'], true)) ?></dd>
        </dl>

        <?php if ($inscricao): ?>
          <div class="alert alert-success small mb-2">
            <?= e(t('festival.ja_inscrito', ['estado' => t('inscricao.' . $inscricao['estado'])])) ?>
          </div>
          <a class="btn btn-outline-primary w-100" href="<?= e(url('participante/index')) ?>"><?= e(t('menu.minhas_inscricoes')) ?></a>
        <?php elseif ($f['inscricoes_abertas']): ?>
          <?php if (Auth::tem('PARTICIPANTE')): ?>
            <form method="post" action="<?= e(url('participante/inscrever')) ?>">
              <?= csrf_campo() ?>
              <input type="hidden" name="id_festival" value="<?= (int) $f['id_festival'] ?>">
              <button class="btn btn-primary w-100" type="submit"><?= e(t('festival.inscrever')) ?></button>
            </form>
          <?php elseif (!Auth::utilizador()): ?>
            <a class="btn btn-primary w-100" href="<?= e(url('auth/login')) ?>"><?= e(t('festival.entrar_para_inscrever')) ?></a>
          <?php else: ?>
            <p class="small text-muted mb-0"><?= e(t('festival.so_participantes')) ?></p>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
