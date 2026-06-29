<?php
    session_start();
    include 'db.php';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
        $userId = (int)$_POST['id'];

        if ($userId > 0) {
            try {
                $pdo->beginTransaction();

                $sqlDeals = 'DELETE FROM deal WHERE client_id = ?';
                $pdo->prepare($sqlDeals)->execute([$userId]);

                $sqlClient = 'DELETE FROM client WHERE id = ?';
                $pdo->prepare($sqlClient)->execute([$userId]);

                $pdo->commit();
                $_SESSION['reg_success'] = 'Клиент и все его сделки успешно удалены!';
            } catch (PDOException $e) {
                $pdo->rollBack();
                $_SESSION['reg_error'] = 'Ошибка при удалении: ' . $e->getMessage();
            }
        } else {
            $_SESSION['reg_error'] = 'Неверный ID клиента!';
        }
    }

    header('Location: ../Clients.php');
    exit();