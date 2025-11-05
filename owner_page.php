<?php
session_start();
include"admin/config/config.php";
$owner_id =$_POST['owner_id'];
$my_id=$_SESSION['my_id'];

echo $sql="update `data1` set `owner_id`='$owner_id' where my_id='$my_id'";
$res=$db->query($sql);
?>