<?php

namespace App\Services;

use App\Interfaces\ProductRepositoryInterface;

class ProductService
{
    protected $productRepository;
    public function __construct(ProductRepositoryInterface $productRepository){
        $this->productRepository = $productRepository;
    }

    public function getAllProducts(){
        return $this->productRepository->all();
    }

    public function getProductById(int $id){
        return $this->productRepository->find($id);
    }

    public function storeProduct(array $data){
        return $this->productRepository->store($data);
    }

    public function updateProduct(int $id, array $data){
        return $this->productRepository->update($id, $data);
    }

    public function deleteProduct(int $id){
        return $this->productRepository->delete($id);
    }
}
