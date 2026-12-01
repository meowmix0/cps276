<?php
require_once "../classes/Pdo_methods.php";

$pdo = new PdoMethods();

$result = $pdo->otherNotBinded("TRUNCATE TABLE names");

if($result === 'error'){
    $response = [
        "masterstatus" => "error",
        "msg" => "There was an error clearing the names"
    ];
}
else{
    $response = [
        "masterstatus" => "success",
        "msg" => "Names cleared"
    ];
}

header('Content-Type: application/json');
echo json_encode($response);
?>