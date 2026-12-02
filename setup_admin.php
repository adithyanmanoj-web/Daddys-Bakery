<?php
require 'config.php';
$users=json_read('users.json',[]);
foreach($users as $u){if(($u['is_admin']??false)===true){echo "An admin account already exists. No changes made.\n";exit;}}
$users[]=['id'=>'admin-001','name'=>'Bakery Administrator','email'=>'admin@daddysbakery.local','password'=>password_hash('BakeryDemo!2026',PASSWORD_DEFAULT),'is_admin'=>true];
json_write('users.json',$users);
echo "Development admin created.\nEmail: admin@daddysbakery.local\nPassword: BakeryDemo!2026\nChange this password before deployment.\n";
