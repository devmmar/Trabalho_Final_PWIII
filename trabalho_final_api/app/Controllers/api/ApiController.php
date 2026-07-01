<?php

namespace App\Controllers\api;

use App\Controllers\BaseController;
use App\Models\ProdutoModel;
use App\Models\PedidoModel;
use App\Models\PedidoProdutoModel;
use App\Models\UsuarioModel;
use CodeIgniter\API\ResponseTrait;

class ApiController extends BaseController
{
    use ResponseTrait;

    public function api_status()
    {
        return $this->respond([], 200);
    }

    public function get_produtos()
    {
        $apiKey = $this->request->getHeaderLine('apiKey');

        if ($apiKey !== env('API_KEY')) {
            return $this->respond([], 401);
        }

        $produtoModel = new ProdutoModel();
        $produtos = $produtoModel
            ->orderBy('tipo', 'ASC')
            ->orderBy('nome', 'ASC')
            ->findAll();

        return $this->respond($produtos, 200);
    }

    public function login()
    {
        $apiKey = $this->request->getHeaderLine('apiKey');

        if ($apiKey !== env('API_KEY')) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $dados = $this->request->getJSON(true);

        if (!$dados || empty($dados['email']) || empty($dados['senha'])) {
            return $this->failValidationErrors('Email e senha sao obrigatorios.');
        }

        $usuarioModel = new UsuarioModel();
        $usuario = $usuarioModel->where('email', $dados['email'])->first();

        if (!$usuario || !password_verify($dados['senha'], $usuario['senha_hash'])) {
            return $this->failUnauthorized('Credenciais invalidas.');
        }

        if (!empty($usuario['bloqueado'])) {
            return $this->failForbidden('Usuario bloqueado.');
        }

        unset($usuario['senha_hash']);

        return $this->respond([
            'status' => true,
            'usuario' => $usuario,
        ], 200);
    }

