<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<div class="page-title">
    <div>
        <h1>Usuarios</h1>
        <p>Cadastre, edite, bloqueie e desbloqueie acessos ao painel.</p>
    </div>
    <a class="btn btn-primary" href="<?= site_url('admin/usuarios/novo') ?>">Novo usuario</a>
</div>

<div class="panel-card table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>E-mail</th>
                <th>Tipo</th>
                <th>Status</th>
                <th class="text-end">Acoes</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($usuario['email']) ?></td>
                    <td><?= esc($usuario['tipo']) ?></td>
                    <td>
                        <?php if ((int) ($usuario['bloqueado'] ?? 0) === 1): ?>
                            <span class="status-pill status-off">Bloqueado</span>
                        <?php else: ?>
                            <span class="status-pill status-ok">Ativo</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/usuarios/editar/' . $usuario['id']) ?>">Editar</a>
                        <?php if ((int) ($usuario['bloqueado'] ?? 0) === 1): ?>
                            <form class="d-inline" method="post" action="<?= site_url('admin/usuarios/desbloquear/' . $usuario['id']) ?>">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-success" type="submit">Desbloquear</button>
                            </form>
                        <?php else: ?>
                            <form class="d-inline" method="post" action="<?= site_url('admin/usuarios/bloquear/' . $usuario['id']) ?>">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger" type="submit">Bloquear</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
