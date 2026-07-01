<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<div class="page-title">
    <div>
        <h1>Gestao de estoques</h1>
        <p>Acompanhe entradas, saidas e saldo atual dos produtos.</p>
    </div>
</div>

<?php if (empty($produtos)): ?>
    <div class="empty-state">
        <p>Nenhum produto cadastrado.</p>
        <a class="btn btn-primary" href="<?= site_url('admin/lanches/novo') ?>">Cadastrar produto</a>
    </div>
<?php else: ?>
    <div class="panel-card table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Estoque atual</th>
                    <th class="text-end">Acoes</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produtos as $produto): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($produto['nome']) ?></td>
                        <td><span class="status-pill status-neutral"><?= esc($produto['estoque']) ?> un.</span></td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-outline-success" href="<?= site_url('admin/estoque/adicionar/' . $produto['id']) ?>">Adicionar</a>
                            <a class="btn btn-sm btn-outline-warning" href="<?= site_url('admin/estoque/remover/' . $produto['id']) ?>">Remover</a>
                            <a class="btn btn-sm btn-outline-primary" href="<?= site_url('admin/estoque/historico/' . $produto['id']) ?>">Historico</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
