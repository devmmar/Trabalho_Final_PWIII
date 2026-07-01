<?= $this->extend('templates/totem') ?>

<?= $this->section('conteudo') ?>
<div class="container-fluid">
    <div class="topo">
        <div>
            <a class="logo" href="<?= site_url('/') ?>">Lancheria</a>
            <div class="totem-identificacao mt-2">Totem <?= esc($totemId) ?></div>
            <h2 class="mt-3">Produtos disponiveis</h2>
        </div>
        <a class="btn btn-outline-dark" href="<?= site_url('carrinho') ?>">
            Carrinho (<span id="contador-carrinho">0</span>)
        </a>
    </div>

    <div id="categorias" class="d-flex flex-wrap gap-2 mb-4"></div>
    <div id="lista-produtos" class="row g-3"></div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let produtos = [];
    let categoriaAtual = 'Todos';

    function carregarProdutos() {
        fetch(apiProdutos, {
            headers: {
                apiKey: apiKey
            }
        })
            .then((resposta) => resposta.json())
            .then((dados) => {
                produtos = dados;
                montarCategorias();
                listarProdutos();
            });
    }

    function montarCategorias() {
        const categorias = ['Todos'];
        produtos.forEach((produto) => {
            if (!categorias.includes(produto.tipo)) {
                categorias.push(produto.tipo);
            }
        });

        document.getElementById('categorias').innerHTML = categorias.map((categoria) => `
            <button class="btn btn-outline-dark categoria-btn ${categoriaAtual === categoria ? 'ativo' : ''}" onclick="filtrarCategoria('${categoria}')">
                ${categoria}
            </button>
        `).join('');
    }

    function filtrarCategoria(categoria) {
        categoriaAtual = categoria;
        montarCategorias();
        listarProdutos();
    }

    function listarProdutos() {
        const lista = document.getElementById('lista-produtos');
        const filtrados = categoriaAtual === 'Todos'
            ? produtos
            : produtos.filter((produto) => produto.tipo === categoriaAtual);

        lista.innerHTML = filtrados.map((produto) => {
            const estoque = Number(produto.estoque || 0);
            const disponivel = Number(produto.disponivel) === 1 && estoque > 0;
            const foto = produto.foto
                ? `<img src="${urlUploads}/${produto.foto}" alt="${produto.nome}">`
                : `<span>${disponivel ? 'Foto' : 'Indisponivel'}</span>`;

            return `
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card produto-card ${disponivel ? '' : 'opacity-50'}">
                        <div class="card-body">
                            <div class="produto-foto mb-3">${foto}</div>
                            <h4>${produto.nome}</h4>
                            <p class="text-muted">${produto.tipo}</p>
                            <div class="d-flex align-items-center justify-content-between">
                                <strong>R$ ${dinheiro(produto.preco)}</strong>
                                <button class="btn btn-dark" onclick="adicionarCarrinho(${produto.id})" ${disponivel ? '' : 'disabled'}>
                                    ${disponivel ? 'Adicionar' : 'Indisponivel'}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }

    function adicionarCarrinho(id) {
        const produto = produtos.find((item) => Number(item.id) === Number(id));
        const carrinho = lerCarrinho();
        const itemCarrinho = carrinho.find((item) => Number(item.id) === Number(id));
        const estoque = Number(produto.estoque || 0);

        if (Number(produto.disponivel) !== 1 || estoque <= 0) {
            alert('Produto indisponivel no momento.');
            return;
        }

        if (itemCarrinho) {
            if (itemCarrinho.quantidade + 1 > estoque) {
                alert('Quantidade excedeu o limite disponivel para este produto.');
                return;
            }

            itemCarrinho.quantidade++;
            itemCarrinho.estoque = estoque;
            itemCarrinho.disponivel = Number(produto.disponivel);
        } else {
            carrinho.push({
                id: produto.id,
                nome: produto.nome,
                preco: Number(produto.preco),
                estoque: estoque,
                disponivel: Number(produto.disponivel),
                quantidade: 1,
            });
        }

        salvarCarrinho(carrinho);
    }

    carregarProdutos();
</script>
<?= $this->endSection() ?>
