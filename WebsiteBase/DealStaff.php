<?php 
    include 'database_php/db.php';
    include 'database_php/sessionUser.php';

    $sqlDeal = 'SELECT deal.*,
                       home.number_object as home_number,
                       home.square_object as home_square,
                       home.square_land as home_square_land,
                       home.count_floor as home_floor,
                       home.floor as home_floor,
                       home.count_room as home_room,
                       staff.surname as staff_name,
                       type_home.name as type_home_name,
                       street.name as street_name,
                       type_deal.name as type_deal_name,
                       status_deal.name as status_name,
                       client.surname as client_name,
                       GROUP_CONCAT(imge.link) as home_images_list
                FROM deal
                LEFT JOIN home ON deal.home_id = home.id
                LEFT JOIN imge ON home.id = imge.home_id
                LEFT JOIN type_home ON home.type_home_id = type_home.id
                LEFT JOIN type_deal ON deal.type_deal_id = type_deal.id
                LEFT JOIN status_deal ON deal.status_deal_id = status_deal.id
                LEFT JOIN staff ON deal.staff_id = staff.id
                LEFT JOIN street ON home.street_id = street.id
                LEFT JOIN client ON client.id = deal.client_id
                WHERE deal.staff_id = ? AND deal.type_deal_id = 1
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
    <style>
        .hidden-property-block {
            display: none !important;
        }
    </style>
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
                    <p>Сделки которые вы видете</p>
                    <div class="FilterGroup">
                        <div class="FilterItem">
                            <input type="radio" name="status_filter" id="status_1" value="2" checked> 
                            <label for="status_1">В обработке</label>
                        </div>

                        <div class="FilterItem">
                            <input type="radio" name="status_filter" id="status_2" value="6"> 
                            <label for="status_2">Одобрено</label>
                        </div>

                        <div class="FilterItem">
                            <input type="radio" name="status_filter" id="status_3" value="5"> 
                            <label for="status_3">Продано</label>
                        </div>

                        <div class="FilterItem">
                            <input type="radio" name="status_filter" id="status_4" value="4"> 
                            <label for="status_4">Отклонено</label>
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
                                    data-idhome =<?= htmlspecialchars($Deal['home_id']) ?>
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
                                    <?php if ((int)$Deal['status_deal_id'] === 2): ?>
                                        <button class="CardBtn СancelDeal" type="button" data-deal-id="<?= $Deal['id'] ?>">Отклонить</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    </div>
                    <?php else: ?>
                        <p>У вас сделок</p>
                    <?php endif; ?>
                </div>
            </section>
        </div>
        <div class="WindowCardDealStaff" id="propertyModal">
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
                    <form action="database_php/setStatusDeal.php" method="post">
                        <input type="hidden" id="id_deal" name="deal_id" value="">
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
                            <button class="BuyBtn" name="action" id="cancel_deal_btn" value="approve" type="submit">Подтвердить</button>
    
                        </div>
                    </form>

                </div>
            </div>
            <div class="FullCard" >
                <div class="ContentFull">
                   <h2 class="TitleContentFull">Завки на покупку</h2>
                    
                   <div class="DetailsContentFull">
                       <div class="DetailsItemContentFullPurchase" id="buyers_requests_list">
                           <!-- Здесь будет завки добовляться -->
                       </div>
                   </div>
               </div>
            </div>
        </div>
    </div>
    <script src="scripts/ScriptCancelDealStaff.js"></script>
    <script src="scripts/ScriptFullCartDealStaff.js"></script>
    <script src="scripts/ScriptNavUser.js"></script>
    <script src="scripts/ScriptSlider.js"></script>
    <script src="scripts/ScriptFilter.js"></script>
</body>
</html>