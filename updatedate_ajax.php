<?php
include('admin/config/config.php');
$d= $_POST['d'];
 $sql="update admin set date='$d' where a_id=1";
$res = $db->query($sql);
if($res){echo 1;}else{echo 0;}
?>