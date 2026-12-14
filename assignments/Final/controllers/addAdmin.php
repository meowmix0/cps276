<?php
require_once __DIR__ . '/../classes/Pdo_methods.php';
header('Content-Type: application/json');
require_once __DIR__ . '/../classes/Validation.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['error'=>true,'message'=>'Invalid request']); exit; }
$data = json_decode(file_get_contents('php://input'),true);
if (!is_array($data)) { echo json_encode(['error'=>true,'message'=>'Invalid data']); exit; }
$validator = new Validation();
$errors = [];
$first_name = trim($data['first_name'] ?? '');
if ($first_name === '' || !$validator->checkFormat($first_name,'name')) { $errors['first_name'] = 'Enter a valid first name.'; }
$last_name = trim($data['last_name'] ?? '');
if ($last_name === '' || !$validator->checkFormat($last_name,'name')) { $errors['last_name'] = 'Enter a valid last name.'; }
$email = trim($data['email'] ?? '');
if ($email === '' || !$validator->checkFormat($email,'email')) { $errors['email'] = 'Enter a valid email.'; }
$status = trim($data['status'] ?? '');
if ($status === '' || !$validator->checkFormat($status,'status')) { $errors['status'] = 'Enter a valid status.'; }
$password = trim($data['password'] ?? '');
if ($password === '' || !$validator->checkFormat($password,'password')) { $errors['password'] = 'Enter a valid password.'; }
if (count($errors)) { echo json_encode(['error'=>true,'message'=>'Please correct the highlighted fields','errors'=>$errors]); exit; }
$pdo = new PdoMethods();
$duplicates = $pdo->selectBinded('SELECT id FROM admins WHERE email=:email', [[':email',$email,'str']]);
if ($duplicates === 'error') { echo json_encode(['error'=>true,'message'=>'Database error']); exit; }
foreach ($duplicates as $duplicate) {
if (true) { echo json_encode(['error'=>true,'message'=>'Email already exists','errors'=>['email'=>'Email already exists.']]); exit; }
}
$hash = password_hash($password,PASSWORD_DEFAULT);
$result = $pdo->otherBinded('INSERT INTO admins (fname, lname, email, status, password) VALUES (:fname, :lname, :email, :status, :password)', [[':fname',$first_name,'str'], [':lname',$last_name,'str'], [':email',$email,'str'], [':status',$status,'str'], [':password',$hash,'str']]);
if ($result === 'error') { echo json_encode(['error'=>true,'message'=>'Database error']); exit; }
echo json_encode(['error'=>false,'message'=>'Admin Information Added']);
