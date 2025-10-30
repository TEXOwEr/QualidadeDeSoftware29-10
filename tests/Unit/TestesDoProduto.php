<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Services\Servicosdoproduto;
use App\Models\Produto;

class TestesDeServico extends TestCase
{
    public function test_calcula_total_de_produtos()
    {
        $service = new Servicosdoproduto();

        $products = [
            new Produto(['name' => 'Mouse', 'price' => 100.50]),
            new Produto(['name' => 'Teclado', 'price' => 200.25]),
            new Produto(['name' => 'Monitor', 'price' => 799.99]),
        ];

        $total = $service->calculateTotal($products);

        $this->assertEquals(1100.74, $total);
    }

    public function test_retorna_zero_para_lista_vazia()
    {
        $service = new Servicosdoproduto();

        $products = [];

        $total = $service->calculateTotal($products);

        $this->assertEquals(0, $total);
    }

    public function test_calcula_total_com_precos_decimais()
    {
        $service = new Servicosdoproduto();

        $products = [
            new Produto(['name' => 'Caneta', 'price' => 1.99]),
            new Produto(['name' => 'Caderno', 'price' => 5.50]),
        ];

        $total = $service->calculateTotal($products);

        $this->assertEquals(7.49, $total);
    }
}
