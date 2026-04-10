<?php
header('Content-Type: application/json');

require_once 'db-init.php';

// Получаем количество сообщений
$countSql = "SELECT COUNT(*) as total FROM chtMessages";
$countResult = $conn->query($countSql);
$total = $countResult->fetch_assoc()['total'];

$response = ['success' => true, 'deleted' => 0];

// Если сообщений больше 100
if ($total > 100) {
    $toDelete = $total - 100;
    
    // Находим ID самых старых сообщений для удаления
    $deleteSql = "DELETE FROM chtMessages 
                  WHERE id IN (
                      SELECT id FROM (
                          SELECT id FROM chtMessages 
                          ORDER BY id ASC 
                          LIMIT $toDelete
                      ) AS temp
                  )";
    
    if ($conn->query($deleteSql) === TRUE) {
        $response['deleted'] = $toDelete;
        $response['message'] = "Удалено $toDelete старых сообщений";
    } else {
        $response['success'] = false;
        $response['error'] = 'Ошибка удаления: ' . $conn->error;
    }
} else {
    $response['message'] = "Всего сообщений: $total (очистка не требуется)";
}

echo json_encode($response);
$conn->close();
?>