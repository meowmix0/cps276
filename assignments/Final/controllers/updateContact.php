<?php
require_once __DIR__ . '/../classes/Pdo_methods.php';
header('Content-Type: application/json');
require_once __DIR__ . '/../classes/Validation.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['error'=>true,'message'=>'Invalid request']); exit; }
$data = json_decode(file_get_contents('php://input'),true);
if (!is_array($data)) { echo json_encode(['error'=>true,'message'=>'Invalid data']); exit; }
$id = (int)($data['id'] ?? 0);
if ($id < 1) { echo json_encode(['error'=>true,'message'=>'Invalid ID']); exit; }
$validator = new Validation();
$errors = [];
$first_name = trim($data['first_name'] ?? '');
if ($first_name === '' || !$validator->checkFormat($first_name,'name')) { $errors['first_name'] = 'Enter a valid first name.'; }
$last_name = trim($data['last_name'] ?? '');
if ($last_name === '' || !$validator->checkFormat($last_name,'name')) { $errors['last_name'] = 'Enter a valid last name.'; }
$address = trim($data['address'] ?? '');
if ($address === '' || !$validator->checkFormat($address,'address')) { $errors['address'] = 'Enter a valid address.'; }
$city = trim($data['city'] ?? '');
if ($city === '' || !$validator->checkFormat($city,'city')) { $errors['city'] = 'Enter a valid city.'; }
$state = trim($data['state'] ?? '');
if ($state === '' || !$validator->checkFormat($state,'state')) { $errors['state'] = 'Enter a valid state.'; }
$zip_code = trim($data['zip_code'] ?? '');
if ($zip_code === '' || !$validator->checkFormat($zip_code,'zip')) { $errors['zip_code'] = 'Enter a valid zip code.'; }
$phone = trim($data['phone'] ?? '');
if ($phone === '' || !$validator->checkFormat($phone,'phone')) { $errors['phone'] = 'Enter a valid phone.'; }
$email = trim($data['email'] ?? '');
if ($email === '' || !$validator->checkFormat($email,'email')) { $errors['email'] = 'Enter a valid email.'; }
if (count($errors)) { echo json_encode(['error'=>true,'message'=>'Please correct the highlighted fields','errors'=>$errors]); exit; }
$pdo = new PdoMethods();
$result = $pdo->otherBinded('UPDATE contacts SET fname=:fname, lname=:lname, address=:address, city=:city, state=:state, zip=:zip, phone=:phone, email=:email WHERE id=:id', [[':fname',$first_name,'str'], [':lname',$last_name,'str'], [':address',$address,'str'], [':city',$city,'str'], [':state',$state,'str'], [':zip',$zip_code,'str'], [':phone',$phone,'str'], [':email',$email,'str'], [':id',$id,'int']]);
if ($result === 'error') { echo json_encode(['error'=>true,'message'=>'Database error']); exit; }
echo json_encode(['error'=>false,'message'=>'Contact updated successfully']);
