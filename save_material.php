<?php
require_once __DIR__ . '/includes/auth.php'; ebuddy_require_role('admin'); require_once __DIR__ . '/db_connect.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){ebuddy_redirect('upload_material.php');}
$title=trim($_POST['title']??'');$department=trim($_POST['department']??'');$class=trim($_POST['class']??'');$type=trim($_POST['type']??'');$subject=trim($_POST['subject']??'');
if($title===''||$department===''||$class===''||$type===''||$subject===''||empty($_FILES['pdf'])){http_response_code(400);exit('Please complete all fields and select a PDF file.');}
$file=$_FILES['pdf'];if($file['error']!==UPLOAD_ERR_OK||$file['size']>15*1024*1024){http_response_code(400);exit('Upload failed or file exceeds 15 MB.');}
$finfo=new finfo(FILEINFO_MIME_TYPE);if($finfo->file($file['tmp_name'])!=='application/pdf'){http_response_code(400);exit('Only PDF files are accepted.');}
$uploadDir=__DIR__.'/uploads';if(!is_dir($uploadDir))mkdir($uploadDir,0755,true);$safeName=bin2hex(random_bytes(12)).'.pdf';$relative='uploads/'.$safeName;
if(!move_uploaded_file($file['tmp_name'],$uploadDir.'/'.$safeName)){http_response_code(500);exit('Unable to save uploaded file.');}
$stmt=$conn->prepare('INSERT INTO materials (title,department,class,type,subject,file_path) VALUES (?,?,?,?,?,?)');$stmt->bind_param('ssssss',$title,$department,$class,$type,$subject,$relative);
if($stmt->execute()){ebuddy_redirect('manage_materials.php');} @unlink($uploadDir.'/'.$safeName);http_response_code(500);exit('Unable to save material details.');
