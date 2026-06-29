<?php 
    include 'database_php/db.php';
    include 'database_php/sessionUser.php';

    $sqlAllStaff = 'SELECT staff.*, role_staff.name AS role_name,
        COUNT(deal.id) as count_deal_staff
        FROM staff 
        LEFT JOIN role_staff ON staff.role_id = role_staff.id
        LEFT JOIN deal ON staff.id = deal.staff_id
        WHERE staff.id != ?
        GROUP BY staff.id';
    $queryAllStaff = $pdo->prepare($sqlAllStaff);
    $queryAllStaff->execute([$_SESSION['user_id']]);
    $AllStaff = $queryAllStaff->fetchAll(PDO::FETCH_ASSOC);

    $sqlAllRoleStff = 'SELECT * FROM role_staff';
    $queryAllRole = $pdo->prepare($sqlAllRoleStff);
    $queryAllRole->execute();
    $AllRole = $queryAllRole->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Everhome Realty</title>
    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/styleCab.css">
    <link rel="stylesheet" href="styles/StaffStyle.css">
    <link rel="stylesheet" href="styles/FullCardStyle.css">
    <link rel="stylesheet" href="styles/StyleForm.css">
    <link rel="stylesheet" href="styles/ShopDealPropStyle.css">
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

            <section class="MainContentCab">
                <div class="ContentCard">
                    <h1>Управление сотрудниками</h1>
                    <button class="AddStaffBtn" type="button">+ Добавить сотрудника</button>
                    <?php if (!empty($AllStaff)): ?>
                    <div class="StaffList">
                        <?php foreach ($AllStaff as $Staff): ?>
                        <div class="StaffCard">
                            <div class="StaffMainInfo">
                                <div class="StaffAvatar">
                                    <img src="img/testAvatar.jpg" alt="Иван Иванов">
                                </div>
                                <div class="StaffText">
                                    <div class="StaffName"><?= htmlspecialchars($Staff['surname'] . ' ' . $Staff['name']) ?></div>
                                    <div class="StaffRole"><?= htmlspecialchars($Staff['role_name'] ?? 'Роль не указана') ?></div>
                                </div>
                            </div>

                            <div class="StaffContacts">
                                <div class="StaffPhone"><?= htmlspecialchars($Staff['telephone']) ?></div>
                                <div class="StaffEmail"><?= htmlspecialchars($Staff['mail']) ?></div>
                            </div>

                            <div class="StaffStats">
                                <span class="DealsCount">Сделок в работе: <b><?= htmlspecialchars($Staff['count_deal_staff']) ?></b></span>
                            </div>

                            <div class="StaffData">
                                <span class="StatusBadge active"><?= htmlspecialchars($Staff['date_last_visit']?? 'Пока не заходил(а)') ?></span>
                            </div>

                            <div class="StaffActions">
                                <button class="EditStaffBtn edit-btn" type="button"
                                    data-id="<?= htmlspecialchars($Staff['id'])?>" 
                                    data-firstname="<?= htmlspecialchars($Staff['surname']) ?>" 
                                    data-name="<?= htmlspecialchars($Staff['name']) ?>"
                                    data-fath="<?= htmlspecialchars($Staff['patronymic']) ?>"
                                    data-mail="<?= htmlspecialchars($Staff['mail']) ?>"
                                    data-tele="<?= htmlspecialchars($Staff['telephone']) ?>"
                                    data-comm="<?= htmlspecialchars($Staff['commission_percentage']) ?>"
                                    data-login="<?= htmlspecialchars($Staff['login']) ?>"
                                    data-role="<?= htmlspecialchars($Staff['role_id'])?>">
                                    Изменить
                                </button>
                                <form action="database_php/DeleteStaff.php" method="POST" style="display: inline;" onsubmit="return confirm('Вы уверены, что хотите удалить этого сотрудника?');">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($Staff['id']) ?>">
                                    <button type="submit" class="EditStaffBtn">
                                        Удалить
                                    </button>
                                </form>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                        <p>Сотрудников пока нет в базе данных.</p>
                    <?php endif; ?>
                </div>
                
            </section>
        </div>
        <div class="WindowCard" id="propertyModal">
            <div class="FullCardProp">
                <button class="CloseCardBtn" id="closeCardBtn">&times;</button>
                <form action="database_php/regStaff.php" enctype="multipart/form-data" method="POST">
                    <div class="ContentFullProp">
                        <input type="hidden" id="StaffId" name="id_staff" value="">
                        <div class="DetailsItemContentFull">
                            <?php if(!empty(AllRole)):?>
                            <select name="role_list" id="StaffRole" class="RoleSelect">
                                <?php foreach ($AllRole as $Role): ?>
                                <option value="<?= htmlspecialchars($Role['id']) ?>"><?= htmlspecialchars($Role['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php else: ?>
                                <p>Ролей пока нет в базе данных.</p>
                            <?php endif; ?>
                        </div>
                        <div class="DetailsItemContentFull">
                            <input type="text" id="StaffFistName" name="fist_name_staff" placeholder="Фамилия" required>
                        </div>
                        <div class="DetailsItemContentFull">
                            <input type="text" id="StaffName" name="name_staff" placeholder="Имя" required>
                        </div>
                        <div class="DetailsItemContentFull">
                            <input type="text" id="StaffFatherName" name="father_name_staff" placeholder="Отчество" required>
                        </div>
                        <div class="DetailsItemContentFull">
                            <input type="email" id="StaffMail" name="mail_staff" placeholder="Почта">
                        </div>
                        <div class="DetailsItemContentFull">
                            <input type="tel" pattern="\+7\s?[\(]?\d{3}[\)]?\s?\d{3}[-]?\d{2}[-]?\d{2}" maxlength="18" placeholder="+7 (XXX) XXX-XX-XX" id="StaffTelephone" name="telephone_staff" placeholder="Телефон">
                        </div>
                        <div class="DetailsItemContentFull">
                            <input type="number" min="0" max="100" step="0.1" id="StaffCommisoion" name="commisoion_staff" placeholder="Коммесионный процент">
                        </div>
                        <div class="DetailsItemContentFull">
                            <input type="text" maxlength="30" id="StaffLogin" name="login_staff" placeholder="Логин" required>
                        </div>
                        <div class="DetailsItemContentFull">
                            <input type="password" minlength="4" maxlength="64" id="StaffPassword" name="pass_staff" placeholder="Пароль" required>
                        </div>
    
                        <div class="ContentFullFooter">
                            <button class="BuyBtn" type="submit">Сохранить</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
    <script src="scripts/ScriptAddAndChenge.js"></script>
    <script src="scripts/ScriptNavUser.js"></script>
</body>
</html>