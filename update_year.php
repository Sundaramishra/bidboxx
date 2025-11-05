<?php
/*Year Find*/
include('admin/config/config.php');
$myear_id =$_POST['modee_id'];
session_start();
$my_id=$_SESSION['my_id'];
$iser="update  `data1` set model_id='$myear_id' where my_id='$my_id'";
$resinrest=$db->query($iser);


?>