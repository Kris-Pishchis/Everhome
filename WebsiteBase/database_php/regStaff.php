<?php
    session_start();
    include 'db.php';

    $staffId = isset($_POST['id_staff']) ? (int)$_POST['id_staff'] : 0;

    $role = isset($_POST['role_list']) ? (int)$_POST['role_list'] : 0;
    $firstName = trim($_POST['fist_name_staff'] ?? '');
    $name = trim($_POST['name_staff'] ?? '');
    $faserName = trim($_POST['father_name_staff'] ?? '');
    $mail = trim($_POST['mail_staff'] ?? '');
    $telephone = trim($_POST['telephone_staff'] ?? '');
    $commision = trim($_POST['commisoion_staff'] ?? '');
    $login = trim($_POST['login_staff'] ?? '');
    $pass = trim($_POST['pass_staff'] ?? '');
    $hashedPassword = password_hash($pass, PASSWORD_DEFAULT);

    if ($role <= 0) {
        $_SESSION['reg_error'] = 'Выберите корректную роль!';
        header('Location: ../Cabinet.php');
        exit();
    }

    if (!empty($mail) && !filter_var($mail, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['reg_error'] = 'Некорректный формат почты!';
        header('Location: ../Staff.php');
        exit();
    }

    if ($staffId > 0) {
        if (!empty($pass)) {
            $hashedPassword = password_hash($pass, PASSWORD_DEFAULT);
            $sql = 'UPDATE staff SET surname = ?, name = ?, patronymic = ?, commission_percentage = ?, role_id = ?, login = ?, password = ?, mail = ?, telephone = ? WHERE id = ?';
            $query = $pdo->prepare($sql);
            $query->execute([$firstName, $name, $faserName, $commision, $role, $login, $hashedPassword, $mail, $telephone, $staffId]);
        } else {
            $sql = 'UPDATE staff SET surname = ?, name = ?, patronymic = ?, commission_percentage = ?, role_id = ?, login = ?, mail = ?, telephone = ? WHERE id = ?';
            $query = $pdo->prepare($sql);
            $query->execute([$firstName, $name, $faserName, $commision, $role, $login, $mail, $telephone, $staffId]);
        }

        $_SESSION['reg_success'] = 'Данные сотрудника успешно обновлены!';
    }
    else{
        $sql = 'INSERT INTO staff(surname, name, patronymic, commission_percentage, role_id, login, password, mail, telephone) VALUES(?,?,?,?,?,?,?,?,?)';
        $query = $pdo->prepare($sql);
        $query->execute([$firstName, $name, $faserName, $commision, $role, $login, $hashedPassword, $mail, $telephone]);
        
        $_SESSION['reg_success'] = 'Сотрудник зарегистирован!';
    }

    
    header('Location: ../Staff.php');
    exit();
?>