<?php

namespace App\Libraries;

use App\Models\ProductModel;

class StoreData
{
    public static function getCategories(): array
    {
        return [
            [
                'name'        => 'Elektronik',
                'slug'        => 'elektronik',
                'icon'        => 'bi-laptop',
                'description' => 'Gadget, audio, dan perangkat pintar pilihan.',
            ],
            [
                'name'        => 'Fashion',
                'slug'        => 'fashion',
                'icon'        => 'bi-bag-heart',
                'description' => 'Sepatu, pakaian kasual, dan gaya harian.',
            ],
            [
                'name'        => 'Aksesoris',
                'slug'        => 'aksesoris',
                'icon'        => 'bi-watch',
                'description' => 'Jam tangan, tas, dan pelengkap aktivitas.',
            ],
        ];
    }

    public static function getCategoryBySlug(string $slug): ?array
    {
        foreach (self::getCategories() as $category) {
            if ($category['slug'] === $slug) {
                return $category;
            }
        }

        return null;
    }

    public static function getProducts(): array
    {
        return (new ProductModel())->findAll();
    }

    public static function getFeaturedProducts(): array
    {
        return array_values(array_filter(
            self::getProducts(),
            static fn (array $product): bool => !empty($product['featured'])
        ));
    }

    public static function getProductById(int $id): ?array
    {
        return (new ProductModel())->find($id);
    }

    public static function filterProducts(?string $query = null, ?string $categorySlug = null, ?string $sort = null): array
    {
        return (new ProductModel())->filter($query, $categorySlug, $sort);
    }

    public static function getRelatedProducts(array $product, int $limit = 3): array
    {
        $sameCategory = [];
        $others = [];

        foreach (self::getProducts() as $item) {
            if ($item['id'] === $product['id']) {
                continue;
            }
            if ($item['category_slug'] === $product['category_slug']) {
                $sameCategory[] = $item;
            } else {
                $others[] = $item;
            }
        }

        return array_slice(array_merge($sameCategory, $others), 0, $limit);
    }

    public static function getDefaultUsers(): array
    {
        return AppStorage::getDemoAccountHints();
    }
}
