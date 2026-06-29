<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['deal_id'])) {
    $currentDealId = (int)$_POST['deal_id'];
    $action = $_POST['action']; // тип кнопки

    $statusApproved = 6;//одобрено
    $statusDeclined = 4;//отклонена
    $statusSold = 5;//продано
    $typeSale = 1;//Тип сделки: Продажа
    $typePurchase = 2;//покупка

    if ($currentDealId > 0) {
        try {
            //для обобрениния завки на покупку
            if ($action === 'approve') {
                $sqlCheck = 'SELECT type_deal_id, home_id FROM deal WHERE id = ?';
                $queryCheck = $pdo->prepare($sqlCheck);
                $queryCheck->execute([$currentDealId]);
                $dealData = $queryCheck->fetch(PDO::FETCH_ASSOC);

                if ($dealData) {
                    $typeDealId = (int)$dealData['type_deal_id'];
                    $homeId = $dealData['home_id'];

                    //заявка на покупку
                    if ($typeDealId === $typePurchase) {
                        $pdo->beginTransaction();

                        $sqlCloseSale = 'UPDATE deal 
                                        SET status_deal_id = ? 
                                        WHERE home_id = ? AND type_deal_id = ? AND status_deal_id = ?';
                        $queryCloseSale = $pdo->prepare($sqlCloseSale);
                        $queryCloseSale->execute([$statusSold, $homeId, $typeSale, $statusApproved]); 

                        $sqlApprove = 'UPDATE deal SET status_deal_id = ? WHERE id = ?';
                        $queryApprove = $pdo->prepare($sqlApprove);
                        $queryApprove->execute([$statusApproved, $currentDealId]);

                        $pdo->commit();
                        $_SESSION['set_success'] = 'Сделка одобрена! Объявление успешно снято с продажи.';
                    } 
                    //завяка на продажу
                    else {
                        $sqlApproveSale = 'UPDATE deal SET status_deal_id = ? WHERE id = ?';
                        $queryApproveSale = $pdo->prepare($sqlApproveSale);
                        $queryApproveSale->execute([$statusApproved, $currentDealId]);

                        $_SESSION['set_success'] = 'Объявление на продажу успешно одобрено и выставлено на сайт!';
                    }
                }
            }
            //для отмены завки на покупку собственности
            elseif ($action == 'cancel') {
                $sqlCancel = 'UPDATE deal SET status_deal_id = ? WHERE id = ?';
                $queryCancel = $pdo->prepare($sqlCancel);
                $queryCancel->execute([$statusDeclined, $currentDealId]);

                $_SESSION['set_success'] = 'Заявка отклонена!';
            }

        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $_SESSION['deal_error'] = 'Ошибка базы данных: ' . $e->getMessage();
        }
    }
}

header('Location:' . ($_SERVER['HTTP_REFERER'] ?? ' ../DealStaff.php'));
exit();
