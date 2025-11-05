<?php
session_start();
include"admin/config/config.php";
$state_id =$_POST['state_id'];
$my_id=$_SESSION['my_id'];

 $sql="update `data1` set `location_id`='$state_id' where my_id='$my_id'";
$res=$db->query($sql);
if($res){
    echo"<script>window.location.href='final.php?my_id=$my_id'</script>";
}
?>