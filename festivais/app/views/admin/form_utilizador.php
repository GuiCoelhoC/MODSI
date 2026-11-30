<?php /** UC27/UC28 @var ?array $conta (null = nova)  @var array $dados  @var array $erros */
$separador = 'utilizadores'; require APP . '/views/admin/_menu.php';
$acao = $conta ? url('admin/editarUtilizador', ['id' => $conta['id_utilizador']]) : url('admin/novoUtilizador');
?>
<div class="card" style="max-width: 40rem">
  <div class="card-header"><?= e($conta ? t('admin.editar_conta') : t('admin.nova_conta')) ?></div>
  <div class="card-body">
    <form method="post" action="<?= e($acao) ?>" novalidate>
      <?= csrf_campo() ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label" for="nome"><?= e(t('campo.nome')) ?></label>
          <input class="form-control<?= erro_classe($erros, 'nome') ?>" id="nome" name="nome" value="<?= valor($dados, 'nome') ?>" maxlength="120" required>
          <?= erro_msg($erros, 'nome') ?>
        </div>
        <div class="col-md-6">
          <label class="form-label" for="email"><?= e(t('campo.email')) ?></label>
          <input class="form-control<?= erro_classe($erros, 'email') ?>" type="email" id="email" name="email" value="<?= valor($dados, 'email') ?>" maxlength="254" required>
          <?= erro_msg($erros, 'email') ?>
        </div>
        <div class="col-md-6">
          <label class="form-label" for="perfil_codigo"><?= e(t('perfil.perfil_conta')) ?></label>
          <select class="form-select" id="perfil_codigo" name="perfil_codigo">
            <?php foreach (Administracao::PERFIS as $p): ?>
              <option value="<?= $p ?>"<?= ($dados['perfil_codigo'] ?? '') === $p ? ' selected' : '' ?>><?= e(t('perfil.' . $p)) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <?php if ($conta): ?>
          <div class="col-md-6 d-flex align-items-end">
            <div class="form-check form-switch mb-2">
              <input class="form-check-input" type="checkbox" role="switch" id="ativo" name="ativo" value="1"<?= !empty($dados['ativo']) ? ' checked' : '' ?>>
              <label class="form-check-label" for="ativo"><?= e(t('admin.conta_ativa')) ?></label>
            </div>
          </div>
          <div class="col-12"><p class="small text-muted mb-0"><?= e(t('admin.ajuda_perfil')) ?></p></div>
        <?php else: ?>
          <div class="col-md-6">
            <label class="form-label" for="idioma"><?= e(t('campo.idioma')) ?></label>
            <select class="form-select<?= erro_classe($erros, 'idioma') ?>" id="idioma" name="idioma">
              <?php foreach (Lang::IDIOMAS as $i): ?>
                <option value="<?= $i ?>"<?= ($dados['idioma'] ?? '') === $i ? ' selected' : '' ?>><?= e(t('idioma.' . $i)) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="password"><?= e(t('campo.password')) ?></label>
            <input class="form-control<?= erro_classe($erros, 'password') ?>" type="password" id="password" name="password" autocomplete="new-password" required>
            <?= erro_msg($erros, 'password') ?>
          </div>
          <div class="col-md-6">
            <label class="form-label" for="password_confirmacao"><?= e(t('campo.password_confirmacao')) ?></label>
            <input class="form-control<?= erro_classe($erros, 'password_confirmacao') ?>" type="password" id="password_confirmacao" name="password_confirmacao" autocomplete="new-password" required>
            <?= erro_msg($erros, 'password_confirmacao') ?>
          </div>
        <?php endif; ?>
      </div>
      <div class="mt-4">
        <button class="btn btn-primary" type="submit"><?= e(t('comum.guardar')) ?></button>
        <a class="btn btn-link" href="<?= e(url('admin/utilizadores')) ?>"><?= e(t('comum.cancelar')) ?></a>
      </div>
    </form>
  </div>
</div>
