<?php 
    include 'database_php/db.php';
    include 'database_php/sessionUser.php';
    $currentUserId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;


    $sqlAllDeal = 'SELECT deal.*,
    type_home.name as type_home_name,
    home.number_object as home_number,
    home.square_object as home_square,
    home.square_land as home_square_land,
    home.count_floor as home_floor,
    home.floor as home_floor,
    home.count_room as home_room,
    home.discription as home_discription,
    street.name as street_name,
    client.surname as client_name,
    client.telephone as client_telephone,
    MIN(imge.link) as imge_link,
    GROUP_CONCAT(imge.link) as home_images_list
    FROM deal
    LEFT JOIN home ON deal.home_id = home.id
    LEFT JOIN type_home ON home.type_home_id = type_home.id
    LEFT JOIN imge ON home.id = imge.home_id
    LEFT JOIN client ON client.id = deal.client_id
    LEFT JOIN street ON home.street_id = street.id
    WHERE status_deal_id = 6 AND type_deal_id = 1
    AND deal.home_id NOT IN (
                  SELECT deal.home_id 
                  FROM deal 
                  WHERE deal.client_id = ?
                    AND deal.type_deal_id = 2 
                    AND deal.status_deal_id != 4
              )
    GROUP BY deal.id';
    $queryAllDeal= $pdo->prepare($sqlAllDeal);
    $queryAllDeal->execute([$currentUserId]);
    $AllDeal = $queryAllDeal->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/FullCardStyle.css">
    <link rel="stylesheet" href="styles/StyleForm.css">
    <link rel="stylesheet" href="styles/styleCab.css">
    <link rel="stylesheet" href="styles/FooterStyle.css">
    <title>Everhome Realty</title>
</head>
<body>
    <div class="hero">
        <header>
            <?php include 'FragmentPage/header.php' ?>
        </header>

        <div class="Find">
            <div class="FindMain">
                <h1>Найдите недвижимость и получите помещение своей мечты</h1>
                <p>Мы - агентство недвижимости, которое поможет вам найти лучшее жилье, о котором вы мечтаете, давайте обсудим дом вашей мечты?</p>
            </div>
        </div>
    </div>

    <main>
        <h2 id="Property" >Недвижимость</h2>
        <?php if (isset($_SESSION['deal_error'])): ?>
            <div style="color: #721c24; background-color: #f8d7da; border: 1px solid #f5c6cb; padding: 12px; margin: 15px 0; border-radius: 4px; font-family: sans-serif; text-align: center;">
                <?= $_SESSION['deal_error']; unset($_SESSION['deal_error']); ?>
            </div>
        <?php endif; ?>
        <section class="CardHome">
            <?php if(!empty($AllDeal)): ?>
            <?php foreach($AllDeal as $Deal):?>
            <div class="Card">
                <div class="LogoHome">
                    <img src="<?= htmlspecialchars($Deal['imge_link'] ?? 'img/287106.jpg') ?>" alt="Недвижимость">
                </div>
                <div class="CardContent">
                    <h3><?= htmlspecialchars($Deal['type_home_name']) ?>, <?= htmlspecialchars($Deal['home_square']) ?> м²</h3>
                    <p class="price"><?= htmlspecialchars($Deal['sum'])?> ₽</p>
                    <p class="address">ул. <?= htmlspecialchars($Deal['street_name'])?>, д. <?= htmlspecialchars($Deal['home_number']) ?></p>
                    <button class="btn" type="button"
                        
                        data-images="<?= htmlspecialchars($Deal['home_images_list'])?>"
                        data-iddeal="<?= htmlspecialchars($Deal['id']) ?>"
                        data-typehome="<?= htmlspecialchars($Deal['type_home_name'])?>"
                        data-address="ул. <?= htmlspecialchars($Deal['street_name'])?>, д. <?= htmlspecialchars($Deal['home_number']) ?>"
                        data-date="<?= htmlspecialchars($Deal['data'])?>"
                        data-square="<?= htmlspecialchars($Deal['home_square'])?>"
                        data-squareland="<?= htmlspecialchars($Deal['home_square_land'])?>"
                        data-countfloor="<?= htmlspecialchars($Deal['home_count_floor']) ?>"
                        data-floor="<?= htmlspecialchars($Deal['home_floor'])?>"
                        data-room="<?=  htmlspecialchars($Deal['home_room'])?> "
                        data-discrip="<?= htmlspecialchars($Deal['home_discription']) ?>"
                        data-price="<?= htmlspecialchars($Deal['sum'])?> ₽"
                        data-client="<?= htmlspecialchars($Deal['client_name'])?>"
                        data-telephone ="<?= htmlspecialchars($Deal['client_telephone']) ?>"
                    >Подробнее
                    </button>
                </div>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
                <p>Пока нет предложений</p>
            <?php endif; ?>
        </section>
        <a class="MainBtn" href="Servies.php">Загрузить еще</a>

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
                                <span class="DetailsItemLabel">Цена:</span>
                                <span class="DetailsItemValue" id="sum_deal">7 500 000</span>
                            </div>
                            <div class="DetailsItemContentFull">
                            <span class="DetailsItemLabel">Описание:</span>
                            <p class="DetailsItemValue" id="discrip_home">Описание</p>
                        </div>
                    


                    <div class="ContentFullFooter">
                        <div class="FullFooterСlientInfo">
                            <span class="FullFooterСlientLabel">Владелец:</span>
                            <span class="FullFooterСlientName" id="client_deal">Иванов И. И.</span>
                            <span class="FullFooterСlientTelephon" id="client_telephone_deal">телефон</span>
                        </div>
                        
                        <form action="database_php/purchaseAddDeal.php" method="post">
                            <input type="hidden" id="id_deal" name="deal_id" value="">
                            <?php if (isset($_SESSION['user_id']) && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'client'): ?> 
                            <button class="BuyBtn" type="submit">Купить</button>
                            <?php else: ?>
                                <?php if (!isset($_SESSION['user_id'])): ?>
                                    <a href="LogIn.php" class="BuyBtn" style="text-align: center; text-decoration: none; line-height: 40px;">
                                        Войти для покупки
                                    </a>
                                <?php else: ?>
                                    <button class="BuyBtn" style="background: #95a5a6; cursor: not-allowed;" disabled>
                                        Только для клиентов
                                    </button>
                                <?php endif; ?>
                            <?php endif; ?>
                        </form>
                        
                    </div>
                </div>
            </div>
        </div>

    </main>
    <div class="MainFooter" id="Feedback">
        <div class="FirstFooter">
            <h2 class="HeadFooter">Обратная связь</h2>
            <div class="FooterImage">
                <img src="img/unsplash_RFDP7_80v5A.png" alt="Building">
            </div>
        </div>

        <div class="SecondFooter">
            <form class="ContactForm" id="contactForm">
                <div class="GroupForm">
                    <input type="text" id="name" placeholder="Имя" required>
                </div>
                <div class="GroupForm">
                    <input type="email" id="email" placeholder="Почта" required>
                </div>
                <div class="GroupForm">
                    <textarea id="message" placeholder="Текст сообщения" rows="4" required></textarea>
                </div>
                <button type="submit" class="FooterBtn">Отправить</button>
            </form>
            <p class="FooterText">
                Какая-то чушь
            </p>
        </div>
    </div>
    <footer class="site-footer" id="Footer">
       <?php include 'FragmentPage/footer.php'; ?>
    </footer>

    <script src="scripts/FullCardScript.js"></script>
    <script src="scripts/ScriptNavUser.js"></script>
    <script src="scripts/ScriptSlider.js"></script>
</body>
</html>
