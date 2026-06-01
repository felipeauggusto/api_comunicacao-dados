<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use Illuminate\Http\Request;

class ProdutoController extends Controller
{
    private array $regras = [
        'nome'      => 'required|string|min:2|max:150',
        'descricao' => 'nullable|string|max:1000',
        'preco'     => 'required|numeric|min:0|max:999999.99',
        'estoque'   => 'required|integer|min:0',
        'categoria' => 'nullable|string|max:100',
        'ativo'     => 'boolean',
    ];

    private array $mensagens = [
        'nome.required'  => 'O nome do produto é obrigatório.',
        'nome.min'       => 'O nome deve ter ao menos 2 caracteres.',
        'preco.required' => 'O preço é obrigatório.',
        'preco.numeric'  => 'O preço deve ser um valor numérico.',
        'preco.min'      => 'O preço não pode ser negativo.',
        'estoque.integer' => 'O estoque deve ser um número inteiro.',
        'estoque.min'    => 'O estoque não pode ser negativo.',
    ];

    public function index(Request $request)
    {
        $busca = $request->query('busca');

        $produtos = Produto::query()
            ->when($busca, fn($q) => $q->where('nome', 'like', "%{$busca}%")
                                       ->orWhere('categoria', 'like', "%{$busca}%"))
            ->orderBy('nome')
            ->paginate(10)
            ->withQueryString();

        return view('produtos.index', compact('produtos', 'busca'));
    }

    public function create()
    {
        return view('produtos.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate($this->regras, $this->mensagens);
        $dados['ativo'] = $request->has('ativo');

        Produto::create($dados);

        return redirect()->route('produtos.index')->with('sucesso', 'Produto cadastrado com sucesso!');
    }

    public function show(Produto $produto)
    {
        return view('produtos.show', compact('produto'));
    }

    public function edit(Produto $produto)
    {
        return view('produtos.edit', compact('produto'));
    }

    public function update(Request $request, Produto $produto)
    {
        $dados = $request->validate($this->regras, $this->mensagens);
        $dados['ativo'] = $request->has('ativo');

        $produto->update($dados);

        return redirect()->route('produtos.index')->with('sucesso', 'Produto atualizado com sucesso!');
    }

    public function destroy(Produto $produto)
    {
        $produto->delete();
        return redirect()->route('produtos.index')->with('sucesso', 'Produto removido com sucesso!');
    }
}
