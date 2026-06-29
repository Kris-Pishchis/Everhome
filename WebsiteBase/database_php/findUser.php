<?php
    session_start();
    include 'db.php';

    $login = trim($_POST['LogIn_login_user'] ?? '');
    $pass = trim($_POST['LogIn_pass_user'] ?? '');

    if (empty($login) || empty($pass)) {
        $_SESSION['login_error'] = 'Заполните все поля!';
        header('Location: ../LogIn.php');
        exit();
    }

    $sql = 'SELECT * FROM client WHERE login = ?';
    $query = $pdo->prepare($sql);
    $query->execute([$login]);
    $user = $query->fetch();

    $sql1 = 'SELECT * FROM staff WHERE login = ? AND role_id = 2';
    $query1 = $pdo->prepare($sql1);
    $query1->execute([$login]);
    $user1 = $query1->fetch();

    $sql2 = 'SELECT * FROM staff WHERE login = ? AND role_id = 1';
    $query2 = $pdo->prepare($sql2);
    $query2->execute([$login]);
    $user2 = $query2->fetch();

    if ($user && password_verify($pass, $user['password'])) {

        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_login'] = $user['login'];
        $_SESSION['user_role'] = 'client';
        $_SESSION['login_success'] = 'Вы успешно вошли в систему!';

        $sqlUpdate = 'UPDATE client SET date_last_visit = NOW() WHERE id = ?';
        $queryUpdate = $pdo->prepare($sqlUpdate);
        $queryUpdate->execute([$user['id']]);
        
        header('Location: ../Cabinet.php');
        exit();
    }
    elseif ($user1 && password_verify($pass, $user1['password'])){
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user1['id'];
        $_SESSION['user_login'] = $user1['login'];
        $_SESSION['user_role'] = 'staff';
        $_SESSION['login_success'] = 'Вы успешно вошли в систему!';

        $sqlUpdate = 'UPDATE staff SET date_last_visit = NOW() WHERE id = ?';
        $queryUpdate = $pdo->prepare($sqlUpdate);
        $queryUpdate->execute([$user1['id']]);
        
        header('Location: ../Cabinet.php');
        exit();
    }
    elseif ($user2 && password_verify($pass, $user2['password'])){
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user2['id'];
        $_SESSION['user_login'] = $user2['login'];
        $_SESSION['user_role'] = 'admin';
        $_SESSION['login_success'] = 'Вы успешно вошли в систему как администатор!';

        $sqlUpdate = 'UPDATE staff SET date_last_visit = NOW() WHERE id = ?';
        $queryUpdate = $pdo->prepare($sqlUpdate);
        $queryUpdate->execute([$user2['id']]);
        
        header('Location: ../Cabinet.php');
        exit();
    }
    else {
        $_SESSION['login_error'] = 'Неверный логин или пароль!';
        header('Location: ../LogIn.php');
        exit();
    }