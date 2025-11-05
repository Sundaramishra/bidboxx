<?php
include"admin/config/config.php";
$v_id =$_POST['ver_id'];
$resd_id=rand(1000,9999);
session_start();
$_SESSION['my_id']=$resd_id;

$sql="INSERT INTO `data1`(`verient_id`,`my_id`) VALUES ('$v_id','$resd_id')";
$res=$db->query($sql);
?>