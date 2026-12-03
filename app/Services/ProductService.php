<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class ProductService
{
    protected string $apiUrl = 'https://api.escuelajs.co/api/v1/products';

    /**
     * Importa productos desde una API externa y los guarda en la base de datos.
     *
     * @return bool
     */
    public function importProducts()
    {
        try {
            $response = Http::connectTimeout(2)->timeout(4)->get($this->apiUrl);
        } catch (ConnectionException $e) {
            report($e);

            return false;
        }

        if (! $response->successful()) {
            return false;
        }

        $products = $response->json();

        foreach ($products as $p) {

            $categoryName = $p['category']['name'] ?? 'Sin Categoria';

            //Crear o bucar categoria
            $category = Category::firstOrCreate([
                'name' => $categoryName,
            ]);

            //Crear o actualizar producto
            Product::updateOrCreate(
                ['external_id' => $p['id']],
                [
                    'name' => $p['title'],
                    'description' => $p['description'],
                    'price' => $p['price'],
                    'category_id' => $category->id,
                    'is_active' => 1,
                ]
            );
        }

        return true;
    }
}
