<?php
require_once __DIR__ . '/../classes/Pdo_methods.php';
header('Content-Type: application/json');
$pdo = new PdoMethods();
$rows = $pdo->selectNotBinded('SELECT id, fname, lname, address, city, state, zip, phone, email FROM contacts ORDER BY id');
if ($rows === 'error') { echo json_encode(['error'=>true,'message'=>'Database error']); exit; }
$records = [];
foreach ($rows as $row) { $records[] = ['id'=>$row['id'], 'first_name'=>$row['fname'], 'last_name'=>$row['lname'], 'address'=>$row['address'], 'city'=>$row['city'], 'state'=>$row['state'], 'zip_code'=>$row['zip'], 'phone'=>$row['phone'], 'email'=>$row['email']]; }
echo json_encode(['error'=>false,'records'=>$records]);
