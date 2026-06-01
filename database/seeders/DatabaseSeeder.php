<?php

namespace Database\Seeders;

use App\Models\Produto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Administrador',
            'email'    => 'admin@vendas.com',
            'password' => Hash::make('123456'),
        ]);

        $produtos = [
            ['nome' => 'X-Burguer',       'descricao' => 'Pão, hamburguer 150g, queijo, alface e tomate', 'preco' => 18.90, 'estoque' => 50, 'categoria' => 'Lanche',        'ativo' => true],
            ['nome' => 'X-Bacon',         'descricao' => 'Pão, hamburguer 150g, bacon crocante e queijo', 'preco' => 22.90, 'estoque' => 40, 'categoria' => 'Lanche',        'ativo' => true],
            ['nome' => 'Batata Frita P',  'descricao' => 'Porção pequena de batata frita crocante',       'preco' =>  9.90, 'estoque' => 80, 'categoria' => 'Acompanhamento', 'ativo' => true],
            ['nome' => 'Batata Frita G',  'descricao' => 'Porção grande de batata frita crocante',        'preco' => 14.90, 'estoque' => 60, 'categoria' => 'Acompanhamento', 'ativo' => true],
            ['nome' => 'Coca-Cola 350ml', 'descricao' => 'Lata gelada',                                   'preco' =>  6.00, 'estoque' => 100,'categoria' => 'Bebida',         'ativo' => true],
            ['nome' => 'Suco de Laranja', 'descricao' => 'Suco natural 300ml',                            'preco' =>  8.50, 'estoque' => 30, 'categoria' => 'Bebida',         'ativo' => true],
            ['nome' => 'Combo Família',   'descricao' => '2 X-Burguer + 2 batatas G + 2 refrigerantes',   'preco' => 65.00, 'estoque' => 20, 'categoria' => 'Combo',          'ativo' => true],
            ['nome' => 'Sorvete',         'descricao' => 'Casquinha de baunilha ou chocolate',             'preco' =>  5.00, 'estoque' =>  0, 'categoria' => 'Sobremesa',      'ativo' => false],
        ];

        foreach ($produtos as $dados) {
            Produto::create($dados);
        }
    }
}
