<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

/**
 * ProductController manages menu catalog CRUD (Admin only).
 */
class ProductController extends Controller
{
    private Product $productModel;

    public function __construct()
    {
        $this->productModel = new Product();
    }

    public function index(): void
    {
        $this->requireAdmin();

        $categorySlug = $_GET['kategori'] ?? 'semua';
        $search = trim($_GET['search'] ?? '');

        $this->render('products/index', [
            'title'           => 'Manage Menu & Products — TUKU POS',
            'products'        => $this->productModel->getAll($categorySlug, $search, false),
            'categories'      => $this->productModel->getCategories(),
            'currentCategory' => $categorySlug,
            'search'          => $search,
            'csrf_token'      => $this->getCsrfToken(),
            'message'         => $_SESSION['flash_message'] ?? null,
        ]);

        unset($_SESSION['flash_message']);
    }

    public function create(): void
    {
        $this->requireAdmin();

        $this->render('products/form', [
            'title'      => 'Add New Menu Item — TUKU POS',
            'categories' => $this->productModel->getCategories(),
            'product'    => null,
            'csrf_token' => $this->getCsrfToken(),
            'error'      => $_SESSION['form_error'] ?? null,
        ]);

        unset($_SESSION['form_error']);
    }

    public function store(): void
    {
        $this->requireAdmin();

        if (!$this->validateCsrf()) {
            $_SESSION['form_error'] = 'Invalid session token.';
            $this->redirect('/products/create');
        }

        $data = $this->readFormInput();
        if ($data === null) {
            $_SESSION['form_error'] = 'Code, Name, Category, and Selling Price are required.';
            $this->redirect('/products/create');
        }

        $data['image'] = $this->handleUploadImage();
        $this->productModel->create($data);

        $_SESSION['flash_message'] = 'New menu item added successfully!';
        $this->redirect('/products');
    }

    public function edit(int $id): void
    {
        $this->requireAdmin();

        $product = $this->productModel->findById($id);
        if (!$product) {
            $this->redirect('/products');
        }

        $this->render('products/form', [
            'title'      => 'Edit Menu Item: ' . $product['name'] . ' — TUKU POS',
            'categories' => $this->productModel->getCategories(),
            'product'    => $product,
            'csrf_token' => $this->getCsrfToken(),
            'error'      => $_SESSION['form_error'] ?? null,
        ]);

        unset($_SESSION['form_error']);
    }

    public function update(int $id): void
    {
        $this->requireAdmin();

        if (!$this->validateCsrf()) {
            $_SESSION['form_error'] = 'Invalid session token.';
            $this->redirect('/products/edit/' . $id);
        }

        if (!$this->productModel->findById($id)) {
            $this->redirect('/products');
        }

        $data = $this->readFormInput();
        if ($data === null) {
            $_SESSION['form_error'] = 'Code, Name, Category, and Selling Price are required.';
            $this->redirect('/products/edit/' . $id);
        }

        $uploaded = $this->handleUploadImage();
        if ($uploaded !== null) {
            $data['image'] = $uploaded;
        }

        $this->productModel->update($id, $data);

        $_SESSION['flash_message'] = 'Menu item updated successfully!';
        $this->redirect('/products');
    }

    /**
     * Read and validate shared product form fields. Returns null if required fields are invalid.
     */
    private function readFormInput(): ?array
    {
        $data = [
            'category_id' => (int) ($_POST['category_id'] ?? 0),
            'code'        => trim($_POST['code'] ?? ''),
            'name'        => trim($_POST['name'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'cost_price'  => max(0.0, (float) ($_POST['cost_price'] ?? 0)),
            'price'       => (float) ($_POST['price'] ?? 0),
            'stock'       => max(0, (int) ($_POST['stock'] ?? 0)),
            'min_stock'   => max(0, (int) ($_POST['min_stock'] ?? 10)),
            'is_active'   => isset($_POST['is_active']) ? 1 : 0,
            'is_popular'  => isset($_POST['is_popular']) ? 1 : 0,
        ];

        if ($data['code'] === '' || $data['name'] === '' || $data['category_id'] <= 0 || $data['price'] <= 0) {
            return null;
        }

        return $data;
    }

    private function handleUploadImage(): ?string
    {
        if (empty($_FILES['image']['name']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array(mime_content_type($_FILES['image']['tmp_name']), $allowedMimes, true)) {
            return null;
        }

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $safeName = 'prod_' . uniqid() . '.' . $ext;
        $uploadDir = __DIR__ . '/../../public/uploads/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        return move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $safeName) ? $safeName : null;
    }
}
