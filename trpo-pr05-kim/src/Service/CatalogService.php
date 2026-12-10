<?php
require_once __DIR__ . '/../Model/Product.php';

final class CatalogService {
    private array $products = [];
    private array $categories = [];

    public function __construct(string $productsPath, string $categoriesPath) {
        $categoryRows = json_decode(file_get_contents($categoriesPath), true);
        foreach ($categoryRows as $row) {
            $this->categories[$row['id']] = new Category((int)$row['id'], $row['name']);
        }
        $productRows = json_decode(file_get_contents($productsPath), true);
        foreach ($productRows as $row) {
            $category = $this->categories[$row['category_id']] ?? null;
            if ($category) {
                $this->products[] = new Product(
                    (int)$row['id'], $row['name'], (float)$row['price'],
                    $category, (bool)$row['active']
                );
            }
        }
    }
    public function products(): array { return $this->products; }
    public function categories(): array { return array_values($this->categories); }
    public function byCategory(int $id): array {
        return array_values(array_filter($this->products,
            fn($product) => $product->belongsToCategory($id)));
    }
    public function averagePrice(): float {
        if (!$this->products) return 0;
        return array_sum(array_map(fn($p) => $p->price(), $this->products)) / count($this->products);
    }
    public function countActive(): int {
        return count(array_filter($this->products, fn($p) => $p->isActive()));
    }
}
