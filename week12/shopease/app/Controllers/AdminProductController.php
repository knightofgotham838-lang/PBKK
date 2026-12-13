<?php

namespace App\Controllers;

use App\Libraries\StoreData;
use App\Models\ProductModel;

class AdminProductController extends BaseController
{
    private ProductModel $productModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
    }

    /**
     * READ (List): Tampilkan semua produk dengan pencarian, filter kategori, dan pengurutan.
     */
    public function index()
    {
        $query        = trim((string) ($this->request->getGet('q') ?? ''));
        $categorySlug = trim((string) ($this->request->getGet('category') ?? ''));
        $sort         = trim((string) ($this->request->getGet('sort') ?? 'newest'));

        $allProducts      = $this->productModel->findAll();
        $filteredProducts = $this->productModel->filter($query, $categorySlug, $sort);

        $featuredCount = 0;
        $lowStockCount = 0;
        $totalStock    = 0;
        foreach ($allProducts as $p) {
            if (! empty($p['featured'])) {
                $featuredCount++;
            }
            if ((int) ($p['stock'] ?? 0) <= 10) {
                $lowStockCount++;
            }
            $totalStock += (int) ($p['stock'] ?? 0);
        }

        return view('admin/products/index', [
            'title'         => 'CRUD Produk - Panel Admin ShopEase',
            'active_admin'  => 'products',
            'user'          => session()->get('user'),
            'products'      => $filteredProducts,
            'categories'    => StoreData::getCategories(),
            'search_query'  => $query,
            'category_slug' => $categorySlug,
            'sort'          => $sort,
            'stats'         => [
                'total_products' => count($allProducts),
                'featured_count' => $featuredCount,
                'low_stock'      => $lowStockCount,
                'total_stock'    => $totalStock,
            ],
        ]);
    }

    /**
     * READ (Detail): Tampilkan detail lengkap satu produk beserta spesifikasinya.
     */
    public function show($id = null)
    {
        $product = $this->productModel->find((int) $id);
        if ($product === null) {
            return redirect()->to(base_url('admin/products'))
                ->with('error', 'Produk dengan ID #' . (int) $id . ' tidak ditemukan.');
        }

        return view('admin/products/show', [
            'title'        => 'Detail Produk: ' . $product['name'] . ' - Panel Admin ShopEase',
            'active_admin' => 'products',
            'user'         => session()->get('user'),
            'product'      => $product,
        ]);
    }

    /**
     * CREATE (Form): Tampilkan form tambah produk baru.
     */
    public function create()
    {
        return view('admin/products/create', [
            'title'             => 'Tambah Produk Baru - Panel Admin ShopEase',
            'active_admin'      => 'products',
            'user'              => session()->get('user'),
            'categories'        => StoreData::getCategories(),
            'validation_errors' => session()->getFlashdata('validation_errors') ?? [],
        ]);
    }

    /**
     * CREATE (Action): Validasi dan simpan produk baru ke ProductModel.
     */
    public function store()
    {
        $rules    = $this->validationRules();
        $messages = $this->validationMessages();

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('validation_errors', $this->validator->getErrors())
                ->with('error', 'Gagal menyimpan produk. Periksa kembali isian form yang ditandai merah.');
        }

        $imageResult = $this->resolveUploadedOrUrlImage(null);
        if ($imageResult['error'] !== null) {
            return redirect()->back()
                ->withInput()
                ->with('validation_errors', ['image_file' => $imageResult['error']])
                ->with('error', $imageResult['error']);
        }

        $specsRaw = (string) ($this->request->getPost('specs_text') ?? '');
        $created  = $this->productModel->insert([
            'name'          => (string) $this->request->getPost('name'),
            'category_slug' => (string) $this->request->getPost('category_slug'),
            'price'         => (int) $this->request->getPost('price'),
            'stock'         => (int) $this->request->getPost('stock'),
            'rating'        => (float) ($this->request->getPost('rating') ?: 4.8),
            'description'   => (string) $this->request->getPost('description'),
            'details'       => (string) $this->request->getPost('details'),
            'specs'         => ProductModel::parseSpecsText($specsRaw),
            'featured'      => (bool) $this->request->getPost('featured'),
            'image'         => $imageResult['image'],
        ]);

        return redirect()->to(base_url('admin/products'))
            ->with('success', 'Produk baru "' . $created['name'] . '" (ID #' . $created['id'] . ') berhasil ditambahkan ke katalog ShopEase.');
    }

    /**
     * UPDATE (Form): Tampilkan form ubah produk yang sudah ada.
     */
    public function edit($id = null)
    {
        $product = $this->productModel->find((int) $id);
        if ($product === null) {
            return redirect()->to(base_url('admin/products'))
                ->with('error', 'Produk dengan ID #' . (int) $id . ' tidak ditemukan.');
        }

        return view('admin/products/edit', [
            'title'             => 'Edit Produk: ' . $product['name'] . ' - Panel Admin ShopEase',
            'active_admin'      => 'products',
            'user'              => session()->get('user'),
            'product'           => $product,
            'specs_text'        => ProductModel::formatSpecsText($product['specs'] ?? []),
            'categories'        => StoreData::getCategories(),
            'validation_errors' => session()->getFlashdata('validation_errors') ?? [],
        ]);
    }

    /**
     * UPDATE (Action): Validasi dan perbarui data produk di ProductModel.
     */
    public function update($id = null)
    {
        $productId = (int) $id;
        $existing  = $this->productModel->find($productId);

        if ($existing === null) {
            return redirect()->to(base_url('admin/products'))
                ->with('error', 'Produk dengan ID #' . $productId . ' tidak ditemukan.');
        }

        $rules    = $this->validationRules();
        $messages = $this->validationMessages();

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('validation_errors', $this->validator->getErrors())
                ->with('error', 'Gagal memperbarui produk. Periksa kembali isian form yang ditandai merah.');
        }

        $imageResult = $this->resolveUploadedOrUrlImage($existing['image'] ?? null);
        if ($imageResult['error'] !== null) {
            return redirect()->back()
                ->withInput()
                ->with('validation_errors', ['image_file' => $imageResult['error']])
                ->with('error', $imageResult['error']);
        }

        // Jika gambar lama berupa upload lokal dan diganti gambar baru, hapus file lama
        if ($imageResult['replaced_local'] && ! empty($existing['image'])) {
            ProductModel::deleteLocalImageIfOwned($existing['image']);
        }

        $specsRaw = (string) ($this->request->getPost('specs_text') ?? '');
        $updated  = $this->productModel->update($productId, [
            'name'          => (string) $this->request->getPost('name'),
            'category_slug' => (string) $this->request->getPost('category_slug'),
            'price'         => (int) $this->request->getPost('price'),
            'stock'         => (int) $this->request->getPost('stock'),
            'rating'        => (float) ($this->request->getPost('rating') ?: ($existing['rating'] ?? 4.8)),
            'description'   => (string) $this->request->getPost('description'),
            'details'       => (string) $this->request->getPost('details'),
            'specs'         => ProductModel::parseSpecsText($specsRaw),
            'featured'      => (bool) $this->request->getPost('featured'),
            'image'         => $imageResult['image'],
        ]);

        return redirect()->to(base_url('admin/products'))
            ->with('success', 'Produk #' . $productId . ' ("' . ($updated['name'] ?? $existing['name']) . '") berhasil diperbarui.');
    }

    /**
     * DELETE (Action): Hapus produk berdasarkan ID dengan proteksi CSRF.
     */
    public function delete($id = null)
    {
        $productId = (int) $id;
        $deleted   = $this->productModel->delete($productId);

        if ($deleted === null) {
            return redirect()->to(base_url('admin/products'))
                ->with('error', 'Produk dengan ID #' . $productId . ' tidak ditemukan atau sudah dihapus.');
        }

        ProductModel::deleteLocalImageIfOwned($deleted['image'] ?? null);

        return redirect()->to(base_url('admin/products'))
            ->with('success', 'Produk #' . $productId . ' ("' . $deleted['name'] . '") berhasil dihapus dari katalog.');
    }

    private function validationRules(): array
    {
        $categorySlugs = array_map(
            static fn (array $c): string => $c['slug'],
            StoreData::getCategories()
        );

        return [
            'name'          => 'required|min_length[3]|max_length[120]',
            'category_slug' => 'required|in_list[' . implode(',', $categorySlugs) . ']',
            'price'         => 'required|integer|greater_than_equal_to[1000]|less_than_equal_to[100000000]',
            'stock'         => 'required|integer|greater_than_equal_to[0]|less_than_equal_to[9999]',
            'rating'        => 'permit_empty|decimal|greater_than_equal_to[1]|less_than_equal_to[5]',
            'description'   => 'required|min_length[10]|max_length[260]',
            'details'       => 'permit_empty|max_length[2000]',
        ];
    }

    private function validationMessages(): array
    {
        return [
            'name' => [
                'required'   => 'Nama produk wajib diisi.',
                'min_length' => 'Nama produk minimal 3 karakter.',
                'max_length' => 'Nama produk maksimal 120 karakter.',
            ],
            'category_slug' => [
                'required' => 'Kategori produk wajib dipilih.',
                'in_list'  => 'Kategori produk tidak valid.',
            ],
            'price' => [
                'required'              => 'Harga produk wajib diisi.',
                'integer'               => 'Harga produk harus berupa angka bulat.',
                'greater_than_equal_to' => 'Harga produk minimal Rp 1.000.',
                'less_than_equal_to'    => 'Harga produk maksimal Rp 100.000.000.',
            ],
            'stock' => [
                'required'              => 'Stok produk wajib diisi.',
                'integer'               => 'Stok produk harus berupa angka bulat.',
                'greater_than_equal_to' => 'Stok tidak boleh bernilai negatif.',
                'less_than_equal_to'    => 'Stok maksimal 9.999 unit.',
            ],
            'rating' => [
                'decimal'               => 'Rating harus berupa angka desimal (contoh: 4.8).',
                'greater_than_equal_to' => 'Rating minimal 1.0.',
                'less_than_equal_to'    => 'Rating maksimal 5.0.',
            ],
            'description' => [
                'required'   => 'Deskripsi singkat wajib diisi.',
                'min_length' => 'Deskripsi singkat minimal 10 karakter.',
                'max_length' => 'Deskripsi singkat maksimal 260 karakter.',
            ],
        ];
    }

    /**
     * Memproses upload gambar produk (jika ada), atau URL gambar, atau fallback ke gambar lama/placeholder.
     *
     * @return array{image: string, error: ?string, replaced_local: bool}
     */
    private function resolveUploadedOrUrlImage(?string $existingImage): array
    {
        $file     = $this->request->getFile('image_file');
        $imageUrl = trim((string) ($this->request->getPost('image_url') ?? ''));

        if ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (! $file->isValid()) {
                return ['image' => '', 'error' => 'File gambar gagal diunggah: ' . $file->getErrorString(), 'replaced_local' => false];
            }

            $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];
            $ext        = strtolower((string) $file->guessExtension());
            if (! in_array($ext, $allowedExt, true)) {
                return ['image' => '', 'error' => 'Format gambar harus JPG, PNG, atau WEBP.', 'replaced_local' => false];
            }

            if ($file->getSize() > 2 * 1024 * 1024) {
                return ['image' => '', 'error' => 'Ukuran gambar maksimal 2 MB.', 'replaced_local' => false];
            }

            $uploadDir = ProductModel::uploadDir();
            $newName   = 'prod-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $ext;
            $file->move($uploadDir, $newName);

            return [
                'image'          => '/uploads/products/' . $newName,
                'error'          => null,
                'replaced_local' => true,
            ];
        }

        if ($imageUrl !== '') {
            if (! preg_match('#^(https?://|/uploads/products/)#i', $imageUrl)) {
                return [
                    'image'          => '',
                    'error'          => 'URL gambar harus diawali http://, https://, atau path lokal /uploads/products/.',
                    'replaced_local' => false,
                ];
            }

            return [
                'image'          => $imageUrl,
                'error'          => null,
                'replaced_local' => $existingImage !== null && $imageUrl !== $existingImage,
            ];
        }

        return [
            'image'          => $existingImage ?? '',
            'error'          => null,
            'replaced_local' => false,
        ];
    }
}
