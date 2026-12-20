<?php
require_once __DIR__ . '/includes/auth.php'; ebuddy_require_role('student'); require_once __DIR__ . '/db_connect.php';
if($_SERVER['REQUEST_METHOD']!=='POST')ebuddy_redirect('feedback.php');$name=trim($_POST['studentName']??'');$email=(string)($_SESSION['user_email']??'');$message=trim($_POST['message']??'');
if($name===''||$message===''){$_SESSION['auth_error']='Please provide your name and feedback message.';ebuddy_redirect('feedback.php');}
$stmt=$conn->prepare('INSERT INTO feedback (student_name,email,message) VALUES (?,?,?)');$stmt->bind_param('sss',$name,$email,$message);$stmt->execute();$stmt->close();$_SESSION['feedback_success']='Thank you for your feedback.';ebuddy_redirect('student_dashboard.php');
