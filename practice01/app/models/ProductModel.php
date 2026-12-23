<?php
require_once __DIR__ . '/CategoryModel.php';
class ProductModel extends Database
{
    private \PDO $db;

    private CategoryModel $category;
    public function __construct()
    {
        $this->db = Database::connect();
        $this->category = new CategoryModel();
    }

    public function getAll(string $sort = '')
    {

        $orderBy = match ($sort) {
            'newest' => 'ORDER BY p.id DESC',
            'price_asc' => 'ORDER BY p.price ASC',
            'price_desc' => 'ORDER BY p.price DESC',
            'name_asc' => 'ORDER BY p.title ASC',
            'name_desc' => 'ORDER BY p.title DESC',
            default => 'ORDER BY p.id ASC',
        };
        $stmt = $this->db->prepare("SELECT p.*, c.slug AS category_slug FROM products p JOIN categories c ON p.category_id = c.id " . $orderBy);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function getByCategory(string $slug, string $sort = '')
    {
        $orderBy = match ($sort) {
            'newest' => 'ORDER BY p.id DESC',
            'price_asc' => 'ORDER BY p.price ASC',
            'price_desc' => 'ORDER BY p.price DESC',
            'name_asc' => 'ORDER BY p.title ASC',
            'name_desc' => 'ORDER BY p.title DESC',
            default => 'ORDER BY p.id ASC',
        };

        $stmt = $this->db->prepare("SELECT p.*, c.slug AS category_slug FROM products p JOIN categories c ON p.category_id = c.id WHERE c.slug = :slug " . $orderBy);
        $stmt->execute(array("slug" => $slug));
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function getNewArrivals(string $sort = '')
    {
        $orderBy = match ($sort) {
            'newest' => 'ORDER BY p.id DESC',
            'price_asc' => 'ORDER BY p.price ASC',
            'price_desc' => 'ORDER BY p.price DESC',
            'name_asc' => 'ORDER BY p.title ASC',
            'name_desc' => 'ORDER BY p.title DESC',
            default => 'ORDER BY p.id ASC',
        };

        $stmt = $this->db->prepare("SELECT p.*, c.slug AS category_slug FROM products p JOIN categories c ON p.category_id = c.id WHERE p.is_new = 1 " . $orderBy);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function getSale(string $sort = '')
    {
        $orderBy = match ($sort) {
            'newest' => 'ORDER BY p.id DESC',
            'price_asc' => 'ORDER BY p.price ASC',
            'price_desc' => 'ORDER BY p.price DESC',
            'name_asc' => 'ORDER BY p.title ASC',
            'name_desc' => 'ORDER BY p.title DESC',
            default => 'ORDER BY p.id ASC',
        };

        $stmt = $this->db->prepare("SELECT p.*, c.slug AS category_slug FROM products p JOIN categories c ON p.category_id = c.id WHERE p.old_price IS NOT NULL " . $orderBy);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function getBestsellers()
    {
        $stmt = $this->db->prepare("SELECT p.*, c.slug AS category_slug FROM products p JOIN categories c ON p.category_id = c.id ORDER BY p.id ASC");
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $result;
    }

    public function getById(int $id)
    {
        $stmt = $this->db->prepare("SELECT p.*, c.slug AS category_slug FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = :id");
        $stmt->execute(array("id" => $id));
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result;
    }

    public function create(array $data): void
    {
        $stmt = $this->db->prepare("INSERT INTO products (title, price, category_id, is_new, img, description, color) VALUES (:title, :price, :category_id, :is_new, :img, :description, :color)");
        $stmt->execute([
            'title'       => $data['title'],
            'price'       => $data['price'],
            'category_id' => $data['category_id'],
            'is_new'      => $data['is_new'],
            'img'         => $data['img'],
            'description' => $data['description'],
            'color'       => $data['color'],
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
    UPDATE products 
    SET title = :title, price = :price, old_price = :old_price, category_id = :category_id, 
        img = :img, description = :description, is_new = :is_new, is_bestseller = :is_bestseller, color = :color
    WHERE id = :id
");
        return $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'price' => $data['price'],
            'old_price' => $data['old_price'],
            'category_id' => $data['category_id'],
            'img' => $data['img'],
            'description' => $data['description'],
            'is_new' => $data['is_new'],
            'is_bestseller' => $data['is_bestseller'],
            'color'         => $data['color'],   
        ]);
    }
}