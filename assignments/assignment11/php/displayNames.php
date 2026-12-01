<?php
require_once "../classes/Pdo_methods.php";

$pdo = new PdoMethods();

$result = $pdo->selectNotBinded("SELECT name FROM names ORDER BY name ASC");

if($result === 'error'){
    $response = [
        "masterstatus" => "error",
        "msg" => "There was an error displaying the names"
    ];
}
else{
    $names = "";

    foreach($result as $row){
        $names .= "<p>" . $row['name'] . "</p>";
    }

    $response = [
        "masterstatus" => "success",
        "msg" => "",
        "names" => $names
    ];
}

header('Content-Type: application/json');
echo json_encode($response);
?>