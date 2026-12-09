<?php
class Product
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getCategories(): array
    {
        return $this->db->query("SELECT id, name FROM categories ORDER BY name")->fetchAll();
    }

    public function getAll(?int $categoryId = null): array
    {
        $sql = "SELECT p.id, p.name, p.price, p.quantity, p.category_id,
                       c.name AS category_name
                FROM products p
                INNER JOIN categories c ON p.category_id = c.id";
        if ($categoryId !== null) {
            $stmt = $this->db->prepare($sql . " WHERE p.category_id = :category_id ORDER BY p.id DESC");
            $stmt->execute(['category_id' => $categoryId]);
            return $stmt->fetchAll();
        }

        return $this->db->query($sql . " ORDER BY p.id DESC")->fetchAll();
    }

    public function create(string $name, float $price, int $quantity, int $categoryId): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO products (name, price, quantity, category_id)
             VALUES (:name, :price, :quantity, :category_id)"
        );
        return $stmt->execute([
            'name' => $name,
            'price' => $price,
            'quantity' => $quantity,
            'category_id' => $categoryId
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("DELETE FROM products WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function categoryExists(int $id): bool
    {
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM categories WHERE id = ?");
        $stmt->execute([$id]);
        return (int)$stmt->fetchColumn() > 0;
    }
}
