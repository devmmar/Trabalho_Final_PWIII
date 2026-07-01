<?= $this->extend('templates/auth') ?>

<?= $this->section('conteudo') ?>
<h1>Nova senha</h1>
<p class="subtitle">Cadastre uma nova senha para sua conta.</p>

<?php if (session()->getFlashdata('erros')): ?>
    <p class="alert alert-error"><?= esc(session()->getFlashdata('erros')) ?></p>
<?php endif; ?>

<form action="<?= site_url('redefinir-senha') ?>" method="post">
    <?= csrf_field() ?>
    <input type="hidden" name="token" value="<?= esc($token) ?>">

    <label>
        Nova senha
        <input type="password" name="senha" placeholder="Nova senha" required>
    </label>

    <label>
        Confirmar senha
        <input type="password" name="confirmar_senha" placeholder="Repita a senha" required>
    </label>

    <button type="submit">Salvar nova senha</button>
</form>
<?= $this->endSection() ?>
