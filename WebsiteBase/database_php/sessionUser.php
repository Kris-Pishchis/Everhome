<?php
    if (session_status() === PHP_SESSION_NONE) {
            session_start(); 
    }
    
    $userInfo = [];

    if (isset($_SESSION['user_role'])) {
        if ($_SESSION['user_role'] === 'admin') {
            $sql = 'SELECT * FROM staff WHERE id = ? AND role_id = 1';
            $query = $pdo->prepare($sql);
            $query->execute([$_SESSION['user_id']]);
            $userInfo = $query->fetch();
        } elseif ($_SESSION['user_role'] === 'staff') {
            $sql = 'SELECT * FROM staff WHERE id = ? AND role_id = 2';
            $query = $pdo->prepare($sql);
            $query->execute([$_SESSION['user_id']]);
            $userInfo = $query->fetch();
        } else {
            $sql = 'SELECT * FROM client WHERE id = ?';
            $query = $pdo->prepare($sql);
            $query->execute([$_SESSION['user_id']]);
            $userInfo = $query->fetch();
        }
    }
?>