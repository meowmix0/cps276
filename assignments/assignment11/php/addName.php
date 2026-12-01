<?php
require_once "../classes/Pdo_methods.php";

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

$name = trim($data['name']);
$nameArray = explode(" ", $name);
$name = $nameArray[1] . ", " . $nameArray[0];

$pdo = new PdoMethods();

$sql = "INSERT INTO names (name) VALUES (:name)";
$bindings = [
    [':name', $name, 'str']
];

$result = $pdo->otherBinded($sql, $bindings);

if($result === 'error'){
    $response = [
        "masterstatus" => "error",
        "msg" => "There was an error adding the name"
    ];
}
else{
    $response = [
        "masterstatus" => "success",
        "msg" => "Name added"
    ];
}

header('Content-Type: application/json');
echo json_encode($response);
?>