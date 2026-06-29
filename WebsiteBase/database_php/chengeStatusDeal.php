<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] === 'client') {
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Доступ запрещен или сессия истекла']);
        exit();
    }
    
    header('Location: ../LogIn.php');
    exit();
}

$dealId = isset($_POST['deal_id']) ? (int)$_POST['deal_id'] : 0;
$staffId = (int)$_SESSION['user_id']; 

if ($dealId <= 0) {
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Неверный идентификатор сделки']);
        exit();
    }
    $_SESSION['deal_error'] = 'Неверный идентификатор сделки';
    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '../DealStaff.php'));
    exit();
}

try {
    $sql = 'UPDATE deal SET status_deal_id = 2, staff_id = ? WHERE id = ?';
    $query = $pdo->prepare($sql);
    $query->execute([$staffId, $dealId]);

    $sqlGetHome = 'SELECT home_id FROM deal WHERE id = ?';
    $queryGetHome = $pdo->prepare($sqlGetHome);
    $queryGetHome->execute([$dealId]); 
    $dealData = $queryGetHome->fetch(PDO::FETCH_ASSOC);
    
    $message = 'Сделка успешно принята в работу!';
    $_SESSION['set_success'] = $message;

    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => $message]);
        exit();
    }

    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '../DealStaff.php'));
    exit();

} catch (PDOException $e) {
    $errorMsg = 'Ошибка базы данных: ' . $e->getMessage();
    $_SESSION['deal_error'] = $errorMsg;

    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => $errorMsg]);
        exit();
    }

    header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '../DealStaff.php'));
    exit();
}
