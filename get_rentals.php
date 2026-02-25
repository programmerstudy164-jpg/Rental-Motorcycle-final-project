<?php
include 'Includes/db.php';

$shops = [
    "Ozamiz City - MotoGo" => [8.155384, 123.842938],
    "Dipolog City - MotoGo" => [8.585311, 123.340103]
];

$stmt = $conn->query("
    SELECT r.rental_id, r.pickup_location, r.return_location, 
           u.fname, u.lname, m.Vehicle, m.image
    FROM rentals r
    JOIN user u ON r.user_id = u.user_id
    JOIN motorcycle m ON r.id_moto = m.id_moto
    WHERE r.pickup_location IS NOT NULL
");

$rentals = $stmt->fetch_all(MYSQLI_ASSOC);

$data = [
    "shops" => [],
    "users" => []
];

// Static shop pins
foreach($shops as $name => $coords){
    $data['shops'][] = [
        "name" => $name,
        "coords" => $coords
    ];
}

// Users
foreach($rentals as $r){
    $pickup = $r['pickup_location'];
    $return = $r['return_location'];

    if(isset($shops[$pickup]) && isset($shops[$return])){
       $data['users'][] = [
    "rental_id" => $r['rental_id'],
    "user_name" => $r['fname'].' '.$r['lname'],
    "motor" => $r['Vehicle'],
    "motor_image" => $r['image'],  // <-- add this
    "pickup_coords" => $shops[$pickup],
    "return_coords" => $shops[$return]
];

    }
}

header('Content-Type: application/json');
echo json_encode($data);
