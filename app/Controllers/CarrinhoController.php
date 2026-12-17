<?php

namespace App\Controllers;

use App\Services\CarrinhoService;

class CarrinhoController extends BaseController
{
    protected CarrinhoService $carrinhoService;

    public function __construct()
    {
        $this->carrinhoService = new CarrinhoService();
    }

    public function index()
    {
        $totais = $this->carrinhoService->calcularTotais();

        return view('shop/carrinho', [
            'title'    => 'Meu Carrinho de Compras',
            'carrinho' => $this->carrinhoService->getCarrinho(),
            'totais'   => $totais,
        ]);
    }

    public function adicionar()
    {
        $produtoId  = (int) $this->request->getPost('produto_id');
        $quantidade = (int) $this->request->getPost('quantidade');
        $variacaoId = (int) $this->request->getPost('variacao_id');

        $resultado = $this->carrinhoService->adicionar($produtoId, $quantidade, $variacaoId);

        // Quick-add da vitrine (Editorial Street): resposta JSON pro drawer,
        // sem mudar o fluxo clássico com redirect.
        if ($this->request->isAJAX()) {
            if (!$resultado['ok']) {
                return $this->response->setStatusCode(422)->setJSON([
                    'ok'   => false,
                    'erro' => $resultado['erro'],
                ]);
            }

            return $this->respostaSacolaJson();
        }

        if (!$resultado['ok']) {
            return redirect()->back()->with('error', $resultado['erro']);
        }

        return redirect()->to(site_url('carrinho'))->with('success', 'Produto adicionado ao carrinho!');
    }

    /**
     * Estado da sacola em JSON pro drawer: itens, totais e contagem.
     */
    private function respostaSacolaJson()
    {
        $itens      = [];
        $totalItens = 0;

        foreach ($this->carrinhoService->getCarrinho() as $cartKey => $item) {
            $imagem    = $item['imagem'] ?? '';
            $imagemUrl = $imagem === ''
                ? base_url('uploads/produtos/sem_imagem.png')
                : (strpos($imagem, 'http') === 0 ? $imagem : base_url('uploads/produtos/' . $imagem));

            $quantidade  = (int) ($item['quantidade'] ?? 0);
            $totalItens += $quantidade;

            $itens[] = [
                'cart_key'      => $cartKey,
                'id'            => $item['id'] ?? null,
                'nome'          => $item['nome'] ?? '',
                'nome_variacao' => $item['nome_variacao'] ?? '',
                'preco'         => (float) ($item['preco'] ?? 0),
                'quantidade'    => $quantidade,
                'imagem_url'    => $imagemUrl,
                'subtotal_item' => (float) ($item['preco'] ?? 0) * $quantidade,
            ];
        }

        return $this->response->setJSON([
            'ok'          => true,
            'itens'       => $itens,
            'total_itens' => $totalItens,
            'totais'      => $this->carrinhoService->calcularTotais(),
        ]);
    }

    public function atualizar()
    {
        $cartKey    = $this->request->getPost('cart_key');
        $quantidade = (int) $this->request->getPost('quantidade');

        $resultado = $this->carrinhoService->atualizar($cartKey, $quantidade);

        if ($this->request->isAJAX()) {
            if (!$resultado['ok']) {
                return $this->response->setStatusCode(422)->setJSON([
                    'ok'   => false,
                    'erro' => $resultado['erro'],
                ]);
            }

            return $this->respostaSacolaJson();
        }

        if (!$resultado['ok']) {
            return redirect()->to(site_url('carrinho'))->with('error', $resultado['erro']);
        }

        return redirect()->to(site_url('carrinho'))->with('success', 'Quantidade atualizada!');
    }

    public function remover($cartKey = null)
    {
        $this->carrinhoService->remover($cartKey);

        if ($this->request->isAJAX()) {
            return $this->respostaSacolaJson();
        }

        return redirect()->to(site_url('carrinho'))->with('success', 'Produto removido do carrinho!');
    }

    public function aplicarCupom()
    {
        $codigo    = $this->request->getPost('codigo') ?? $this->request->getVar('codigo') ?? '';
        $resultado = $this->carrinhoService->aplicarCupom($codigo);

        if ($this->request->isAJAX()) {
            $totais = $this->carrinhoService->calcularTotais();
            return $this->response->setJSON(array_merge($resultado, ['totais' => $totais]));
        }

        if (!$resultado['ok']) {
            return redirect()->to(site_url('carrinho'))->with('error', $resultado['erro']);
        }

        return redirect()->to(site_url('carrinho'))->with('success', $resultado['mensagem']);
    }

    public function removerCupom()
    {
        $this->carrinhoService->removerCupom();

        if ($this->request->isAJAX()) {
            $totais = $this->carrinhoService->calcularTotais();
            return $this->response->setJSON(['ok' => true, 'totais' => $totais]);
        }

        return redirect()->to(site_url('carrinho'))->with('success', 'Cupom removido!');
    }

    public function selecionarFrete()
    {
        $json = $this->request->getJSON(true) ?? [];
        $modalidade = $json['modalidade'] ?? $this->request->getPost('modalidade') ?? $this->request->getVar('modalidade') ?? 'Padrão';
        $valor      = (float) ($json['valor'] ?? $this->request->getPost('valor') ?? $this->request->getVar('valor') ?? 0);
        $prazo      = $json['prazo'] ?? $this->request->getPost('prazo') ?? $this->request->getVar('prazo') ?? '';
        $cep        = $json['cep'] ?? $this->request->getPost('cep') ?? $this->request->getVar('cep') ?? '';

        $this->carrinhoService->selecionarFrete($modalidade, $valor, $prazo, $cep);

        if ($this->request->isAJAX()) {
            $totais = $this->carrinhoService->calcularTotais();
            return $this->response->setJSON(['ok' => true, 'success' => true, 'totais' => $totais]);
        }

        return redirect()->to(site_url('carrinho'))->with('success', 'Frete selecionado com sucesso!');
    }

    public function removerFrete()
    {
        $this->carrinhoService->removerFrete();

        if ($this->request->isAJAX()) {
            $totais = $this->carrinhoService->calcularTotais();
            return $this->response->setJSON(['ok' => true, 'success' => true, 'totais' => $totais]);
        }

        return redirect()->to(site_url('carrinho'))->with('success', 'Frete removido!');
    }
}
