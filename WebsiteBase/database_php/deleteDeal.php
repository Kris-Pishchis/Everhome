<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../LogIn.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['deal_id'])) {
    $dealId = (int)$_POST['deal_id'];
    $currentUserId = (int)$_SESSION['user_id'];

    if ($dealId > 0) {
        try {
            $sql = 'DELETE FROM deal WHERE id = ? AND client_id = ?';
            // то просто замените на: $sql = 'DELETE FROM deal WHERE id = ?';
            
            $query = $pdo->prepare($sql);
            $query->execute([$dealId, $currentUserId]);

            $_SESSION['deal_success'] = 'Заявка успешно отменена и удалена!';
        } catch (PDOException $e) {
            $_SESSION['deal_error'] = 'Не удалось удалить дело: ' . $e->getMessage();
        }
    }
}

header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '../Deal.php'));
exit();
