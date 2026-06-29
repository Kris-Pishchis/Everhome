<?php
    $current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="UserCab">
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
</div>
<nav class="NavList">
    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'client'): ?>
        <a href="PersonalInfo.php" 
            class= " NavLink <?php echo ($current_page == 'PersonalInfo.php') ? 'active' : ''; ?>" >
            Ваши данные
        </a>

        <a href="Property.php" 
            class= "NavLink <?php echo ($current_page == 'Property.php') ? 'active' : ''; ?>">
            Собственность
        </a>
        <a href="Deal.php" 
            class= "NavLink <?php echo ($current_page == 'Deal.php') ? 'active' : ''; ?>">
            Ваши сделки
        </a>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'staff'): ?>
        <a href="DealStaffAll.php"
            class= "NavLink <?php echo ($current_page == 'DealStaffAll.php') ? 'active' : ''; ?>">
            Все сделки 
        </a>
        <a href="DealStaff.php" 
            class= "NavLink <?php echo ($current_page == 'DealStaff.php') ? 'active' : ''; ?>">
            Ваши сделки
        </a>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin'): ?>
        <a href="DealAdminAll.php"
            class= "NavLink <?php echo ($current_page == 'DealAdminAll.php') ? 'active' : ''; ?>">
            Все сделки
        </a>
        <a href="Staff.php" 
            class= "NavLink <?php echo ($current_page == 'Staff.php') ? 'active' : ''; ?>">
            Сотрудники
        </a>
        <a href="Clients.php" 
            class= "NavLink <?php echo ($current_page == 'Clients.php') ? 'active' : ''; ?>">
            Клиенты
        </a>
    <?php endif; ?>
</nav>