<?php
session_start();
include"admin/config/config.php";
$kilo_id =$_POST['kilo_id'];
$my_id=$_SESSION['my_id'];

 $sql="update `data1` set `km_id`='$kilo_id' where my_id='$my_id'";
$res=$db->query($sql);
?>