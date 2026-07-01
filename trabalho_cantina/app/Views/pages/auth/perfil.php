<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<div class="page-title">
    <div>
        <h1>Meus dados</h1>
        <p>Atualize seu e-mail e, se quiser, troque sua senha.</p>
    </div>
</div>

<?php if (session()->getFlashdata('sucesso')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('sucesso')) ?></div>
<?php endif; ?>

<?php if (session()->getFlashdata('erros')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('erros')) ?></div>
<?php endif; ?>

<div class="panel-card form-panel">
    <form method="post" action="<?= site_url('perfil') ?>">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label fw-semibold">E-mail</label>
            <input class="form-control" type="email" name="email" value="<?= esc(old('email', $usuario['email'] ?? '')) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Nova senha</label>
            <input class="form-control" type="password" name="senha" placeholder="Deixe em branco para manter">
        </div>

        <button class="btn btn-primary" type="submit">Salvar meus dados</button>
    </form>
</div>

<?= $this->endSection() ?>
