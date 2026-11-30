<?php /** @var array $dados  @var array $erros */ ?>
<div class="form-auth mx-auto">
  <h1 class="h3 mb-3"><?= e(t('auth.criar_conta')) ?></h1>

  <form method="post" action="<?= e(url('auth/registo')) ?>" novalidate>
    <?= csrf_campo() ?>
    <div class="mb-3">
      <label class="form-label" for="nome"><?= e(t('campo.nome')) ?></label>
      <input class="form-control<?= erro_classe($erros, 'nome') ?>" id="nome" name="nome"
             value="<?= valor($dados, 'nome') ?>" maxlength="120" autocomplete="name" required autofocus>
      <?= erro_msg($erros, 'nome') ?>
    </div>
    <div class="mb-3">
      <label class="form-label" for="email"><?= e(t('campo.email')) ?></label>
      <input class="form-control<?= erro_classe($erros, 'email') ?>" type="email" id="email" name="email"
             value="<?= valor($dados, 'email') ?>" maxlength="254" autocomplete="email" required>
      <?= erro_msg($erros, 'email') ?>
    </div>
    <div class="mb-3">
      <label class="form-label" for="password"><?= e(t('campo.password')) ?></label>
      <input class="form-control<?= erro_classe($erros, 'password') ?>" type="password" id="password" name="password"
             minlength="<?= Validacao::PASSWORD_MIN ?>" autocomplete="new-password" required>
      <div class="form-text"><?= e(t('validacao.password_curta', ['n' => Validacao::PASSWORD_MIN])) ?></div>
      <?= erro_msg($erros, 'password') ?>
    </div>
    <div class="mb-3">
      <label class="form-label" for="password_confirmacao"><?= e(t('campo.password_confirmacao')) ?></label>
      <input class="form-control<?= erro_classe($erros, 'password_confirmacao') ?>" type="password"
             id="password_confirmacao" name="password_confirmacao" autocomplete="new-password" required>
      <?= erro_msg($erros, 'password_confirmacao') ?>
    </div>
    <button class="btn btn-primary w-100" type="submit"><?= e(t('auth.criar_conta')) ?></button>
  </form>

  <p class="text-center mt-3 mb-0">
    <?= e(t('auth.ja_tem_conta')) ?> <a href="<?= e(url('auth/login')) ?>"><?= e(t('auth.entrar')) ?></a>
  </p>
</div>
