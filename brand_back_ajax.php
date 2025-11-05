<?php
/*Year Find*/
include('admin/config/config.php');
 $brand_id =$_POST['brand_id'];
 
 $sqlbrand ="select * from brand where id='$brand_id'";
 $resbrand=$db->query($sqlbrand);
 $brand_data = $resbrand->fetch_assoc();
 
 $brand_name = $brand_data['name'];
session_start();
$resd_id =$_SESSION['my_id'];
$iser="update  `data1` set `brand_id` where  `my_id`='$resd_id'";
$resinrest=$db->query($iser);
  $sql="select * from model where brand_id='$brand_id' order by model asc";
$res=$db->query($sql);

?>
