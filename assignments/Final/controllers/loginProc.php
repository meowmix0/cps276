<?php
require_once __DIR__ . '/../classes/Pdo_methods.php';
require_once __DIR__ . '/../includes/security.php';
header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['error'=>true,'message'=>'Invalid request']); exit; }
$data = json_decode(file_get_contents('php://input'),true);
$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';
$pdo = new PdoMethods();
$rows = $pdo->selectBinded('SELECT id,fname,lname,password,status FROM admins WHERE email=:email', [[':email',$email,'str']]);
if ($rows === 'error' || count($rows) !== 1 || !password_verify($password,$rows[0]['password'])) { echo json_encode(['error'=>true,'message'=>'Invalid email or password']); exit; }
session_regenerate_id(true);
$_SESSION['fname'] = $rows[0]['fname'];
$_SESSION['lname'] = $rows[0]['lname'];
$_SESSION['status'] = $rows[0]['status'];
echo json_encode(['error'=>false,'message'=>'Login successful']);
