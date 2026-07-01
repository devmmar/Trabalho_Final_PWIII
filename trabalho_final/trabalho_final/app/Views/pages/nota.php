<?= $this->extend('templates/totem') ?>

<?= $this->section('conteudo') ?>
<div class="container">
    <div class="card mt-4">
        <div class="card-body">
            <a class="logo mb-3" href="<?= site_url('/') ?>">Lancheria</a>
            <h2>Nota do pedido</h2>
            <p>Pedido numero: <strong id="numero-pedido"></strong></p>
            <div id="nota-itens"></div>
            <h4 class="mt-3">Total: R$ <span id="nota-total"></span></h4>
            <a class="btn btn-dark mt-3" href="<?= site_url('/') ?>" onclick="novoPedido()">Novo pedido</a>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function montarNota() {
        const nota = JSON.parse(localStorage.getItem('nota') || 'null');

        if (!nota) {
            document.getElementById('nota-itens').innerHTML = '<div class="alert alert-warning">Nenhum pedido finalizado.</div>';
            document.getElementById('nota-total').innerText = '0,00';
            return;
        }

        document.getElementById('numero-pedido').innerText = nota.id_pedido;
        document.getElementById('nota-total').innerText = dinheiro(nota.total);
        document.getElementById('nota-itens').innerHTML = `
            <ul class="list-group mb-3">
                ${nota.itens.map((item) => `
                    <li class="list-group-item d-flex justify-content-between">
                        <span>${item.quantidade}x ${item.nome}</span>
                        <strong>R$ ${dinheiro(item.preco * item.quantidade)}</strong>
                    </li>
                `).join('')}
            </ul>
        `;
    }

    function novoPedido() {
        localStorage.removeItem('nota');
        localStorage.removeItem('carrinho');
    }

    montarNota();
</script>
<?= $this->endSection() ?>
