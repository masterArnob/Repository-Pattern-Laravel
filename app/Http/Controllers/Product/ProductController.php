<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Services\ProductService;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    protected $productService;

    public function __construct(ProductService $productService){
        $this->productService = $productService;
    }
    public function index(): mixed{
        $products = $this->productService->getAllProducts();
        return view('products.index', compact('products'));
    }

    public function store(ProductRequest $request){
        // dd($request->all());
        $this->productService->storeProduct($request->all());
        return redirect()->back();
    }

    public function edit(int $id){
        $product = $this->productService->getProductById($id);
        return view("products.edit", compact('product'));
    }

    public function update(ProductRequest $request, int $id){
       // dd($request->all());
       $this->productService->updateProduct($id, $request->all());
       return to_route('product.index');
    }


    public function destroy(int $id){
        $this->productService->deleteProduct($id);
        return redirect()->back();
    }
}
