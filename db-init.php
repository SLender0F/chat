<?php
$servername = "127.0.0.1";
$username = "slender0k"; // Замените на ваш username
$password = "cETBRDZ6AKY5J%L1"; // Замените на ваш password
$dbname = "slender0k";   // Замените на имя вашей БД
$port = 3308;   // Замените на имя вашей БД

// Создаем подключение
$conn = new mysqli($servername, $username, $password, $dbname, $port);

// Проверяем подключение
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Устанавливаем кодировку
$conn->set_charset("utf8mb4");
