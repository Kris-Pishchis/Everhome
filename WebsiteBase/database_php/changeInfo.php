<?php
    include 'db.php';
    if (session_status() === PHP_SESSION_NONE) {
        session_start(); 
    }

    if (!isset($_SESSION['user_id'])) {
        $_SESSION['change_success'] = 'Сессия устарела. Авторизуйтесь заново!';
        header('Location: ../LogIn.php');
        exit();
    }

    $firstName = trim($_POST['first_name_change'] ?? '');
    $name = trim($_POST['name_change'] ?? '');
    $fatherName = trim($_POST['father_name_change'] ?? '');
    $tel = trim($_POST['tel_change'] ?? '');
    $email = trim($_POST['email_change'] ?? '');
    $login = trim($_POST['login_change'] ?? '');
    $newPass = $_POST['password_change'] ?? '';
    $newSecondPass = $_POST['second_password_change'] ?? '';
    

    if($newPass != $newSecondPass){
        $_SESSION['change_success'] = 'Пароли не совпадают!';
        header('Location: ../PersonalInfo.php');
        exit();
    }

    if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['change_success'] = 'Некорректный формат почты!';
        header('Location: ../PersonalInfo.php');
        exit();
    }

    

    if (!empty($newPass)) 
    {
        $newHashedPassword = password_hash($newPass, PASSWORD_DEFAULT);
        $sql = 'UPDATE client SET surname = ?, name = ?, patronymic = ?, login = ?, password = ?, mail = ?, telephone = ? WHERE id = ?';
        $query = $pdo->prepare($sql);
        $query->execute([$firstName, $name, $fatherName, $login, $newHashedPassword, $email, $tel, $_SESSION['user_id']]);
        $_SESSION['change_success'] = 'Изменение данных прошли успешно пароль!';
    } 
    else 
    {
        $sql = 'UPDATE client SET surname = ?, name = ?, patronymic = ?, login = ?, mail = ?, telephone = ? WHERE id = ?';
        $query = $pdo->prepare($sql);
        $query->execute([$firstName, $name, $fatherName, $login, $email, $tel, $_SESSION['user_id']]);
    }
            
    $_SESSION['change_success'] = 'Изменение данных прошли успешно!';
    
    header('Location: ../PersonalInfo.php');
    exit();
?>