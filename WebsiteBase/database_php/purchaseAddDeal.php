<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start(); 
    }
    include 'db.php';
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'client') {
        $_SESSION['home_error'] = 'Оформлять покупки могут только зарегистрированные клиенты!';
        header('Location: ../LogIn.php');
        exit();
    }

    $oldDealId = isset($_POST['deal_id']) ? (int)$_POST['deal_id'] : 0;
    if ($oldDealId <= 0) {
        $_SESSION['deal_error'] = 'Ошибка: неверные данные сделки!';
        header('Location: ../Servies.php');
        exit();
    }

    $sqlOld = 'SELECT client_id, staff_id, sum, home_id FROM deal WHERE id = ?';
    $queryOld = $pdo->prepare($sqlOld);
    $queryOld->execute([$oldDealId]);
    $oldDeal = $queryOld->fetch(PDO::FETCH_ASSOC);

    $staffId = $oldDeal['staff_id'];
    $sumDeal = $oldDeal['sum'];
    $homeId = $oldDeal['home_id'];
    $ownerClientId = (int)$oldDeal['client_id']; 

    if ($_SESSION['user_id'] === $ownerClientId) {
        $_SESSION['deal_error'] = 'Вы не можете купить собственную недвижимость!';
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '../Servies.php'));
        exit();
    }
    
    $sqlAddDeal = 'INSERT INTO deal(staff_id, type_deal_id, home_id, client_id, sum, status_deal_id, data) VALUES (?, ?, ?, ?, ?, ?, NOW())';
    $quereAddDeal = $pdo->prepare($sqlAddDeal);
    $quereAddDeal->execute([$staffId, 2, $homeId, $_SESSION['user_id'], $sumDeal, 1]);
    $_SESSION['deal_success'] = 'Сделка успешно начата!';
    header('Location: ../Servies.php');
    exit();

?>