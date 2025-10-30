<?php

namespace App\Services;

use App\Models\Product;

class Servicosdoproduto
{
    /**
     *
     *
     * @param  array<Product>  $products
     * @return float
     */
    public function calculateTotal(array $products): float
    {
        return collect($products)->sum(fn ($p) => $p->price);
    }
}
