<?php
    session_start();
    include 'db.php';
    $firstName = trim($_POST['fist_name_client'] ?? '');
    $name = trim($_POST['name_client'] ?? '');
    $faserName = trim($_POST['father_name_client'] ?? '');
    $mail = trim($_POST['mail_client'] ?? '');
    $telephone = trim($_POST['telephone_client'] ?? '');
    $login = trim($_POST['login_client'] ?? '');
    $pass = trim($_POST['pass_client'] ?? '');
    $second_pass = trim($_POST['second_pass_cilent'] ?? '');
    $hashedPassword = password_hash($pass, PASSWORD_DEFAULT);

    if($second_pass != $pass){
        $_SESSION['reg_success'] = 'Пароли не совпадают!';
        header('Location: ../Registration.php');
        exit();
    }

    if (!empty($mail) && !filter_var($mail, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['reg_success'] = 'Некорректный формат почты!';
        header('Location: ../Registration.php');
        exit();
    }

    $sql = 'INSERT INTO client(surname, name, patronymic, login, password, mail, telephone) VALUES(?,?,?,?,?,?,?)';
    $query = $pdo->prepare($sql);
    $query->execute([$firstName, $name, $faserName,$login, $hashedPassword, $mail, $telephone]);

    $_SESSION['reg_success'] = 'Регистрация прошла успешно!';
    header('Location: ../LogIn.php');
    exit();
?>