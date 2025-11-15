<?php
namespace App\Repositories;

use App\Interfaces\ProductRepositoryInterface;
use App\Models\Product;

class ProductRepository implements ProductRepositoryInterface{
    public function all(){
        $products = Product::all();
        return $products;
    }
    public function store(array $data){
        $product = Product::create($data);
        return $product;
    }

    public function find(int $id){
        return Product::find($id);
    }
    public function update(int $id, array $data){
        $product = Product::find($id);
        if($product){
            return $product->update($data);
        }
    }
    public function delete(int $id){
        $product = Product::find($id);
        if($product){
            return $product->delete();
        }
    }
}
