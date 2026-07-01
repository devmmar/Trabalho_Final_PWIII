<?= $this->extend('templates/auth') ?>

<?= $this->section('conteudo') ?>
<h1>Recuperar senha</h1>
<p class="subtitle">Informe seu e-mail para receber o link de redefinicao.</p>

<?php if (session()->getFlashdata('sucesso')): ?>
    <p class="alert alert-success"><?= session()->getFlashdata('sucesso') ?></p>
<?php endif; ?>

<?php if (session()->getFlashdata('erros')): ?>
    <p class="alert alert-error"><?= esc(session()->getFlashdata('erros')) ?></p>
<?php endif; ?>

<form action="<?= site_url('recuperar-senha') ?>" method="post">
    <?= csrf_field() ?>

    <label>
        E-mail
        <input name="email" type="email" placeholder="voce@email.com" value="<?= esc(old('email')) ?>" required>
    </label>

    <button type="submit">Enviar link</button>
</form>

<div class="links">
    <a href="<?= site_url('login') ?>">Voltar para login</a>
</div>
<?= $this->endSection() ?>