    public function checkout()
    {
        $apiKey = $this->request->getHeaderLine('apiKey');

        if (!$apiKey) {
            return $this->failUnauthorized('API Key nao informada.');
        }

        if ($apiKey != env('API_KEY')) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $dados = $this->request->getJSON(true);

        if (!$dados) {
            return $this->failValidationErrors('JSON invalido.');
        }

        if (!isset($dados['produtos']) || !is_array($dados['produtos']) || empty($dados['produtos'])) {
            return $this->failValidationErrors('O pedido precisa ter pelo menos um produto.');
        }

        foreach ($dados['produtos'] as $indice => $produto) {
            if (
                !isset($produto['id_produto']) ||
                !isset($produto['quantidade']) ||
                !isset($produto['preco_unitario'])
            ) {
                return $this->failValidationErrors(
                    'Produto na posicao ' . $indice . ' precisa informar id_produto, quantidade e preco_unitario.'
                );
            }

            if (
                !is_numeric($produto['id_produto']) ||
                !is_numeric($produto['quantidade']) ||
                !is_numeric($produto['preco_unitario']) ||
                $produto['quantidade'] <= 0 ||
                $produto['preco_unitario'] < 0
            ) {
                return $this->failValidationErrors(
                    'Produto na posicao ' . $indice . ' possui valores invalidos.'
                );
            }
        }

        $pedidoModel = new PedidoModel();
        $pedidoProdutoModel = new PedidoProdutoModel();
        $db = \Config\Database::connect();
        $total = 0;
        $quantidadesPorProduto = [];

        foreach ($dados['produtos'] as $produto) {
            $total += $produto['quantidade'] * $produto['preco_unitario'];
            $idProduto = (int) $produto['id_produto'];
            $quantidadesPorProduto[$idProduto] = ($quantidadesPorProduto[$idProduto] ?? 0) + (int) $produto['quantidade'];
        }

        foreach ($quantidadesPorProduto as $idProduto => $quantidadeSolicitada) {
            $produtoBanco = $db->table('produtos')
                ->where('id', $idProduto)
                ->get()
                ->getRowArray();

            if (!$produtoBanco) {
                return $this->failValidationErrors('Produto nao encontrado.');
            }

            if ((int) ($produtoBanco['disponivel'] ?? 0) !== 1) {
                return $this->failValidationErrors('Produto indisponivel: ' . $produtoBanco['nome']);
            }

            if ((int) ($produtoBanco['estoque'] ?? 0) < $quantidadeSolicitada) {
                return $this->failValidationErrors(
                    'Quantidade solicitada para ' . $produtoBanco['nome'] . ' excede o estoque disponivel. Estoque atual: ' . (int) $produtoBanco['estoque']
                );
            }
        }

        $db->transStart();

        $idPedido = $pedidoModel->insert([
            'status' => $dados['status'] ?? 'novo',
            'total' => $total,
            'identificador_totem' => $dados['identificador_totem'] ?? 'TOTEM-01',
        ]);

        foreach ($dados['produtos'] as $produto) {
            $pedidoProdutoModel->insert([
                'id_pedido' => $idPedido,
                'id_produto' => $produto['id_produto'],
                'quantidade' => $produto['quantidade'],
                'preco_unitario' => $produto['preco_unitario'],
            ]);

            $produtoAtual = $db->table('produtos')
                ->select('estoque')
                ->where('id', $produto['id_produto'])
                ->get()
                ->getRowArray();

            if ($produtoAtual && array_key_exists('estoque', $produtoAtual)) {
                $db->table('produtos')
                    ->where('id', $produto['id_produto'])
                    ->update([
                        'estoque' => max(0, (int) $produtoAtual['estoque'] - (int) $produto['quantidade']),
                        'disponivel' => ((int) $produtoAtual['estoque'] - (int) $produto['quantidade']) > 0 ? 1 : 0,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);

                $db->table('estoques')->insert([
                    'id_produto' => $produto['id_produto'],
                    'quantidade' => $produto['quantidade'],
                    'fornecedor' => null,
                    'observacao' => 'Saida automatica do pedido #' . $idPedido,
                    'tipo' => 'saida',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }

        $db->transComplete();

        if ($db->transStatus() == false) {
            return $this->failServerError('Erro ao cadastrar pedido.');
        }

        return $this->respondCreated([
            'status' => true,
            'message' => 'Pedido cadastrado com sucesso.',
            'id_pedido' => $idPedido,
            'identificador_totem' => $dados['identificador_totem'] ?? 'TOTEM-01',
            'total' => $total,
        ]);
    }

    public function get_pedidos()
    {
        $apiKey = $this->request->getHeaderLine('apiKey');

        if ($apiKey !== env('API_KEY')) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $pedidoModel = new PedidoModel();
        $pedidos = $pedidoModel->orderBy('id', 'DESC')->findAll();

        return $this->respond($pedidos, 200);
    }

    public function get_pedido($id)
    {
        $apiKey = $this->request->getHeaderLine('apiKey');

        if ($apiKey !== env('API_KEY')) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $pedidoModel = new PedidoModel();
        $pedido = $pedidoModel->find($id);

        if (!$pedido) {
            return $this->failNotFound('Pedido nao encontrado.');
        }

        $db = \Config\Database::connect();
        $produtos = $db->table('pedidos_produtos')
            ->select('produtos.nome, pedidos_produtos.quantidade, pedidos_produtos.preco_unitario')
            ->join('produtos', 'produtos.id = pedidos_produtos.id_produto')
            ->where('pedidos_produtos.id_pedido', $id)
            ->where('pedidos_produtos.deleted_at', null)
            ->get()
            ->getResultArray();

        return $this->respond([
            'pedido' => $pedido,
            'produtos' => $produtos,
        ], 200);
    }

    public function cancelar_pedido($id)
    {
        return $this->atualizar_status_pedido($id, 'cancelado');
    }

    public function preparar_pedido($id)
    {
        return $this->atualizar_status_pedido($id, 'em_preparo');
    }

    public function finalizar_pedido($id)
    {
        return $this->atualizar_status_pedido($id, 'finalizado');
    }

    private function atualizar_status_pedido($id, $status)
    {
        $apiKey = $this->request->getHeaderLine('apiKey');

        if ($apiKey !== env('API_KEY')) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $pedidoModel = new PedidoModel();
        $pedido = $pedidoModel->find($id);

        if (!$pedido) {
            return $this->failNotFound('Pedido nao encontrado.');
        }

        if (in_array($pedido['status'], ['finalizado', 'cancelado'], true)) {
            return $this->failValidationErrors('Pedido ja foi encerrado.');
        }

        if ($status === 'em_preparo' && $pedido['status'] !== 'novo') {
            return $this->failValidationErrors('Somente pedidos novos podem iniciar preparo.');
        }

        if ($status === 'finalizado' && !in_array($pedido['status'], ['novo', 'em_preparo'], true)) {
            return $this->failValidationErrors('Pedido nao pode ser finalizado.');
        }

        if ($status === 'cancelado') {
            $this->devolverEstoquePedido((int) $id);
        }

        $pedidoModel->update($id, ['status' => $status]);

        return $this->respond([
            'status' => true,
            'message' => 'Status do pedido atualizado com sucesso.',
        ], 200);
    }

    public function admin_produtos()
    {
        if (!$this->apiKeyValida()) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $produtoModel = new ProdutoModel();

        return $this->respond($produtoModel->orderBy('nome', 'ASC')->findAll(), 200);
    }

    public function admin_produto($id)
    {
        if (!$this->apiKeyValida()) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $produtoModel = new ProdutoModel();
        $produto = $produtoModel->find($id);

        if (!$produto) {
            return $this->failNotFound('Produto nao encontrado.');
        }

        return $this->respond($produto, 200);
    }

    public function admin_criar_produto()
    {
        if (!$this->apiKeyValida()) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $dados = $this->request->getJSON(true) ?? [];
        $produtoModel = new ProdutoModel();
        $id = $produtoModel->insert($this->dadosProduto($dados));

        return $this->respondCreated($produtoModel->find($id));
    }

    public function admin_atualizar_produto($id)
    {
        if (!$this->apiKeyValida()) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $produtoModel = new ProdutoModel();

        if (!$produtoModel->find($id)) {
            return $this->failNotFound('Produto nao encontrado.');
        }

        $dados = $this->request->getJSON(true) ?? [];
        $produtoModel->update($id, $this->dadosProduto($dados));

        return $this->respond($produtoModel->find($id), 200);
    }

    public function admin_excluir_produto($id)
    {
        if (!$this->apiKeyValida()) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $produtoModel = new ProdutoModel();

        if (!$produtoModel->find($id)) {
            return $this->failNotFound('Produto nao encontrado.');
        }

        $produtoModel->delete($id);

        return $this->respondDeleted(['status' => true]);
    }

    public function admin_estoques()
    {
        if (!$this->apiKeyValida()) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $produtoModel = new ProdutoModel();

        return $this->respond($produtoModel->orderBy('nome', 'ASC')->findAll(), 200);
    }

    public function admin_historico_estoque($id)
    {
        if (!$this->apiKeyValida()) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $produtoModel = new ProdutoModel();
        $produto = $produtoModel->find($id);

        if (!$produto) {
            return $this->failNotFound('Produto nao encontrado.');
        }

        $db = \Config\Database::connect();
        $estoques = $db->table('estoques')
            ->where('id_produto', $id)
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        return $this->respond([
            'produto' => $produto,
            'estoques' => $estoques,
        ], 200);
    }

    public function admin_movimentar_estoque()
    {
        if (!$this->apiKeyValida()) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $dados = $this->request->getJSON(true) ?? [];

        if (empty($dados['id_produto']) || empty($dados['quantidade']) || empty($dados['tipo'])) {
            return $this->failValidationErrors('Produto, quantidade e tipo sao obrigatorios.');
        }

        $quantidade = (int) $dados['quantidade'];

        if ($quantidade <= 0 || !in_array($dados['tipo'], ['entrada', 'saida'], true)) {
            return $this->failValidationErrors('Movimentacao invalida.');
        }

        $produtoModel = new ProdutoModel();
        $produto = $produtoModel->find($dados['id_produto']);

        if (!$produto) {
            return $this->failNotFound('Produto nao encontrado.');
        }

        $novoEstoque = (int) ($produto['estoque'] ?? 0);
        $novoEstoque += $dados['tipo'] === 'entrada' ? $quantidade : -$quantidade;
        $novoEstoque = max(0, $novoEstoque);

        $db = \Config\Database::connect();
        $db->transStart();

        $produtoModel->update($dados['id_produto'], [
            'estoque' => $novoEstoque,
            'disponivel' => $novoEstoque > 0 ? 1 : 0,
        ]);

        $db->table('estoques')->insert([
            'id_produto' => $dados['id_produto'],
            'quantidade' => $quantidade,
            'fornecedor' => $dados['fornecedor'] ?? null,
            'observacao' => $dados['observacao'] ?? null,
            'tipo' => $dados['tipo'],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->failServerError('Erro ao movimentar estoque.');
        }

        return $this->respond(['status' => true], 200);
    }

    public function admin_usuarios()
    {
        if (!$this->apiKeyValida()) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $usuarioModel = new UsuarioModel();
        $usuarios = $usuarioModel->select('id, email, tipo, bloqueado, reset_token, reset_token_date, created_at, updated_at')
            ->orderBy('email', 'ASC')
            ->findAll();

        return $this->respond($usuarios, 200);
    }

    public function admin_usuario($id)
    {
        if (!$this->apiKeyValida()) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $usuarioModel = new UsuarioModel();
        $usuario = $usuarioModel->select('id, email, tipo, bloqueado, reset_token, reset_token_date, created_at, updated_at')->find($id);

        if (!$usuario) {
            return $this->failNotFound('Usuario nao encontrado.');
        }

        return $this->respond($usuario, 200);
    }

    public function admin_criar_usuario()
    {
        if (!$this->apiKeyValida()) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $dados = $this->request->getJSON(true) ?? [];

        if (empty($dados['email']) || empty($dados['senha'])) {
            return $this->failValidationErrors('Email e senha sao obrigatorios.');
        }

        $usuarioModel = new UsuarioModel();
        $id = $usuarioModel->insert([
            'email' => $dados['email'],
            'senha_hash' => password_hash($dados['senha'], PASSWORD_DEFAULT),
            'tipo' => $dados['tipo'] ?? 'usuario',
            'bloqueado' => (int) ($dados['bloqueado'] ?? 0),
        ]);

        return $this->admin_usuario($id);
    }

    public function admin_atualizar_usuario($id)
    {
        if (!$this->apiKeyValida()) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $usuarioModel = new UsuarioModel();

        if (!$usuarioModel->find($id)) {
            return $this->failNotFound('Usuario nao encontrado.');
        }

        $dados = $this->request->getJSON(true) ?? [];
        $atualizacao = [
            'email' => $dados['email'] ?? null,
            'tipo' => $dados['tipo'] ?? 'usuario',
            'bloqueado' => (int) ($dados['bloqueado'] ?? 0),
        ];

        if (!empty($dados['senha'])) {
            $atualizacao['senha_hash'] = password_hash($dados['senha'], PASSWORD_DEFAULT);
        }

        $usuarioModel->update($id, array_filter($atualizacao, static fn ($valor) => $valor !== null));

        return $this->admin_usuario($id);
    }

    public function admin_bloquear_usuario($id)
    {
        return $this->alterarBloqueioUsuario($id, 1);
    }

    public function admin_desbloquear_usuario($id)
    {
        return $this->alterarBloqueioUsuario($id, 0);
    }

    public function admin_relatorio_consumo()
    {
        if (!$this->apiKeyValida()) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $db = \Config\Database::connect();
        $categoria = $this->request->getGet('categoria') ?: 'Todos';
        $inicio = $this->request->getGet('inicio');
        $fim = $this->request->getGet('fim');

        $builder = $db->table('produtos')
            ->select('produtos.id, produtos.nome, produtos.tipo, produtos.disponivel, produtos.estoque, COALESCE(SUM(CASE WHEN pedidos.id IS NOT NULL THEN pedidos_produtos.quantidade ELSE 0 END), 0) AS quantidade', false)
            ->join('pedidos_produtos', 'pedidos_produtos.id_produto = produtos.id', 'left')
            ->join('pedidos', 'pedidos.id = pedidos_produtos.id_pedido AND pedidos.status != "cancelado"', 'left')
            ->groupBy('produtos.id, produtos.nome, produtos.tipo, produtos.disponivel, produtos.estoque')
            ->orderBy('quantidade', 'DESC');

        if ($categoria !== 'Todos') {
            $builder->where('produtos.tipo', $categoria);
        }

        if ($inicio) {
            $builder->where('pedidos.created_at >=', $inicio . ' 00:00:00');
        }

        if ($fim) {
            $builder->where('pedidos.created_at <=', $fim . ' 23:59:59');
        }

        $categorias = $db->table('produtos')
            ->select('tipo')
            ->distinct()
            ->orderBy('tipo', 'ASC')
            ->get()
            ->getResultArray();

        return $this->respond([
            'produtos' => $builder->get()->getResultArray(),
            'categorias' => array_column($categorias, 'tipo'),
            'filtros' => [
                'categoria' => $categoria,
                'inicio' => $inicio,
                'fim' => $fim,
            ],
        ], 200);
    }

    public function admin_relatorio_vendas()
    {
        if (!$this->apiKeyValida()) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $db = \Config\Database::connect();
        $inicio = $this->request->getGet('inicio');
        $fim = $this->request->getGet('fim');

        $builder = $db->table('pedidos')
            ->select('DATE(created_at) AS data, SUM(total) AS valor_total', false)
            ->where('deleted_at', null)
            ->where('status !=', 'cancelado')
            ->groupBy('DATE(created_at)')
            ->orderBy('data', 'DESC');

        if ($inicio) {
            $builder->where('created_at >=', $inicio . ' 00:00:00');
        }

        if ($fim) {
            $builder->where('created_at <=', $fim . ' 23:59:59');
        }

        $grafico = $db->table('pedidos')
            ->select('DATE(created_at) AS data, SUM(total) AS valor_total', false)
            ->where('deleted_at', null)
            ->where('status !=', 'cancelado')
            ->where('created_at >=', date('Y-m-d 00:00:00', strtotime('-9 days')))
            ->groupBy('DATE(created_at)')
            ->orderBy('data', 'ASC')
            ->get()
            ->getResultArray();

        return $this->respond([
            'vendas' => $builder->get()->getResultArray(),
            'grafico' => $grafico,
            'filtros' => [
                'inicio' => $inicio,
                'fim' => $fim,
            ],
        ], 200);
    }

    private function alterarBloqueioUsuario($id, int $bloqueado)
    {
        if (!$this->apiKeyValida()) {
            return $this->failUnauthorized('API Key invalida.');
        }

        $usuarioModel = new UsuarioModel();

        if (!$usuarioModel->find($id)) {
            return $this->failNotFound('Usuario nao encontrado.');
        }

        $usuarioModel->update($id, ['bloqueado' => $bloqueado]);

        return $this->respond(['status' => true], 200);
    }

    private function devolverEstoquePedido(int $idPedido): void
    {
        $db = \Config\Database::connect();
        $itens = $db->table('pedidos_produtos')
            ->select('id_produto, quantidade')
            ->where('id_pedido', $idPedido)
            ->where('deleted_at', null)
            ->get()
            ->getResultArray();

        foreach ($itens as $item) {
            $produto = $db->table('produtos')
                ->select('estoque')
                ->where('id', $item['id_produto'])
                ->get()
                ->getRowArray();

            if (!$produto || !array_key_exists('estoque', $produto)) {
                continue;
            }

            $novoEstoque = (int) $produto['estoque'] + (int) $item['quantidade'];

            $db->table('produtos')
                ->where('id', $item['id_produto'])
                ->update([
                    'estoque' => $novoEstoque,
                    'disponivel' => $novoEstoque > 0 ? 1 : 0,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);

            $db->table('estoques')->insert([
                'id_produto' => $item['id_produto'],
                'quantidade' => $item['quantidade'],
                'fornecedor' => null,
                'observacao' => 'Entrada automatica por cancelamento do pedido #' . $idPedido,
                'tipo' => 'entrada',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    private function dadosProduto(array $dados): array
    {
        return [
            'nome' => $dados['nome'] ?? '',
            'preco' => $dados['preco'] ?? 0,
            'foto' => $dados['foto'] ?? null,
            'tipo' => $dados['tipo'] ?? 'Lanches',
            'disponivel' => (int) ($dados['disponivel'] ?? 1),
            'promocao' => (int) ($dados['promocao'] ?? 0),
            'estoque' => (int) ($dados['estoque'] ?? 0),
            'estoque_limite' => (int) ($dados['estoque_limite'] ?? 0),
        ];
    }

    private function apiKeyValida(): bool
    {
        return $this->request->getHeaderLine('apiKey') === env('API_KEY');
    }
}
