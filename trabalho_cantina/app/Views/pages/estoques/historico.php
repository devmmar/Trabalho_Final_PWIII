<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<div class="page-title">
    <div>
        <h1>Historico de estoque</h1>
        <p><?= esc($produto['nome']) ?> - estoque atual: <?= esc($produto['estoque']) ?></p>
    </div>
    <a class="btn btn-outline-secondary" href="<?= site_url('admin/estoque') ?>">Voltar</a>
</div>

<?php if (empty($estoques)): ?>
    <div class="empty-state">
        <p class="mb-0">Nenhuma movimentacao cadastrada.</p>
    </div>
<?php else: ?>
    <div class="panel-card table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Data</th>
                    <th>Tipo</th>
                    <th>Quantidade</th>
                    <th>Fornecedor</th>
                    <th>Observacao</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($estoques as $estoque): ?>
                    <tr>
                        <td><?= esc($estoque['created_at']) ?></td>
                        <td><?= esc($estoque['tipo']) ?></td>
                        <td class="fw-semibold"><?= esc($estoque['quantidade']) ?></td>
                        <td><?= esc($estoque['fornecedor'] ?: '-') ?></td>
                        <td><?= esc($estoque['observacao'] ?: '-') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
