<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<?php
$filtros = $dados['filtros'] ?? [];
$vendas = $dados['vendas'] ?? [];
$grafico = $dados['grafico'] ?? [];
$totalVendido = array_sum(array_map(static fn ($venda) => (float) ($venda['valor_total'] ?? 0), $vendas));
$diasComVenda = count($vendas);
?>

<div class="page-title">
    <div>
        <h1>Painel de vendas</h1>
        <p>Acompanhe o valor vendido por data e a tendencia dos ultimos dias.</p>
    </div>
</div>

<div class="panel-card filter-card mb-4">
    <form method="get" action="<?= site_url('admin/relatorios/vendas') ?>" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label fw-semibold">Inicio</label>
            <input class="form-control" type="date" name="inicio" value="<?= esc($filtros['inicio'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Fim</label>
            <input class="form-control" type="date" name="fim" value="<?= esc($filtros['fim'] ?? '') ?>">
        </div>
        <div class="col-md-4">
            <button class="btn btn-primary" type="submit">Filtrar</button>
            <a class="btn btn-outline-secondary" href="<?= site_url('admin/relatorios/vendas') ?>">Limpar</a>
        </div>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-4">
        <div class="panel-card metric-card">
            <div class="metric-label">Total vendido</div>
            <p class="metric-value">R$ <?= number_format($totalVendido, 2, ',', '.') ?></p>
        </div>
    </div>

    <div class="col-md-6 col-xl-4">
        <div class="panel-card metric-card">
            <div class="metric-label">Dias com venda</div>
            <p class="metric-value"><?= esc($diasComVenda) ?></p>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="panel-card table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th class="text-end">Valor total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($vendas as $venda): ?>
                        <tr>
                            <td><?= esc($venda['data']) ?></td>
                            <td class="text-end fw-semibold">R$ <?= number_format((float) $venda['valor_total'], 2, ',', '.') ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="panel-card p-4">
            <h5 class="mb-3">Grafico de vendas dos ultimos 10 dias</h5>
            <div style="height: 280px;">
                <canvas id="graficoVendas"></canvas>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const pontos = <?= json_encode($grafico) ?>;
    new Chart(document.getElementById('graficoVendas'), {
        type: 'line',
        data: {
            labels: pontos.map((item) => item.data),
            datasets: [{
                label: 'Valor vendido',
                data: pontos.map((item) => Number(item.valor_total)),
                borderColor: '#1769aa',
                backgroundColor: 'rgba(23, 105, 170, .12)',
                tension: .3,
                fill: true
            }]
        },
        options: {
            maintainAspectRatio: false,
            scales: {
                y: {
                    ticks: {
                        callback: (value) => 'R$ ' + Number(value).toFixed(2).replace('.', ',')
                    }
                }
            }
        }
    });
</script>

<?= $this->endSection() ?>
