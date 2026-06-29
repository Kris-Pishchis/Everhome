<?php 
    include 'database_php/db.php';
    include 'database_php/sessionUser.php';

    $sqlAllClient = 'SELECT client.*, COUNT(DISTINCT home.id) as count_home_client,
    COUNT(DISTINCT deal.id) as count_deal_client
    FROM client
    LEFT JOIN home ON client.id = home.client_id
    LEFT JOIN deal ON client.id = deal.client_id
    GROUP BY client.id';
    $queryAllClient = $pdo->prepare($sqlAllClient);
    $queryAllClient->execute();
    $AllClient = $queryAllClient->fetchAll(PDO::FETCH_ASSOC);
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
                    <?php if (isset($_SESSION['reg_success'])): ?>
                        <div style="color: green; background: rgba(0,255,0,0.1); padding: 10px; margin-bottom: 15px; border-radius: 4px;">
                            <?= $_SESSION['reg_success']; unset($_SESSION['reg_success']); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['reg_error'])): ?>
                        <div style="color: red; background: rgba(255,0,0,0.1); padding: 10px; margin-bottom: 15px; border-radius: 4px;">
                            <?= $_SESSION['reg_error']; unset($_SESSION['reg_error']); ?>
                        </div>
                    <?php endif; ?>
                    <h1>Управление клиентами</h1>
                    <p>Выберите клиента</p>
                    <?php if (!empty($AllClient)): ?>
                    <div class="StaffList">
                        <?php foreach ($AllClient as $User): ?>
                        <div class="StaffCard">
                            <div class="StaffMainInfo">
                                <div class="StaffAvatar">
                                    <img src="img/testAvatar.jpg" alt="Иван Иванов">
                                </div>
                                <div class="StaffText">
                                    <div class="StaffName"><?= htmlspecialchars($User['surname'] . ' ' . $User['name']) ?></div>
                                </div>
                            </div>

                            <div class="StaffContacts">
                                <div class="StaffPhone"><?= htmlspecialchars($User['telephone']) ?></div>
                                <div class="StaffEmail"><?= htmlspecialchars($User['mail']) ?></div>
                            </div>

                            <div class="ClientStats">
                                <span class="DealsCount">Сделок: <b><?= htmlspecialchars($User['count_deal_client']) ?></b></span>
                                <span class="DealsCount">Собстенность: <b><?= htmlspecialchars($User['count_home_client']) ?></b></span>
                            </div>

                            <div class="StaffData">
                                <span class="StatusBadge active"><?= htmlspecialchars($User['date_last_visit'] ?? 'Пока не заходил(а)') ?></span>
                            </div>

                            <div class="StaffActions">
                                <form action="database_php/DeleteClient.php" method="POST" style="display: inline;" onsubmit="return confirm('Вы уверены, что хотите удалить этого клиента?');">
                                    <input type="hidden" name="id" value="<?= htmlspecialchars($User['id']) ?>">
                                    <button type="submit" class="EditStaffBtn">
                                        Удалить
                                    </button>
                                </form>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                        <p>Клиентов пока нет в базе данных.</p>
                    <?php endif; ?>
                </div>
                
            </section>
        </div>
    </div>
    <script src="scripts/ScriptNavUser.js"></script>
</body>
</html>