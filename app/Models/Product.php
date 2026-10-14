<?php
namespace App\Models;

use App\Core\Database;
use PDO;

/**
 * Product Model Class
 * Handles database operations for products and categories:
 * catalog querying, category filtering, search, and stock thresholds.
 */
class Product
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    /**
     * Retrieve all products with category names, optional category filter, and keyword search
     */
    public function getAll(string $categorySlug = 'semua', string $search = '', bool $onlyActive = true): array
    {
        $sql = "
            SELECT p.*, c.name AS category_name, c.slug AS category_slug
            FROM products p
            JOIN categories c ON p.category_id = c.id
            WHERE 1=1
        ";
        $params = [];

        if ($onlyActive) {
            $sql .= " AND p.is_active = 1";
        }

        if (!empty($categorySlug) && $categorySlug !== 'semua') {
            $sql .= " AND c.slug = :category_slug";
            $params['category_slug'] = $categorySlug;
        }

        if (!empty($search)) {
            $sql .= " AND (p.name LIKE :search1 OR p.code LIKE :search2 OR p.description LIKE :search3)";
            $params['search1'] = '%' . $search . '%';
            $params['search2'] = '%' . $search . '%';
            $params['search3'] = '%' . $search . '%';
        }

        $sql .= " ORDER BY p.is_popular DESC, p.id ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Find a product by ID with category information
     */
    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT p.*, c.name AS category_name, c.slug AS category_slug
            FROM products p
            JOIN categories c ON p.category_id = c.id
            WHERE p.id = :id
            LIMIT 1
        ");
        $stmt->execute(['id' => $id]);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Insert a new product record
     */
    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO products (category_id, code, name, description, cost_price, price, stock, min_stock, image, is_active, is_popular)
            VALUES (:category_id, :code, :name, :description, :cost_price, :price, :stock, :min_stock, :image, :is_active, :is_popular)
        ");

        $stmt->execute([
            'category_id' => $data['category_id'],
            'code'        => $data['code'],
            'name'        => $data['name'],
            'description' => $data['description'] ?? '',
            'cost_price'  => $data['cost_price'] ?? 0.00,
            'price'       => $data['price'],
            'stock'       => $data['stock'] ?? 0,
            'min_stock'   => $data['min_stock'] ?? 10,
            'image'       => $data['image'] ?? null,
            'is_active'   => $data['is_active'] ?? 1,
            'is_popular'  => $data['is_popular'] ?? 0,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /**
     * Update an existing product
     */
    public function update(int $id, array $data): bool
    {
        $fields = [
            'category_id = :category_id',
            'code = :code',
            'name = :name',
            'description = :description',
            'cost_price = :cost_price',
            'price = :price',
            'stock = :stock',
            'min_stock = :min_stock',
            'is_active = :is_active',
            'is_popular = :is_popular',
        ];

        $params = [
            'id'          => $id,
            'category_id' => $data['category_id'],
            'code'        => $data['code'],
            'name'        => $data['name'],
            'description' => $data['description'] ?? '',
            'cost_price'  => $data['cost_price'] ?? 0.00,
            'price'       => $data['price'],
            'stock'       => $data['stock'] ?? 0,
            'min_stock'   => $data['min_stock'] ?? 10,
            'is_active'   => $data['is_active'] ?? 1,
            'is_popular'  => $data['is_popular'] ?? 0,
        ];

        if (isset($data['image']) && $data['image'] !== null) {
            $fields[] = 'image = :image';
            $params['image'] = $data['image'];
        }

        $sql = "UPDATE products SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    /**
     * Retrieve products that have low or depleted inventory (stock <= min_stock)
     */
    public function getLowStockProducts(): array
    {
        $stmt = $this->db->query("
            SELECT p.*, c.name AS category_name
            FROM products p
            JOIN categories c ON p.category_id = c.id
            WHERE p.stock <= p.min_stock AND p.is_active = 1
            ORDER BY p.stock ASC
        ");
        return $stmt->fetchAll();
    }

    /**
     * Get all product categories
     */
    public function getCategories(): array
    {
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY id ASC");
        return $stmt->fetchAll();
    }
}
