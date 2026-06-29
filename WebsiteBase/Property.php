<?php 
    include 'database_php/db.php';
    include 'database_php/sessionUser.php';

    $sqlStreet = 'SELECT * FROM street';
    $queryAllStreet = $pdo->prepare($sqlStreet);
    $queryAllStreet->execute();
    $AllStreet = $queryAllStreet->fetchAll(PDO::FETCH_ASSOC);

    $sqlTypeHome = 'SELECT * FROM type_home';
    $queryAllType = $pdo->prepare($sqlTypeHome);
    $queryAllType->execute();
    $AllType = $queryAllType->fetchAll(PDO::FETCH_ASSOC);

    $sqlHome = 'SELECT home.*, type_home.name as type_name,
                street.name as street_name,
                MIN(imge.link) as imge_link,
                COUNT(deal.id) as active_deals_count
                FROM home
                LEFT JOIN type_home ON home.type_home_id = type_home.id
                LEFT JOIN street ON home.street_id = street.id
                LEFT JOIN imge ON home.id = imge.home_id
                LEFT JOIN deal ON home.id = deal.home_id 
                WHERE home.client_id = ?
                GROUP BY home.id';
    $queryAllHome = $pdo->prepare($sqlHome);
    $queryAllHome->execute([$_SESSION['user_id']]);
    $AllHome = $queryAllHome->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Everhome Realty</title>
    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/styleCab.css">
    <link rel="stylesheet" href="styles/ShopDealPropStyle.css">
    <link rel="stylesheet" href="styles/FullCardStyle.css">
    <link rel="stylesheet" href="styles/StyleForm.css">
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
                <?php if (isset($_SESSION['home_error'])): ?>
                    <div style="color: #1c721c; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 10px; margin-bottom: 15px; border-radius: 4px; text-align: center;">
                        <?php 
                            echo $_SESSION['home_error'];
                            unset($_SESSION['home_error']); 
                        ?>
                    </div>
                <?php endif; ?>
                <div class="ContentCard">
                    <h1>Ваша собственность</h1>
                    <button class="AddBtn btn" type="button">+ Добавить собственность</button>
                    <?php if(!empty($AllHome)): ?>
                    <div class="CartsShop">
                        <?php foreach($AllHome as $Home):  ?>
                        <div class="ProdCardShope">
                            <div class="CardImage">
                                <img src="<?= htmlspecialchars($Home['imge_link'] ?? 'img/287106.jpg') ?>" alt="Недвижимость">
                            </div>
                            <div class="CardContentShope">
                                <div class="CardMainContentShope">
                                    <div class="CardTitle"><?= htmlspecialchars($Home['type_name'])?>, <?=htmlspecialchars($Home['square_object'])?> м²</div>
                                    <div class="CardAddress">ул. <?= htmlspecialchars($Home['street_name']) ?>, д. <?= htmlspecialchars($Home['number_object']) ?></div>
                                </div>
                                <div class="ContCardBtnProperty">
                                    <?php
                                    if ((int)$Home['active_deals_count'] === 0): 
                                    ?>
                                    <form action="database_php/deleteHome.php" method="POST" style="display: inline;" onsubmit="return confirm('Вы уверены, что хотите удалить этот объект?');">
                                        <input type="hidden" name="home_id" value="<?= htmlspecialchars($Home['id']) ?>">
                                        <button class="CardBtn Delete" type="submit">Удалить</button>
                                    </form>
                                    <button class="CardBtn SellBtnProperty" type="button" onclick="openWindowDealBegin()" data-home-id="<?= $Home['id'] ?>">Продать</button>
                                    <?php else: ?>
                                        <span class="DealLockedStatus" style="color: #e67e22; font-size: 14px; font-weight: 500;">
                                            🔒 Объект участвует в сделке
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <?php else:?>
                        <p>У вас пока нет собственности, добавте ее</p>
                    <?php endif; ?>
                </div>
            </section>
        </div>
        <div class="WindowCard" id="propertyModal">
            <div class="FullCardProp">
                <button class="CloseCardBtn" id="closeCardBtn">&times;</button>
                <form action="database_php/addHomeClient.php" enctype="multipart/form-data" method="post">
                    <div class="GroupImgesFullProp">
                        <div class="AvatarDiv" id="imagesContainer">
                            <!-- Здесь типо будет список картинок -->
                        </div>
                        <label for="avatar" class="PersonalBtn">Выбрать файл</label>
                        <input type="file" id="avatar" name="avatar[]" accept="image/*" multiple>
                    </div>
                    
                    <div class="ContentFullProp">
                        <div class="ItemContentFullProp">
                            <label for="">Тип недвижимости</label>
                            <?php if(!empty($AllType)): ?>
                            <select id="typeProp" name="type_home_list">
                                <?php foreach ($AllType as $Type): ?>
                                <option value="<?= htmlspecialchars($Type['id']) ?>"><?= htmlspecialchars($Type['name'])?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php else: ?>
                                <p>В бд нет типов недвмжимости</p>
                            <?php endif; ?>    
                        </div>
                        <div class="ItemContentFullProp">
                            <label for="">Улица</label>
                            <?php if(!empty($AllStreet)):?>
                            <select id="street" name="street_list">
                                <?php foreach($AllStreet as $Street): ?>
                                <option value="<?= htmlspecialchars($Street['id']) ?>"><?= htmlspecialchars($Street['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <?php else:?>
                                <p>Улиц в бд нет</p>
                            <?php endif;?>

                        </div>
                        
                        <div class="DetailsContentFullProp">
                            <div class="DetailsItemContentFull">
                                <input id="numberObjectInput" type="number" min="1" max="4294967295" step="1" name="numder_home_client" placeholder="Номер объекта" >
                            </div>
                            <div class="DetailsItemContentFull squareObject">
                                <input id="squareObjectInput" type="number" min="0" max="99999999.99" step="0.01" name="square_home_client" placeholder="Площадь объекта" >
                            </div>
                            <div class="DetailsItemContentFull squareland">
                                <input id="squarelandInput" type="number" min="0" max="99999999.99" step="0.01" name="square_land_client" placeholder="Площадь участка, сотки" >
                            </div>
                            <div class="DetailsItemContentFull countFloor">
                                <input id="countFloorInput" type="number" min="1" max="4294967295" step="1" name="count_floor_home_client" placeholder="Количесвто этажей" >
                            </div>
                            <div class="DetailsItemContentFull floor">
                                <input id="floorInput" type="number" min="1" max="4294967295" step="1" name="floor_home_client"  placeholder="Этаж" >
                            </div>
                            <div class="DetailsItemContentFull countRoom">
                                <input id="countRoomInput" type="number" min="1" max="4294967295" step="1" name="count_room_home_client" placeholder="Количесвто комнат" >
                            </div>
                            <div class="DetailsItemContentFull">
                                <textarea name="discription_home_client" maxlength="255" placeholder="Описание" rows="4" require></textarea>
                            </div>
                        </div>
    
                        <div class="ContentFullFooter">
                            <button class="BuyBtn" type="submit">Сохранить</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="WindowDealBegin" id="dealModalBegin">
            <div class="FullCardProp">
                <button class="CloseWindowBeginDealBtn" id="closeCardBtn">&times;</button>
                <form action="database_php/beginAddDealClient.php" method="post">
                    <div class="ContentWindowBeginDeal">
                        <input type="hidden" name="home_id" id="modalHomeId" value="">
                        <label for="">Введите сумму вашего объекта на продажу</label>
                        <input type="number" min="0" max="99999999.99" step="0.01" name="sum_property_client" placeholder="Сумма">
                    </div>
                    <div class="ContentFullFooter">
                        <button class="SellPropertyClientaDeal" type="submit" >Продать</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <script src="scripts/OpenCard.js"></script>
    <script src="scripts/ScriptImgesProp.js"></script>
    <script src="scripts/ScriptNavUser.js"></script>
    <script src="scripts/ScriptFormAddHome.js"></script>

</body>
</html>