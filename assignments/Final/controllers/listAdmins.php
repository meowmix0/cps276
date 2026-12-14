<?php
require_once __DIR__ . '/../classes/Pdo_methods.php';
header('Content-Type: application/json');
$pdo = new PdoMethods();
$rows = $pdo->selectNotBinded('SELECT id, fname, lname, email, status FROM admins ORDER BY id');
if ($rows === 'error') { echo json_encode(['error'=>true,'message'=>'Database error']); exit; }
$records = [];
foreach ($rows as $row) { $records[] = ['id'=>$row['id'], 'first_name'=>$row['fname'], 'last_name'=>$row['lname'], 'email'=>$row['email'], 'status'=>$row['status']]; }
echo json_encode(['error'=>false,'records'=>$records]);
