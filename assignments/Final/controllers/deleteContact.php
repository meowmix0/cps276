<?php
require_once __DIR__ . '/../classes/Pdo_methods.php';
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['error'=>true,'message'=>'Invalid request']); exit; }
$data = json_decode(file_get_contents('php://input'),true);
if (!is_array($data)) { echo json_encode(['error'=>true,'message'=>'Invalid data']); exit; }
$id = (int)($data['id'] ?? 0);
if ($id < 1) { echo json_encode(['error'=>true,'message'=>'Invalid ID']); exit; }
$pdo = new PdoMethods();
$result = $pdo->otherBinded('DELETE FROM contacts WHERE id=:id', [[':id',$id,'int']]);
if ($result === 'error') { echo json_encode(['error'=>true,'message'=>'Database error']); exit; }
echo json_encode(['error'=>false,'message'=>'Contact deleted successfully']);
