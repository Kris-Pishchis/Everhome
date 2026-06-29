<?php
include 'db.php';

$homeId = isset($_GET['home_id']) ? (int)$_GET['home_id'] : 0;

if ($homeId > 0) {
    $sql = 'SELECT deal.*, client.surname as client_name, 
            status_deal.name as status_name 
            FROM deal
            LEFT JOIN client ON deal.client_id = client.id
            LEFT JOIN status_deal ON deal.status_deal_id = status_deal.id
            WHERE deal.home_id = ? AND deal.type_deal_id = 2';
            
    $query = $pdo->prepare($sql);
    $query->execute([$homeId]);
    $requests = $query->fetchAll(PDO::FETCH_ASSOC);

    header('Content-Type: application/json');
    echo json_encode($requests);
    exit();
}
echo json_encode([]);
