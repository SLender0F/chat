<?php
header('Content-Type: application/json');

require_once 'db-init.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if (isset($data['message']) && !empty(trim($data['message']))) {
        $text = $conn->real_escape_string(trim($data['message']));
        $date = date('H:i');

        // Начинаем транзакцию
        $conn->begin_transaction();
        
        try {
            // Вставляем новое сообщение
            $sql = "INSERT INTO chtMessages (text, date) VALUES ('$text', '$date')";
            $conn->query($sql);
            $last_id = $conn->insert_id;
            
            // Получаем общее количество
            $countSql = "SELECT COUNT(*) as total FROM chtMessages";
            $countResult = $conn->query($countSql);
            $total = $countResult->fetch_assoc()['total'];
            
            // Если больше 100, удаляем старые
            if ($total > 100) {
                $toDelete = $total - 100;
                $deleteSql = "DELETE FROM chtMessages 
                              ORDER BY id ASC 
                              LIMIT $toDelete";
                $conn->query($deleteSql);
            }
            
            $conn->commit();
            
            echo json_encode([
                'success' => true,
                'id' => $last_id,
                'text' => $text,
                'date' => $date
            ]);
        } catch (Exception $e) {
            $conn->rollback();
            echo json_encode([
                'success' => false,
                'error' => 'Ошибка: ' . $e->getMessage()
            ]);
        }
    } else {
        echo json_encode([
            'success' => false,
            'error' => 'Сообщение не может быть пустым'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'error' => 'Неверный метод запроса'
    ]);
}

$conn->close();
?>