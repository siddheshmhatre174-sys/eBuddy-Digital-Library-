<?php
require_once __DIR__ . '/includes/auth.php'; ebuddy_require_role('admin'); require_once __DIR__ . '/db_connect.php';$id=(int)($_GET['id']??0);if($id>0){$stmt=$conn->prepare('DELETE FROM students WHERE id=?');$stmt->bind_param('i',$id);$stmt->execute();$stmt->close();}ebuddy_redirect('manage_students.php');
