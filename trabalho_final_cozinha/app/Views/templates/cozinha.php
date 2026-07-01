<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cozinha - Lancheria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f4f5f7;
            color: #202124;
            min-height: 100vh;
        }

        .barra-topo {
            background: #202124;
            color: #fff;
        }

        .conteudo {
            max-width: 1200px;
            padding: 24px;
        }

        .pedido-linha {
            border-left: 5px solid #6c757d;
        }

        .pedido-linha[data-status="novo"] {
            border-left-color: #dc3545;
        }

        .pedido-linha[data-status="em_preparo"] {
            border-left-color: #ffc107;
        }

        .pedido-linha[data-status="finalizado"] {
            border-left-color: #198754;
        }

        .pedido-linha[data-status="cancelado"] {
            border-left-color: #6c757d;
        }

        .cupom-area {
            align-items: flex-start;
            display: flex;
            justify-content: center;
        }

        .cupom-fiscal {
            background: #fff;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .12);
            color: #111;
            font-family: "Courier New", monospace;
            max-width: 520px;
            padding: 34px 28px;
            position: relative;
            width: 100%;
        }

        .cupom-fiscal::before,
        .cupom-fiscal::after {
            background:
                linear-gradient(135deg, #f4f5f7 12px, transparent 0) 0 0,
                linear-gradient(225deg, #f4f5f7 12px, transparent 0) 0 0;
            background-size: 24px 24px;
            content: "";
            height: 24px;
            left: 0;
            position: absolute;
            width: 100%;
        }

        .cupom-fiscal::before {
            top: 0;
        }

        .cupom-fiscal::after {
            bottom: 0;
            transform: rotate(180deg);
        }

        .cupom-titulo {
            border-bottom: 2px dashed #111;
            margin-bottom: 18px;
            padding-bottom: 14px;
            text-align: center;
        }

        .cupom-item {
            border-bottom: 1px dashed #adb5bd;
            padding: 10px 0;
        }

        .cupom-total {
            border-top: 2px dashed #111;
            font-size: 22px;
            margin-top: 18px;
            padding-top: 16px;
        }

        .filtros-pedidos {
            overflow-x: auto;
        }

        @media (max-width: 768px) {
            .conteudo {
                padding: 16px;
            }
        }
    </style>
</head>
<body>
    <header class="barra-topo">
        <div class="container-fluid conteudo d-flex align-items-center justify-content-between py-3">
            <a class="h4 text-white text-decoration-none mb-0" href="<?= site_url('/') ?>">Cozinha</a>
            <span>Pedidos da lancheria</span>
        </div>
    </header>

    <main class="container-fluid conteudo">
        <?php if (session()->getFlashdata('mensagem')) : ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('mensagem')) ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('erro')) : ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('erro')) ?></div>
        <?php endif; ?>

        <?= $this->renderSection('conteudo') ?>
    </main>

    <script>
        const apiKey = '<?= esc($apiKey) ?>';
        const apiBaseUrl = '<?= rtrim(esc($apiBaseUrl), '/') ?>';
        const apiPedidos = `${apiBaseUrl}/api/pedidos`;
        const urlCozinha = '<?= site_url('/') ?>';
        const urlPedido = '<?= site_url('pedido') ?>';
        const urlPedidoAcao = '<?= site_url('pedido') ?>';

        function dinheiro(valor) {
            return Number(valor).toFixed(2).replace('.', ',');
        }

        function classeStatus(status) {
            if (status === 'em_preparo') {
                return 'text-bg-warning';
            }

            if (status === 'finalizado') {
                return 'text-bg-success';
            }

            if (status === 'cancelado') {
                return 'text-bg-secondary';
            }

            return 'text-bg-danger';
        }

        function textoStatus(status) {
            const nomes = {
                novo: 'Novo',
                em_preparo: 'Em preparo',
                finalizado: 'Finalizado',
                cancelado: 'Cancelado'
            };

            return nomes[status] || status;
        }
    </script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
