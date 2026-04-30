<?php
session_start(); // Добавлено для работы с сессиями в задании №3

include "function.php"; // подключаем файл

echo "<h2>Задание 2. Площадь кольца</h2>";

define("PI", 3.1416); 

$R = 10; 
$r = 5;  

$S = PI * ($R*$R - $r*$r); // формула площади кольца

echo "Площадь кольца = $S <br><br>";



echo "<h2>Задание 3. Пользовательская функция</h2>";

$x = -2;
$y = -4;

$result = calculateQ($x,$y); // вызов функции

echo "Q = $result <br><br>"; // вывод результата



echo "<h2>Задание 4. Цикл</h2>";

$n = 6;

for($i=0; $i<$n+5; $i++){ 
    echo "Аксамит Дмитрий <br>";
}

echo "<br>";



echo "<h2>Задание 5. Массив</h2>";

$array = array(5,-2,7,-8,3,-1,9,4,-6,2); // массив чисел

echo "Отрицательные элементы:<br>";

foreach($array as $num){
    if($num < 0){ // проверка на отрицательное число
        echo $num."<br>"; // 
    }
}

echo "<br>";


echo "<h2>Задание 6. Строки</h2>";

$S1 = "Аксамит";
$S2 = "Фолюш";

echo "Длина строки S2: " . mb_strlen($S2) . "<br>"; //длина 
echo "Фамилия наоборот: ".implode('', array_reverse(mb_str_split($S1)))."<br>"; // переворот 

echo "Адрес в нижнем регистре: " . mb_strtolower($S2) . "<br>";// в нижнем регистре
echo '<hr>';
echo '<h2>Лабораторная работа №3</h2>';
echo '<ul>';
echo '<li><a href="lab3/user_info.php?name=Аксамит&city=Фолюш">Задание 1. GET-запрос</a></li>';
echo '<li><a href="lab3/login_form.php">Задание 2. Авторизация</a></li>';
echo '<li><a href="lab3/register.php">Задание 3. Регистрация</a></li>';
echo '<li><a href="lab3/pizza.php">Задание 4. Заказ пиццы</a></li>';
echo '<li><a href="lab3/catalog.php">Задание 5. Каталог товаров</a></li>';
echo '</ul>';

// ДОБАВЛЕННЫЙ БЛОК ДЛЯ ЛАБОРАТОРНОЙ РАБОТЫ №4 (файлы в папке lab4)
echo '<hr>';
echo '<h2>Лабораторная работа №4. Сессии и Cookies</h2>';
echo '<ul>';
echo '<li><a href="lab4/session_demo.php">Задание 1. Демонстрация механизма сессий</a></li>';
echo '<li><a href="lab4/cookies_demo.php">Задание 2. Демонстрация механизма cookies</a></li>';
echo '<li><a href="lab4/admin_login.php">Задание 3. Авторизация доступа (админ-панель)</a></li>';
echo '</ul>';

// Проверка статуса авторизации администратора
if(isset($_SESSION['admin_logged']) && $_SESSION['admin_logged'] === true):
?>
    <p style="color: green; font-weight: bold;">✓ Вы авторизованы как администратор | <a href="lab4/logout.php">Выйти</a></p>
<?php endif; ?>