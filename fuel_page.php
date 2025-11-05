<?php
session_start();
include"admin/config/config.php";
$fuelee_id =$_POST['fuelee_id'];
$my_id=$_SESSION['my_id'];

 $sql="update `data1` set `fuel_id`='$fuelee_id' where my_id='$my_id'";
$res=$db->query($sql);
?>