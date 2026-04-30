<?php
/**
 * Задание 4. Форма заказа пиццы (работа с радиокнопками, чекбоксами, select, textarea)
 * Автор: Аксамит Дмитрий, ПЗТ-42, Фолюш
 */

// Цены на пиццу
$prices = [
    'small' => 250,
    'medium' => 350,
    'large' => 450
];

// Доступные топпинги
$availableToppings = [
    'cheese' => 'Сыр',
    'mushrooms' => 'Грибы',
    'sausage' => 'Колбаса',
    'olives' => 'Оливки'
];

$orderProcessed = false;
$orderData = [];

// Обработка POST-запроса
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Получаем размер (с проверкой, выбран ли)
    $size = $_POST['size'] ?? '';
    if (!array_key_exists($size, $prices)) {
        $size = 'small'; // значение по умолчанию, если не выбран
    }

    // Получаем топпинги (массив)
    $toppings = $_POST['toppings'] ?? [];
    // Фильтруем только существующие топпинги
    $toppings = array_intersect($toppings, array_keys($availableToppings));

    // Комментарий
    $comment = trim($_POST['comment'] ?? '');

    // Способ доставки
    $delivery = $_POST['delivery'] ?? 'pickup';
    if (!in_array($delivery, ['pickup', 'courier'])) {
        $delivery = 'pickup';
    }

    $orderData = [
        'size' => $size,
        'size_price' => $prices[$size],
        'toppings' => $toppings,
        'comment' => $comment,
        'delivery' => $delivery
    ];
    $orderProcessed = true;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заказ пиццы</title>
    <style>
        body { font-family: Arial; margin: 20px; }
        .order-details { background: #f0f0f0; padding: 15px; margin-top: 20px; border-radius: 5px; }
        input, select, textarea { margin: 5px 0 10px 0; display: block; }
        .group { margin: 10px 0; }
        .group label { display: inline-block; margin-right: 15px; }
    </style>
</head>
<body>
    <h2> Заказ пиццы</h2>

    <?php if ($orderProcessed): ?>
        <div class="order-details">
            <h3>Ваш заказ принят:</h3>
            <p><strong>Размер:</strong> 
                <?php 
                    $sizeNames = ['small' => 'Маленькая (250 руб.)', 'medium' => 'Средняя (350 руб.)', 'large' => 'Большая (450 руб.)'];
                    echo htmlspecialchars($sizeNames[$orderData['size']]);
                ?>
            </p>
            <p><strong>Топпинги:</strong> 
                <?php 
                    if (empty($orderData['toppings'])) {
                        echo "не выбраны";
                    } else {
                        $toppingNames = [];
                        foreach ($orderData['toppings'] as $t) {
                            $toppingNames[] = $availableToppings[$t];
                        }
                        echo htmlspecialchars(implode(', ', $toppingNames));
                    }
                ?>
            </p>
            <p><strong>Комментарий:</strong> <?php echo htmlspecialchars($orderData['comment'] ?: '—'); ?></p>
            <p><strong>Способ доставки:</strong> 
                <?php echo $orderData['delivery'] === 'pickup' ? 'Самовывоз' : 'Курьером'; ?>
            </p>
            <hr>
            <p><strong>Итого:</strong> <?php echo $orderData['size_price']; ?> руб.</p>
            <a href="pizza.php"> Новый заказ</a>
        </div>
    <?php else: ?>
        <form method="POST" action="">
            <!-- Размер пиццы (радиокнопки) -->
            <div class="group">
                <strong>Размер пиццы:</strong><br>
                <label><input type="radio" name="size" value="small" checked> Маленькая (250 руб.)</label>
                <label><input type="radio" name="size" value="medium"> Средняя (350 руб.)</label>
                <label><input type="radio" name="size" value="large"> Большая (450 руб.)</label>
            </div>

            <!-- Топпинги (чекбоксы, массив) -->
            <div class="group">
                <strong>Топпинги:</strong><br>
                <label><input type="checkbox" name="toppings[]" value="cheese"> Сыр</label>
                <label><input type="checkbox" name="toppings[]" value="mushrooms"> Грибы</label>
                <label><input type="checkbox" name="toppings[]" value="sausage"> Колбаса</label>
                <label><input type="checkbox" name="toppings[]" value="olives"> Оливки</label>
            </div>

            <!-- Комментарий -->
            <div class="group">
                <strong>Комментарий к заказу:</strong><br>
                <textarea name="comment" rows="3" cols="40" placeholder="Особые пожелания..."></textarea>
            </div>

            <!-- Способ доставки (select) -->
            <div class="group">
                <strong>Способ доставки:</strong><br>
                <select name="delivery">
                    <option value="pickup">Самовывоз</option>
                    <option value="courier">Курьером</option>
                </select>
            </div>

            <button type="submit">Заказать</button>
        </form>
    <?php endif; ?>
 <a href="/">Вернуться на главную</a>
</body>
</html>