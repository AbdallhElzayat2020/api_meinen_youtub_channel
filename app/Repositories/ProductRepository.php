<?php

namespace App\Repositories;

use App\Interfaces\ProductInterface;
use App\Models\Brand;
use App\Models\Product;

class ProductRepository implements ProductInterface
{
    public function getProducts()
    {
        return Product::with(['brand' => function ($query) {
            $query->select('id', 'name');
        }])->active()->paginate(10);


    }

    public function create()
    {
        return Brand::active()->get();
    }

    public function store($data)
    {
        return Product::create($data);
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        $brand = $product->where('id', $product->brand_id)->first();
        return [
            'product' => $product,
            'brand' => $brand,
        ];
    }

    public function edit($id)
    {
        // TODO: Implement edit() method.
    }

    public function update($id, $data)
    {
        // TODO: Implement update() method.
    }

    public function destroy($id)
    {
        // TODO: Implement destroy() method.
    }

}
