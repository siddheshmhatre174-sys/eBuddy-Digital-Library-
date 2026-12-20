<?php
require_once __DIR__ . '/includes/auth.php'; ebuddy_require_role('admin'); require_once __DIR__ . '/db_connect.php';
if($_SERVER['REQUEST_METHOD']==='POST'){$name=trim($_POST['name']??'');$email=strtolower(trim($_POST['email']??''));$branch=trim($_POST['branch']??'');$password=(string)($_POST['password']??'');if($name!==''&&filter_var($email,FILTER_VALIDATE_EMAIL)&&$branch!==''&&strlen($password)>=8){$hash=password_hash($password,PASSWORD_DEFAULT);$stmt=$conn->prepare('INSERT INTO students(name,email,password,branch) VALUES(?,?,?,?)');$stmt->bind_param('ssss',$name,$email,$hash,$branch);$stmt->execute();$stmt->close();}}
ebuddy_redirect('manage_students.php');
