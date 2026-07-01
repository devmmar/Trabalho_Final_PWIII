<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Totem Lancheria</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            min-height: 100vh;
        }

        main {
            min-height: 100vh;
            padding: 24px;
        }

        .topo {
            align-items: center;
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .logo {
            background: #212529;
            border-radius: 8px;
            color: #fff;
            display: inline-block;
            font-size: 34px;
            font-weight: 700;
            padding: 18px 24px;
            text-decoration: none;
        }

        .totem-identificacao {
            color: #6c757d;
            font-weight: 700;
            letter-spacing: 0;
            text-transform: uppercase;
        }

        .produto-card {
            height: 100%;
        }

        .produto-foto {
            align-items: center;
            background: #e9ecef;
            border-radius: 8px;
            display: flex;
            font-size: 22px;
            height: 150px;
            justify-content: center;
            overflow: hidden;
        }

        .produto-foto img {
            height: 100%;
            object-fit: cover;
            width: 100%;
        }

        .categoria-btn.ativo {
            background: #212529;
            color: #fff;
        }

        .resumo-carrinho {
            bottom: 0;
            left: 0;
            position: sticky;
            right: 0;
            z-index: 10;
        }

        .cupom-area {
            align-items: flex-start;
            display: flex;
            justify-content: center;
            padding: 24px 0;
        }

        .cupom-fiscal {
            background: #fff;
            box-shadow: 0 12px 30px rgba(0, 0, 0, .12);
            color: #111;
            font-family: "Courier New", monospace;
            max-width: 440px;
            padding: 34px 28px;
            position: relative;
            width: 100%;
        }

        .cupom-fiscal::before,
        .cupom-fiscal::after {
            background:
                linear-gradient(135deg, #f8f9fa 12px, transparent 0) 0 0,
                linear-gradient(225deg, #f8f9fa 12px, transparent 0) 0 0;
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

        @media (max-width: 768px) {
            main {
                padding: 14px;
            }

            .topo {
                align-items: flex-start;
                flex-direction: column;
                gap: 12px;
            }
        }
    </style>
</head>
<body>
    <main>
        <?= $this->renderSection('conteudo') ?>
    </main>

    <script>
        const apiKey = '<?= esc($apiKey) ?>';
        const apiBaseUrl = '<?= rtrim(esc($apiBaseUrl), '/') ?>';
        const apiProdutos = `${apiBaseUrl}/api/produtos`;
        const apiCheckout = `${apiBaseUrl}/api/checkout`;
        const identificadorTotem = '<?= esc($totemId) ?>';
        const urlUploads = `${apiBaseUrl}/uploads/produtos`;
        const urlProdutos = '<?= site_url('produtos') ?>';
        const urlCarrinho = '<?= site_url('carrinho') ?>';
        const urlCheckout = '<?= site_url('checkout') ?>';
        const urlNota = '<?= site_url('nota') ?>';
        const urlInicio = '<?= site_url('/') ?>';

        function dinheiro(valor) {
            return Number(valor).toFixed(2).replace('.', ',');
        }

        function lerCarrinho() {
            return JSON.parse(localStorage.getItem('carrinho') || '[]');
        }

        function salvarCarrinho(carrinho) {
            localStorage.setItem('carrinho', JSON.stringify(carrinho));
            atualizarContador();
        }

        function iniciarNovoPedido() {
            localStorage.removeItem('carrinho');
            localStorage.removeItem('nota');
            localStorage.setItem('totem_id', identificadorTotem);
            localStorage.setItem('pedido_iniciado_em', new Date().toISOString());
        }

        function atualizarContador() {
            const contador = document.getElementById('contador-carrinho');
            if (!contador) {
                return;
            }

            const totalItens = lerCarrinho().reduce((total, item) => total + item.quantidade, 0);
            contador.innerText = totalItens;
        }

        function totalPedido() {
            return lerCarrinho().reduce((total, item) => total + (item.preco * item.quantidade), 0);
        }

        function montarResumoPedido(elementoId) {
            const carrinho = lerCarrinho();
            const elemento = document.getElementById(elementoId);

            if (!elemento) {
                return;
            }

            if (carrinho.length === 0) {
                elemento.innerHTML = '<div class="alert alert-warning">Carrinho vazio.</div>';
                return;
            }

            elemento.innerHTML = `
                <ul class="list-group mb-3">
                    ${carrinho.map((item) => `
                        <li class="list-group-item d-flex justify-content-between">
                            <span>${item.quantidade}x ${item.nome}</span>
                            <strong>R$ ${dinheiro(item.preco * item.quantidade)}</strong>
                        </li>
                    `).join('')}
                </ul>
                <h5>Total: R$ ${dinheiro(totalPedido())}</h5>
            `;
        }

        atualizarContador();
    </script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
