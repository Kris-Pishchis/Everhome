<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['deal_id'])) {
    $dealId = (int)$_POST['deal_id'];
    $currentUserId = (int)$_SESSION['user_id'];

    if ($dealId > 0 && $currentUserId > 0) {
        try {
            $sql = 'DELETE FROM deal WHERE id = ? AND client_id = ?';
            $query = $pdo->prepare($sql);
            $query->execute([$dealId, $currentUserId]);

            $_SESSION['deal_success'] = 'Сделка успешно удалена!';
        } catch (PDOException $e) {
            $_SESSION['deal_error'] = 'Ошибка удаления: ' . $e->getMessage();
        }
    }
}

header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '../DealStaff.php'));
exit();
