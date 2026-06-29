<div class="Logo">
    <img class="LogoImg" src="img/image3.png" alt="Логотип">
</div>
    <nav>
        <a href="index.php">Главная</a>
        <a href="#Property">Недвижимость</a>
        <a href="#Feedback">Обратная связь</a>
        <a href="#Footer">О нас</a>
    </nav>
<?php if (!isset($_SESSION['user_id'])): ?>
    <div class="Buttons">
        <a href="Registration.php" class="Buttonsbtn">Регистрация</a>
        <a href="LogIn.php" class="Buttonsbtn">Вход</a>
    </div>
<?php else: ?>
        <button></button>
        <div class="UserCabIndex">
            <div class="AvatarCab"></div>
            <div class="UserInfoCab">
                <p class="UserName"><?= htmlspecialchars($userInfo['surname'] . ' ' . $userInfo['name']) ?></p>
                <p class="UserRole">
                    <?php 
                        $role = $_SESSION['user_role'] ?? 'guest';
                        if ($role === 'admin') {
                            echo 'Администратор';
                        } elseif ($role === 'staff') {
                            echo 'Агент';
                        } else {
                            echo 'Клиент';
                        }
                    ?>
                </p>
            </div>
            <button class="BtnUserIndex"></button>
        </div>
        <div class="BlokUserCabIndex ">
            <a href="Cabinet.php">Личный кабинет</a>
            <a href="database_php/logout.php">Выход <img src="img/exit.png" alt=""></a>
        </div>
<?php endif; ?>