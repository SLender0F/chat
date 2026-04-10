<?php
header('Content-Type: application/json');

require_once 'db-init.php';

// Таблица chtMessages с полями: id, text, date
$sql = "SELECT id, text, date FROM chtMessages ORDER BY id DESC";
$result = $conn->query($sql);

$messages = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $messages[] = [
            'id' => $row['id'],
            'text' => $row['text'],
            'date' => $row['date']
        ];
    }
}

echo json_encode($messages);

$conn->close();
