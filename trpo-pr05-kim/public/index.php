<?php
require_once __DIR__ . '/../src/Service/CatalogService.php';
$catalog = new CatalogService(__DIR__ . '/../data/products.json', __DIR__ . '/../data/categories.json');
$selected = (int)($_GET['category'] ?? 0);
$products = $selected ? $catalog->byCategory($selected) : $catalog->products();
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><title>Каталог товаров</title>
<style>
body{font:16px Arial;max-width:950px;margin:35px auto;padding:0 18px;background:#f5f6fa}
main{background:white;padding:22px;border-radius:10px}table{width:100%;border-collapse:collapse}
td,th{padding:10px;border-bottom:1px solid #ddd;text-align:left}select,button{padding:8px}
.muted{color:#777}
</style></head><body><main>
<h1>Каталог товаров</h1>
<p>Всего товаров: <?= count($catalog->products()) ?> |
Активных: <?= $catalog->countActive() ?> |
Средняя цена: <?= number_format($catalog->averagePrice(), 2, ',', ' ') ?> €</p>
<form method="get"><label>Категория:
<select name="category"><option value="0">Все категории</option>
<?php foreach ($catalog->categories() as $category): ?>
<option value="<?= $category->id() ?>" <?= $selected===$category->id()?'selected':'' ?>><?= e($category->name()) ?></option>
<?php endforeach; ?></select></label> <button>Фильтровать</button></form>
<table><tr><th>ID</th><th>Товар</th><th>Категория</th><th>Цена</th><th>Статус</th></tr>
<?php foreach ($products as $product): ?><tr>
<td><?= $product->id() ?></td><td><?= e($product->name()) ?></td>
<td><?= e($product->category()->name()) ?></td><td><?= e($product->priceText()) ?></td>
<td><?= $product->isActive()?'Активен':'Неактивен' ?></td>
</tr><?php endforeach; ?></table>
<p class="muted">Данные загружаются из JSON-файлов в объекты Product и Category.</p>
</main></body></html>