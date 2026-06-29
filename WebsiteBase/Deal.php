<?php 
    include 'database_php/db.php';
    include 'database_php/sessionUser.php';

    $sqlDeal = 'SELECT deal.*,
                       home.number_object as home_number,
                       home.square_object as home_square,
                       home.square_land as home_square_land,
                       home.count_floor as home_count_floor,
                       home.floor as home_floor,
                       home.count_room as home_room,
                       staff.surname as staff_name,
                       type_home.name as type_home_name,
                       street.name as street_name,
                       type_deal.name as type_deal_name,
                       status_deal.name as status_name,
                       GROUP_CONCAT(imge.link) as home_images_list
                FROM deal
                LEFT JOIN home ON deal.home_id = home.id
                LEFT JOIN imge ON home.id = imge.home_id
                LEFT JOIN type_home ON home.type_home_id = type_home.id
                LEFT JOIN type_deal ON deal.type_deal_id = type_deal.id
                LEFT JOIN status_deal ON deal.status_deal_id = status_deal.id
                LEFT JOIN staff ON deal.staff_id = staff.id
                LEFT JOIN street ON home.street_id = street.id
                WHERE deal.client_id = ?
                GROUP BY deal.id';
    $queryAllDeal = $pdo->prepare($sqlDeal);
    $queryAllDeal->execute([$_SESSION['user_id']]);
    $AllDeal = $queryAllDeal->fetchAll(PDO::FETCH_ASSOC);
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
    <link rel="stylesheet" href="styles/Vkadki.css">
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
                <h1>Ваши сделки</h1>
                <p>Для того чтоб появились сделки продайте что-нибудь или купите</p>
                <div class="FilterGroup">
                        <div class="FilterItem">
                            <input type="radio" name="status_filter" id="status_1" value="1" checked> 
                            <label for="status_1">Отправлена</label>
                        </div>
                        <div class="FilterItem">
                            <input type="radio" name="status_filter" id="status_2" value="2"> 
                            <label for="status_2">В обработке</label>
                        </div>

                        <div class="FilterItem">
                            <input type="radio" name="status_filter" id="status_3" value="6"> 
                            <label for="status_3">Одобрено</label>
                        </div>

                        <div class="FilterItem">
                            <input type="radio" name="status_filter" id="status_4" value="5"> 
                            <label for="status_4">Продано</label>
                        </div>

                        <div class="FilterItem">
                            <input type="radio" name="status_filter" id="status_5" value="4"> 
                            <label for="status_5">Отклонено</label>
                        </div>

                    </div>
                <?php if(!empty($AllDeal)): ?>
                <div class="CardsDeals">
                    <?php foreach($AllDeal as $Deal): ?>
                    <div class="CardDeal deal-card" data-status-id="<?= htmlspecialchars($Deal['status_deal_id']) ?>">
                        <div class="CardImageDeal">
                            <img src="img/imgsStatusDeal/<?= htmlspecialchars($Deal['status_name'])?>.png" alt="Статус">
                            <span><?= htmlspecialchars($Deal['status_name'])?></span>
                        </div>
                        <div class="CardContentDeal">
                            <div class="CardMainContentDeal">
                                <div class="CardTitAddDeal">
                                    <div class="CardTitle"><?= htmlspecialchars($Deal['type_home_name']) ?>, <?= htmlspecialchars($Deal['home_square']) ?> м²</div>
                                    <p class="CardAddress">ул. <?= htmlspecialchars($Deal['street_name'])?>, д. <?= htmlspecialchars($Deal['home_number']) ?></p>
                                </div>
                                <div class="CardDate">Дата: <?= htmlspecialchars($Deal['data'])?></div>
                                <div class="CardTypeAndPriceDeal">
                                    <span><?= htmlspecialchars($Deal['type_deal_name']) ?></span>
                                    <div class="CardPrice"><?= htmlspecialchars($Deal['sum'])?> ₽</div>
                                </div>
                            </div>
                            <div class="ContCardBtnDeal">
                                <button class="CardBtn edit-btn" type="button"
                                    data-iddeal="<?= htmlspecialchars($Deal['id'])?>"
                                    data-images="<?= htmlspecialchars($Deal['home_images_list'])?>"
                                    data-typehome="<?= htmlspecialchars($Deal['type_home_name'])?>"
                                    data-address="ул. <?= htmlspecialchars($Deal['street_name'])?>, номер <?= htmlspecialchars($Deal['home_number']) ?>"
                                    data-date="<?= htmlspecialchars($Deal['data'])?>"
                                    data-square="<?= htmlspecialchars($Deal['home_square'])?>"
                                    data-squareland="<?= htmlspecialchars($Deal['home_square_land'])?>"
                                    data-countfloor="<?= htmlspecialchars($Deal['home_count_floor']) ?>"
                                    data-floor="<?= htmlspecialchars($Deal['home_floor'])?>"
                                    data-room="<?=  htmlspecialchars($Deal['home_room'])?> "
                                    data-staff="<?=  htmlspecialchars($Deal['staff_name']?? 'Пока нет сотрудника')?>"
                                    data-type="<?= htmlspecialchars($Deal['type_deal_name']) ?>"
                                    data-status="<?= htmlspecialchars($Deal['status_name'])?>"
                                    data-price="<?= htmlspecialchars($Deal['sum'])?> ₽"
                                    data-client="<?= htmlspecialchars($Deal['client_name'] ?? 'Вы')?> "
                                    >
                                    Подробнее
                                    </button>
                            </div>
                            <?php if ((int)$Deal['status_deal_id'] === 4 || (int)$Deal['status_deal_id'] === 1): ?>
                                <form action="database_php/deleteDealClient.php" method="post" style="margin: 0;" onsubmit="return confirm('Удалить эту сделку?');">
                                    <input type="hidden" name="deal_id" value="<?= htmlspecialchars($Deal['id']) ?>">
                                    <button class="CardBtn" type="submit" style="background: #e74c3c; border-color: #e74c3c; color: #fff;">
                                        Удалить
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                    <p>У вас нет сделок</p>
                <?php endif; ?>
            </div>
        </section>
        </div>

        <div class="WindowCard" id="propertyModal">
            <div class="FullCard">
                <button class="CloseCardBtn" id="closeCardBtn">&times;</button>
                
                <div class="GroupImgesFull">
                    <div class="ImgesHomeSlider" id="imges_home_list">
                        <!-- Тут картинки недвижимости -->
                    </div>
                    <button class="prev">&#10094;</button>
                    <button class="next">&#10095;</button>
                </div>
                
                <div class="ContentFull">
                    
                    <span class="TypeContentFull" id="type_home">Жилая недвижимость</span>
                    <h2 class="TitleContentFull" id="address_home">Улица Ленина, д. 24</h2>
                    
                        <div class="DetailsContentFull">
                            <div class="DetailsItemContentFull">
                                <span class="DetailsItemLabel">Дата:</span>
                                <span class="DetailsItemValue" id="data_deal">01.01.2026</span>
                            </div>
                            
                            <div class="DetailsItemContentFull" id="block_square_home">
                                <span class="DetailsItemLabel">Площадь объекта:</span>
                                <span class="DetailsItemValue" id="square_home">64 м²</span>
                            </div>
                            
                            <div class="DetailsItemContentFull" id="block_square_land">
                                <span class="DetailsItemLabel">Площадь участка:</span>
                                <span class="DetailsItemValue" id="square_land">64 соток</span>
                            </div>
                            
                            <div class="DetailsItemContentFull" id="block_count_frool_home">
                                <span class="DetailsItemLabel">Количесвто этажей в доме:</span>
                                <span class="DetailsItemValue" id="count_frool_home">10 этажей</span>
                            </div>
                            
                            <div class="DetailsItemContentFull" id="block_frool_home">
                                <span class="DetailsItemLabel">Этаж:</span>
                                <span class="DetailsItemValue" id="frool_home">9 этаж</span>
                            </div>
                            
                            <div class="DetailsItemContentFull" id="block_room_home">
                                <span class="DetailsItemLabel">Количесвто квартир:</span>
                                <span class="DetailsItemValue" id="room_home">2</span>
                            </div>
                            
                            <div class="DetailsItemContentFull">
                                <span class="DetailsItemLabel">Сотрудник:</span>
                                <span class="DetailsItemValue" id="staff_deal">Вы</span>
                            </div>
                            <div class="DetailsItemContentFull">
                                <span class="DetailsItemLabel">Тип сделки:</span>
                                <span class="DetailsItemValue" id="type_deal">Продажа</span>
                            </div>
                            <div class="DetailsItemContentFull">
                                <span class="DetailsItemLabel">Статус:</span>
                                <span class="DetailsItemValue" id="status_deal">В обработке</span>
                            </div>
                            <div class="DetailsItemContentFull">
                                <span class="DetailsItemLabel">Общая сумма:</span>
                                <span class="DetailsItemValue" id="sum_deal">7 500 000</span>
                            </div>
                        </div>


                    <div class="ContentFullFooter">
                        <div class="FullFooterСlientInfo">
                            <span class="FullFooterСlientLabel">Клиент:</span>
                            <strong class="FullFooterСlientName" id="client_deal">Иванов И. И.</strong>
                        </div>
                        <form action="database_php/deleteDeal.php" method="POST" onsubmit="return confirm('Вы уверены, что хотите отменить и удалить эту заявку?');">
                            <input type="hidden" id="id_deal" name="deal_id" value="">
                            <button class="BuyBtn" id="cancel_deal_btn" type="submit">Отменить</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="scripts/ScriptFullCartDealCencel.js"></script>
    <script src="scripts/ScriptNavUser.js"></script>
    <script src="scripts/ScriptSlider.js"></script>
    <script src="scripts/ScriptFilter.js"></script>
</body>
</html>