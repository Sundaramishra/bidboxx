<?php
session_start();
include"admin/config/config.php";
$location_id =$_POST['locationId'];
$my_id=$_SESSION['My_id'];

   $sql="update `data1` set `location_id`='$location_id' where my_id='$my_id'";
  $res=$db->query($sql);
  ?>