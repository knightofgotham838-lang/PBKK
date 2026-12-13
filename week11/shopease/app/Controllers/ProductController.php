<?php

namespace App\Controllers;

use App\Libraries\StoreData;

class ProductController extends BaseController
{
    public function catalog()
    {
        $query        = trim((string) ($this->request->getGet('q') ?? ''));
        $categorySlug = trim((string) ($this->request->getGet('category') ?? ''));
        $sort         = trim((string) ($this->request->getGet('sort') ?? ''));

        $activeCategory = $categorySlug !== '' ? StoreData::getCategoryBySlug($categorySlug) : null;
        $products       = StoreData::filterProducts($query, $categorySlug, $sort);

        $title = 'Katalog Produk - ShopEase';
        if ($query !== '') {
            $title = 'Hasil Pencarian "' . $query . '" - ShopEase';
        } elseif ($activeCategory !== null) {
            $title = 'Kategori ' . $activeCategory['name'] . ' - ShopEase';
        }

        $data = [
            'title'          => $title,
            'active_menu'    => 'catalog',
            'categories'     => StoreData::getCategories(),
            'products'       => $products,
            'search_query'   => $query,
            'active_category'=> $activeCategory,
            'category_slug'  => $categorySlug,
            'sort'           => $sort,
        ];

        return view('frontend/catalog', $data);
    }

    public function detail($id = null)
    {
        $product = StoreData::getProductById((int) $id);

        if ($product === null) {
            return $this->response->setStatusCode(404)->setBody(view('frontend/product_not_found', [
                'title'       => 'Produk Tidak Ditemukan - ShopEase',
                'active_menu' => 'catalog',
            ]));
        }

        $data = [
            'title'           => $product['name'] . ' - ShopEase',
            'active_menu'     => 'catalog',
            'product'         => $product,
            'relatedProducts' => StoreData::getRelatedProducts($product, 3),
        ];

        return view('frontend/product_detail', $data);
    }
}
