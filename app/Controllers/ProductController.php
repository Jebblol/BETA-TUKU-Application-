<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Product;

/**
 * ProductController Class
 * Manages full CRUD operations for TUKU menu items:
 * Listing, adding, updating, stock thresholds, and secure product image uploads.
 */
class ProductController extends Controller
{
    private Product $productModel;

    public function __construct()
    {
        $this->productModel = new Product();
    }

    /**
     * Display all products
     */
    public function index(): void
    {
        $this->requireAuth();

        $categorySlug = $_GET['kategori'] ?? 'semua';
        $search = trim($_GET['search'] ?? '');

        // Fetch products including inactive items for administrator management
        $products = $this->productModel->getAll($categorySlug, $search, false);
        $categories = $this->productModel->getCategories();

        $this->render('products/index', [
            'title'           => 'Manage Menu & Products — TUKU POS',
            'products'        => $products,
            'categories'      => $categories,
            'currentCategory' => $categorySlug,
            'search'          => $search,
            'csrf_token'      => $this->getCsrfToken(),
            'message'         => $_SESSION['flash_message'] ?? null,
        ]);

        unset($_SESSION['flash_message']);
    }

    /**
     * Show create product form
     */
    public function create(): void
    {
        $this->requireAdmin();

        $categories = $this->productModel->getCategories();
        $this->render('products/form', [
            'title'      => 'Add New Menu Item — TUKU POS',
            'categories' => $categories,
            'product'    => null,
            'csrf_token' => $this->getCsrfToken(),
            'error'      => $_SESSION['form_error'] ?? null,
        ]);

        unset($_SESSION['form_error']);
    }

    /**
     * Store new product in MySQL
     */
    public function store(): void
    {
        $this->requireAdmin();

        if (!$this->validateCsrf()) {
            $_SESSION['form_error'] = 'Invalid session token.';
            $this->redirect('/products/create');
        }

        $code = trim($_POST['code'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $price = (float) ($_POST['price'] ?? 0);
        $costPrice = (float) ($_POST['cost_price'] ?? 0);
        $stock = (int) ($_POST['stock'] ?? 0);
        $minStock = (int) ($_POST['min_stock'] ?? 10);
        $description = trim($_POST['description'] ?? '');
        $isPopular = isset($_POST['is_popular']) ? 1 : 0;
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        if (empty($code) || empty($name) || $categoryId <= 0 || $price <= 0) {
            $_SESSION['form_error'] = 'Code, Name, Category, and Selling Price are required.';
            $this->redirect('/products/create');
        }

        // Process image upload if provided
        $imageName = $this->handleUploadImage();

        $this->productModel->create([
            'category_id' => $categoryId,
            'code'        => $code,
            'name'        => $name,
            'description' => $description,
            'cost_price'  => $costPrice,
            'price'       => $price,
            'stock'       => $stock,
            'min_stock'   => $minStock,
            'image'       => $imageName,
            'is_active'   => $isActive,
            'is_popular'  => $isPopular,
        ]);

        $_SESSION['flash_message'] = 'New menu item added successfully!';
        $this->redirect('/products');
    }

    /**
     * Show edit product form
     */
    public function edit(int $id): void
    {
        $this->requireAdmin();

        $product = $this->productModel->findById($id);
        if (!$product) {
            $this->redirect('/products');
        }

        $categories = $this->productModel->getCategories();
        $this->render('products/form', [
            'title'      => 'Edit Menu Item: ' . $product['name'] . ' — TUKU POS',
            'categories' => $categories,
            'product'    => $product,
            'csrf_token' => $this->getCsrfToken(),
            'error'      => $_SESSION['form_error'] ?? null,
        ]);

        unset($_SESSION['form_error']);
    }

    /**
     * Update product details
     */
    public function update(int $id): void
    {
        $this->requireAdmin();

        if (!$this->validateCsrf()) {
            $_SESSION['form_error'] = 'Invalid session token.';
            $this->redirect('/products/edit/' . $id);
        }

        $product = $this->productModel->findById($id);
        if (!$product) {
            $this->redirect('/products');
        }

        $code = trim($_POST['code'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $categoryId = (int) ($_POST['category_id'] ?? 0);
        $price = (float) ($_POST['price'] ?? 0);
        $costPrice = (float) ($_POST['cost_price'] ?? 0);
        $stock = (int) ($_POST['stock'] ?? 0);
        $minStock = (int) ($_POST['min_stock'] ?? 10);
        $description = trim($_POST['description'] ?? '');
        $isPopular = isset($_POST['is_popular']) ? 1 : 0;
        $isActive = isset($_POST['is_active']) ? 1 : 0;

        $updateData = [
            'category_id' => $categoryId,
            'code'        => $code,
            'name'        => $name,
            'description' => $description,
            'cost_price'  => $costPrice,
            'price'       => $price,
            'stock'       => $stock,
            'min_stock'   => $minStock,
            'is_active'   => $isActive,
            'is_popular'  => $isPopular,
        ];

        // Process newly uploaded photo if present
        $uploaded = $this->handleUploadImage();
        if ($uploaded !== null) {
            $updateData['image'] = $uploaded;
        }

        $this->productModel->update($id, $updateData);

        $_SESSION['flash_message'] = 'Menu item updated successfully!';
        $this->redirect('/products');
    }

    /**
     * Image Upload Helper with MIME validation
     */
    private function handleUploadImage(): ?string
    {
        if (empty($_FILES['image']['name']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        $fileMime = mime_content_type($_FILES['image']['tmp_name']);

        if (!in_array($fileMime, $allowedMimes)) {
            return null;
        }

        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $safeName = 'prod_' . uniqid() . '.' . strtolower($ext);
        $uploadDir = __DIR__ . '/../../public/uploads/';

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $safeName)) {
            return $safeName;
        }

        return null;
    }
}
