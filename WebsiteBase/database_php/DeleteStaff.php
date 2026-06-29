<?php
    session_start();
    include 'db.php';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
        $staffId = (int)$_POST['id'];

        if ($staffId > 0) {
            try {
                $sql = 'DELETE FROM staff WHERE id = ?';
                $query = $pdo->prepare($sql);
                $query->execute([$staffId]);

                $_SESSION['reg_success'] = 'Сотрудник успешно удален!';
            } catch (PDOException $e) {
                $_SESSION['reg_error'] = 'Ошибка при удалении: ' . $e->getMessage();
            }
        } else {
            $_SESSION['reg_error'] = 'Неверный ID сотрудника!';
        }
    }

    header('Location: ../Staff.php');
    exit();