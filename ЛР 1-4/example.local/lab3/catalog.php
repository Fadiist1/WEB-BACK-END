<?php
/**
 * Задание 5. Фильтрация товаров через GET-параметры
 * Автор: Аксамит Дмитрий, ПЗТ-42, Фолюш
 */

// Массив товаров
$products = [
    ['name' => 'Ноутбук', 'category' => 'электроника', 'price' => 55000],
    ['name' => 'Книга PHP', 'category' => 'книги', 'price' => 1200],
    ['name' => 'Мышь', 'category' => 'электроника', 'price' => 1500],
    ['name' => 'Клавиатура', 'category' => 'электроника', 'price' => 2500],
    ['name' => 'Монитор', 'category' => 'электроника', 'price' => 12000],
    ['name' => 'Книга JavaScript', 'category' => 'книги', 'price' => 1400],
    ['name' => 'Наушники', 'category' => 'электроника', 'price' => 3000],
    ['name' => 'Книга Python', 'category' => 'книги', 'price' => 1350]
];

// Получаем уникальные категории для выпадающего списка
$categories = array_unique(array_column($products, 'category'));
sort($categories);

// Получаем GET-параметры фильтрации
$minPrice = isset($_GET['min_price']) && is_numeric($_GET['min_price']) ? (float)$_GET['min_price'] : null;
$maxPrice = isset($_GET['max_price']) && is_numeric($_GET['max_price']) ? (float)$_GET['max_price'] : null;
$category = isset($_GET['category']) && $_GET['category'] !== '' ? $_GET['category'] : null;

// Фильтрация товаров
$filteredProducts = [];

foreach ($products as $product) {
    // Фильтр по цене (мин)
    if ($minPrice !== null && $product['price'] < $minPrice) {
        continue;
    }
    // Фильтр по цене (макс)
    if ($maxPrice !== null && $product['price'] > $maxPrice) {
        continue;
    }
    // Фильтр по категории
    if ($category !== null && $product['category'] !== $category) {
        continue;
    }
    $filteredProducts[] = $product;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог товаров</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .filter-form { background: #eef; padding: 15px; margin-bottom: 20px; border-radius: 5px; }
        .filter-form input, .filter-form select { margin: 5px 10px 5px 0; padding: 5px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
        .links a { margin-right: 15px; }
    </style>
</head>
<body>
    <h2>Каталог товаров</h2>

    <!-- Форма фильтрации (GET) -->
    <div class="filter-form">
        <form method="GET" action="">
            <label>Цена от:</label>
            <input type="number" name="min_price" step="1" value="<?php echo htmlspecialchars($_GET['min_price'] ?? ''); ?>">

            <label>до:</label>
            <input type="number" name="max_price" step="1" value="<?php echo htmlspecialchars($_GET['max_price'] ?? ''); ?>">

            <label>Категория:</label>
            <select name="category">
                <option value="">Все категории</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo htmlspecialchars($cat); ?>" 
                        <?php echo ($category === $cat) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars(ucfirst($cat)); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Применить фильтр</button>
        </form>
    </div>

    <!-- Быстрые ссылки-фильтры -->
    <div class="links">
        <strong>Быстрые фильтры:</strong>
        <a href="?min_price=1000">Товары дороже 1000 руб.</a>
        <a href="?category=книги">Книги</a>
        <a href="?category=электроника">Электроника</a>
        <a href="?min_price=5000&max_price=20000">От 5000 до 20000 руб.</a>
        <a href="catalog.php">Сбросить фильтры</a>
    </div>

    <!-- Таблица товаров -->
    <h3>Товары (<?php echo count($filteredProducts); ?> найдено)</h3>
    <?php if (empty($filteredProducts)): ?>
        <p>Товаров не найдено. Измените параметры фильтра.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Название</th>
                    <th>Категория</th>
                    <th>Цена (руб.)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($filteredProducts as $product): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><?php echo htmlspecialchars(ucfirst($product['category'])); ?></td>
                        <td><?php echo number_format($product['price'], 0, ',', ' '); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
     <a href="/">Вернуться на главную</a>
</body>
</html>