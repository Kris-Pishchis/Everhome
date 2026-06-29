<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../LogIn.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['home_id'])) {
    $homeId = (int)$_POST['home_id'];
    $currentUserId = (int)$_SESSION['user_id'];

    if ($homeId > 0) {
        try {
            $sql = 'DELETE FROM home WHERE id = ? AND client_id = ?';
            $query = $pdo->prepare($sql);
            $query->execute([$homeId, $currentUserId]);

            $_SESSION['home_success'] = 'Объект недвижимости успешно удален!';
        } catch (PDOException $e) {
            $_SESSION['home_error'] = 'Не удалось удалить объект: на него завязаны архивные сделки!';
        }
    }
}

// Возвращаем пользователя обратно на страницу его собственности
header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '../Property.php'));
exit();
