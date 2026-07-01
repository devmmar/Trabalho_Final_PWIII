<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<?php
$filtros = $dados['filtros'] ?? [];
$produtos = $dados['produtos'] ?? [];
$categorias = $dados['categorias'] ?? [];
?>

<div class="page-title">
    <div>
        <h1>Painel de consumo</h1>
        <p>Veja a quantidade consumida por produto, categoria e periodo.</p>
    </div>
</div>

<div class="panel-card filter-card mb-4">
    <form method="get" action="<?= site_url('admin/relatorios/consumo') ?>" class="row g-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label fw-semibold">Categoria</label>
            <select class="form-select" name="categoria">
                <option value="Todos">Todos</option>
                <?php foreach ($categorias as $categoria): ?>
                    <option value="<?= esc($categoria) ?>" <?= ($filtros['categoria'] ?? '') === $categoria ? 'selected' : '' ?>><?= esc($categoria) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold">Inicio</label>
            <input class="form-control" type="date" name="inicio" value="<?= esc($filtros['inicio'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label fw-semibold">Fim</label>
            <input class="form-control" type="date" name="fim" value="<?= esc($filtros['fim'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <button class="btn btn-primary" type="submit">Filtrar</button>
            <a class="btn btn-outline-secondary" href="<?= site_url('admin/relatorios/consumo') ?>">Desde sempre</a>
        </div>
    </form>
</div>

<div class="panel-card table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Produto</th>
                <th>Categoria</th>
                <th>Disponivel</th>
                <th>Estoque atual</th>
                <th>Quantidade</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produtos as $produto): ?>
                <tr>
                    <td class="fw-semibold"><?= esc($produto['nome']) ?></td>
                    <td><?= esc($produto['tipo']) ?></td>
                    <td>
                        <?php if ((int) $produto['disponivel'] === 1): ?>
                            <span class="status-pill status-ok">Sim</span>
                        <?php else: ?>
                            <span class="status-pill status-off">Nao</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="status-pill status-neutral"><?= esc($produto['estoque']) ?> un.</span></td>
                    <td class="fw-semibold"><?= esc($produto['quantidade']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
