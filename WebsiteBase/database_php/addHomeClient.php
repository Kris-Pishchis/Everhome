<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start(); 
    }
    include 'db.php';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        if (!isset($_SESSION['user_id'])) {
            $_SESSION['home_error'] = 'Вы должны быть авторизованы, чтобы добавить недвижимость!';
            header('Location: ../LogIn.php');
            exit();
        }

        $client = (int)$_SESSION['user_id'];
        $typeHome = !empty($_POST['type_home_list']) ? (int)$_POST['type_home_list'] : null;
        $streetHome = !empty($_POST['street_list']) ? (int)$_POST['street_list'] : null;
        $numberHome = !empty($_POST['numder_home_client']) ? (int)$_POST['numder_home_client'] : null;

        $squareHome = (!empty($_POST['square_home_client']) && $_POST['square_home_client'] !== '') ? (float)$_POST['square_home_client'] : null;
        $squareLand = (!empty($_POST['square_land_client']) && $_POST['square_land_client'] !== '') ? (float)$_POST['square_land_client'] : null;

        $countFloorHome = !empty($_POST['count_floor_home_client']) ? (int)$_POST['count_floor_home_client'] : null;
        $floorHome = !empty($_POST['floor_home_client']) ? (int)$_POST['floor_home_client'] : null;
        $countRoomHome = !empty($_POST['count_room_home_client']) ? (int)$_POST['count_room_home_client'] : null;

        $discriptionHome = trim($_POST['discription_home_client'] ?? '');

        $sqlAddHome = 'INSERT INTO home(number_object, street_id, type_home_id, client_id, square_object, count_room, discription, count_floor, square_land, floor) VALUES (?,?,?,?,?,?,?,?,?,?)';
        $quereAddHome = $pdo->prepare($sqlAddHome);
        $quereAddHome->execute([$numberHome, $streetHome, $typeHome, $client, $squareHome, $countRoomHome, $discriptionHome, $countFloorHome, $squareLand, $floorHome]);

        $newHomeId = $pdo->lastInsertId();

        if (!empty($_FILES['avatar']['name'][0])) {
            $uploadDir = '../uploads/';

            foreach ($_FILES['avatar']['name'] as $index => $name) {
                if ($_FILES['avatar']['error'][$index] === UPLOAD_ERR_OK) {
                    $tmpName = $_FILES['avatar']['tmp_name'][$index];
                    
                    $extension = pathinfo($name, PATHINFO_EXTENSION);
                    $newFileName = uniqid('home_' . $newHomeId . '_', true) . '.' . $extension;
                    $destination = $uploadDir . $newFileName;

                    if (move_uploaded_file($tmpName, $destination)) {
                        $dbLink = 'uploads/' . $newFileName;

                        $sqlImg = 'INSERT INTO imge (link, home_id) VALUES (?, ?)';
                        $queryImg = $pdo->prepare($sqlImg);
                        $queryImg->execute([$dbLink, $newHomeId]);
                    }
                }
            }
        }

        $_SESSION['addhome_success'] = 'Собственность добавлена!';
        header('Location: ../Property.php');
        exit();
    }
?>
