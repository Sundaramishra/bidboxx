<?php
session_start();
include"admin/config/config.php";
$location_id =$_POST['locationId'];

$m_id =$_SESSION['My_id'];

   $sql="update `scrap` set `location_id`='$location_id' where my_id='$m_id'";
$res=$db->query($sql);
  ?>