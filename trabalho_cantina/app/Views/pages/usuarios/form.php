<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<div class="page-title">
    <div>
        <h1><?= empty($usuario) ? 'Novo usuario' : 'Editar usuario' ?></h1>
        <p>Defina o acesso e o tipo de permissao.</p>
    </div>
</div>

<?php if (session()->getFlashdata('erros')): ?>
    <div class="alert alert-danger"><?= esc(session()->getFlashdata('erros')) ?></div>
<?php endif; ?>

<div class="panel-card form-panel">
    <form method="post" action="<?= $acao ?>">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label fw-semibold">E-mail</label>
            <input class="form-control" type="email" name="email" value="<?= esc(old('email', $usuario['email'] ?? '')) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Senha <?= empty($usuario) ? '' : '(preencha apenas para trocar)' ?></label>
            <input class="form-control" type="password" name="senha" <?= empty($usuario) ? 'required' : '' ?>>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Tipo</label>
            <select class="form-select" name="tipo">
                <option value="usuario" <?= ($usuario['tipo'] ?? '') === 'usuario' ? 'selected' : '' ?>>Usuario</option>
                <option value="admin" <?= ($usuario['tipo'] ?? 'admin') === 'admin' ? 'selected' : '' ?>>Super Admin</option>
            </select>
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="bloqueado" value="1" id="bloqueado" <?= (int) ($usuario['bloqueado'] ?? 0) === 1 ? 'checked' : '' ?>>
            <label class="form-check-label" for="bloqueado">Bloqueado</label>
        </div>

        <button class="btn btn-primary" type="submit">Salvar</button>
        <a class="btn btn-outline-secondary" href="<?= site_url('admin/usuarios') ?>">Cancelar</a>
    </form>
</div>

<?= $this->endSection() ?>
