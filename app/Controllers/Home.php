<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;

class Home extends BaseController
{
    protected ProductModel  $productModel;
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $data = [
            'title'      => 'FoodCatalog - Premium Food Online',
            'featured'   => $this->productModel->getFeatured(6),
            'categories' => $this->categoryModel->getWithProductCount(),
            'recent'     => $this->productModel->getActiveProducts(null, 8),
        ];
        return view('home/index', $data);
    }

    public function catalog()
    {
        $categoryId = $this->request->getGet('category');
        $keyword    = $this->request->getGet('q');

        if ($keyword) {
            $products = $this->productModel->searchProducts($keyword);
        } else {
            $products = $this->productModel->getActiveProducts($categoryId);
        }

        $data = [
            'title'       => 'Katalog Produk - FoodCatalog',
            'products'    => $products,
            'categories'  => $this->categoryModel->getWithProductCount(),
            'categoryId'  => $categoryId,
            'keyword'     => $keyword,
        ];
        return view('home/catalog', $data);
    }

    public function productDetail(string $slug)
    {
        $product = $this->productModel->getBySlug($slug);
        if (!$product) return redirect()->to('/catalog')->with('error', 'Produk tidak ditemukan.');

        $related = $this->productModel->getActiveProducts($product['category_id'], 4);
        $data = [
            'title'   => $product['name'] . ' - FoodCatalog',
            'product' => $product,
            'related' => $related,
        ];
        return view('home/product_detail', $data);
    }
}