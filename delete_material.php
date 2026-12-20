<?php
require_once __DIR__ . '/includes/auth.php'; ebuddy_require_role('admin'); require_once __DIR__ . '/db_connect.php';
$id=(int)($_POST['id']??0);if($id<1)ebuddy_redirect('manage_materials.php');
$stmt=$conn->prepare('SELECT file_path FROM materials WHERE id=?');$stmt->bind_param('i',$id);$stmt->execute();$row=$stmt->get_result()->fetch_assoc();$stmt->close();
if($row){$del=$conn->prepare('DELETE FROM materials WHERE id=?');$del->bind_param('i',$id);$del->execute();$del->close();$path=realpath(__DIR__.'/'.$row['file_path']);$uploads=realpath(__DIR__.'/uploads');if($path&&$uploads&&str_starts_with($path,$uploads.DIRECTORY_SEPARATOR)&&is_file($path))@unlink($path);}
ebuddy_redirect('manage_materials.php');
