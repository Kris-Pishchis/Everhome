<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start(); 
    }
    include 'db.php';

    $sumProperty = trim($_POST['sum_property_client'] ?? '');


    $homeId = isset($_POST['home_id']) ? (int)$_POST['home_id'] : 0;
    if ($homeId <= 0 || empty($sumProperty)) {
        $_SESSION['deal_error'] = 'Ошибка: неверные данные сделки!';
        header('Location: ../Property.php');
        exit();
    }

    $sqlAddDeal = 'INSERT INTO deal(type_deal_id, home_id, client_id, sum, status_deal_id, data) VALUES (?, ?, ?, ?, ?, NOW())';
    $quereAddDeal = $pdo->prepare($sqlAddDeal);
    $quereAddDeal->execute([1, $homeId, $_SESSION['user_id'], $sumProperty,1]);
    $_SESSION['deal_success'] = 'Сделка успешно начата!';
    header('Location: ../Property.php');
    exit();


?>