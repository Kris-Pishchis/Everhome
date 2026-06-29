<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] === 'client') {
    echo json_encode(['success' => false, 'error' => 'Доступ запрещен или сессия истекла']);
    exit();
}

$dealId = isset($_POST['deal_id']) ? (int)$_POST['deal_id'] : 0;
$staffId = (int)$_SESSION['user_id']; // Получаем ID сотрудника из сессии

if ($dealId <= 0) {
    echo json_encode(['success' => false, 'error' => 'Неверный идентификатор сделки']);
    exit();
}

try {
    $sql = 'UPDATE deal SET status_deal_id = 4, staff_id = ? WHERE id = ?';
    $query = $pdo->prepare($sql);
    $query->execute([$staffId, $dealId]);

    $sqlGetHome = 'SELECT home_id FROM deal WHERE id = ?';
    $queryGetHome = $pdo->prepare($sqlGetHome);
    $queryGetHome->execute([$currentDealId]);
    $dealData = $queryGetHome->fetch(PDO::FETCH_ASSOC);

    echo json_encode(['success' => true]);
    exit();

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Ошибка базы данных: ' . $e->getMessage()]);
    exit();
}
