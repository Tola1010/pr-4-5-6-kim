<?php
require_once __DIR__ . '/Category.php';

final class Product {
    public function __construct(
        private int $id,
        private string $name,
        private float $price,
        private Category $category,
        private bool $active
    ) {
        if ($id < 1 || trim($name) === '' || $price < 0) {
            throw new InvalidArgumentException('Неверные данные товара');
        }
    }
    public function id(): int { return $this->id; }
    public function name(): string { return $this->name; }
    public function price(): float { return $this->price; }
    public function category(): Category { return $this->category; }
    public function isActive(): bool { return $this->active; }
    public function belongsToCategory(int $categoryId): bool {
        return $this->category->hasId($categoryId);
    }
    public function isMoreExpensiveThan(float $amount): bool {
        return $this->price > $amount;
    }
    public function priceText(): string {
        return number_format($this->price, 2, ',', ' ') . ' €';
    }
}
