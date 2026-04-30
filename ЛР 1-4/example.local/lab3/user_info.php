<?php


// Проверяем, переданы ли параметры name и city
if (isset($_GET['name']) && isset($_GET['city'])) {
    // Защита от XSS-атак при выводе
    $name = htmlspecialchars($_GET['name']);
    $city = htmlspecialchars($_GET['city']);
    echo "<h2>Результат</h2>";
    echo "<p>Пользователь <strong>$name</strong> проживает в м-к <strong>$city</strong>.</p>";
} else {
    echo "<h2>Ошибка</h2>";
    echo "<p>Данные не указаны. Используйте формат: user_info.php?name=Имя&city=Город</p>";
}

// Ссылка для проверки
echo '<hr>';
echo '<a href="user_info.php?name=Дмитрий&city=Фолюш">Пример: Дмитрий из Фолюша</a>';
echo '<hr>';
echo '<a href="/">Вернуться на главную</a>';
?>