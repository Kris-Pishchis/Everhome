<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Everhome Realty</title>
    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/StyleForm.css">
</head>
<body>
    <div class="hero">
        <header>
            <?php include 'FragmentPage/header.php' ?>
        </header>

        <form action="database_php/reg.php" method="POST" class="FormRegis">
            <h2>Регистрация</h2>
            <?php if (isset($_SESSION['reg_success'])): ?>
                <div style="color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 15px; border-radius: 4px; text-align: center;">
                    <?php 
                        echo $_SESSION['reg_success'];
                        unset($_SESSION['reg_success']); 
                    ?>
                </div>
            <?php endif; ?>
            <div class="GroupRegis">
                <label for="">Фамилия</label>
                <input type="text" maxlength="50" name="fist_name_client" placeholder="" required>
            </div>
            <div class="GroupRegis">
                <label for="">Имя</label>
                <input type="text" maxlength="50" placeholder="" name="name_client" required>
            </div>
            <div class="GroupRegis">
                <label for="">Отчесвто</label>
                <input type="text" maxlength="50" placeholder="" name="father_name_client" required>
            </div>
            <div class="GroupRegis">
                <label for="">Почта</label>
                <input type="email" maxlength="50" placeholder="" name="mail_client">
            </div>
            <div class="GroupRegis">
                <label for="">Телефон</label>
                <input type="tel" pattern="\+7\s?[\(]?\d{3}[\)]?\s?\d{3}[-]?\d{2}[-]?\d{2}" maxlength="18" placeholder="+7 (XXX) XXX-XX-XX" name="telephone_client" required>
            </div>
            <div class="GroupRegis">
                <label for="">Логин</label>
                <input type="text" placeholder="" name="login_client" required>
            </div>
            <div class="GroupRegis">
                <label for="">Пароль</label>
                <input type="password" placeholder="" name="pass_client" required>
            </div>
            <div class="GroupRegis">
                <label for="">Повторите пароль</label>
                <input type="password" placeholder="" name="second_pass_cilent" required>
            </div>
            <button type="submit" class="BtnRegis">Зарегистрироваться</button>
        </form>
    </div>

</body>
</html>