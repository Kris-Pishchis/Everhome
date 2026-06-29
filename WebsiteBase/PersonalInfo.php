<?php 
    include 'database_php/db.php';
    include 'database_php/sessionUser.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Everhome Realty</title>
    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/StyleForm.css">
    <link rel="stylesheet" href="styles/styleCab.css">
    <link rel="stylesheet" href="styles/PersonalInfoStyle.css">
</head>
<body>
    <div class="hero">
        <header>
            <?php include 'FragmentPage/header.php' ?>
        </header>
        <div class="LichCab">
            <aside class="NavCab">
                <?php include 'FragmentPage/NavCab.php' ?>
            </aside>

        <section class="MainContentCabPersonal">
            <div class="ContentCardPersonal">
                <h1>Ваши данные</h1>
                <p>Если хотите изменить данные нажмите на изменить</p>
                <form action="database_php/changeInfo.php" class="FormPersonal" enctype="multipart/form-data" method="post">
                    <?php if (isset($_SESSION['change_success'])): ?>
                        <div style="color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 15px; border-radius: 4px; text-align: center;">
                            <?php 
                                echo $_SESSION['change_success'];
                                unset($_SESSION['change_success']); 
                            ?>
                        </div>
                    <?php endif; ?>
                    <div class="GroupPersonal">
                        <label for="lastName">Фамилия</label>
                        <input type="text" maxlength="50" name="first_name_change" value="<?= htmlspecialchars($userInfo['surname']) ?>" placeholder="Фамилия" required>
                    </div>
                    
                    <div class="GroupPersonal">
                        <label for="firstName">Имя</label>
                        <input type="text" maxlength="50" name="name_change" value="<?= htmlspecialchars($userInfo['name']) ?>" placeholder="Имя" required>
                    </div>
                    
                    <div class="GroupPersonal">
                        <label for="patronymic">Отчество</label>
                        <input type="text" maxlength="50" name="father_name_change" value="<?= htmlspecialchars($userInfo['patronymic']) ?>" placeholder="Отчество" required>
                    </div>

                    <div class="GroupPersonal">
                        <label for="telephone">Телефон</label>
                        <input type="text" name="tel_change" minlength="18" maxlength="18" value="<?= htmlspecialchars($userInfo['telephone']) ?>" pattern="\+7\s?[\(]{0,1}\d{3}[\)]{0,1}\s?\d{3}[-]{0,1}\d{2}[-]{0,1}\d{2}" placeholder="+7 (XXX) XXX-XX-XX" required>
                    </div>
                    
                    <div class="GroupPersonal">
                        <label for="email">Почта</label>
                        <input type="email" maxlength="50" name="email_change" value="<?= htmlspecialchars($userInfo['mail']) ?>" placeholder="Почта" required>
                    </div>
                    
                    <div class="GroupPersonal">
                        <label for="login">Логин</label>
                        <input type="text" maxlength="50" name="login_change" value="<?= htmlspecialchars($userInfo['login']) ?>" placeholder="Логин" required>
                    </div>
                    
                    <div class="GroupPersonal">
                        <label for="password">Новый пароль</label>
                        <input type="password" maxlength="50" name="password_change" placeholder="">
                    </div>

                    <div class="GroupPersonal">
                        <label for="password">Повторите новый пароль</label>
                        <input type="password" maxlength="50" name="second_password_change" placeholder="">
                    </div>

                    <div class="GroupPersonalButton GroupBtn">
                        <button type="submit" class="PersonalBtn">Сохранить изменения</button>
                    </div>
                </form>
                
            </div>
        </section>
        </div>
    </div>
    <!-- <script src="scripts/ScriptAvatar.js"></script> -->
    <script src="scripts/ScriptNavUser.js"></script>
</body>
</html>