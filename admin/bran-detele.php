<?php
require_once 'config/config.php';
require_once 'config/helper.php';
$id=base64_decode($_GET['id']);
$sql="delete from brand where id='$id'";
$res=$db->query($sql);
if($res){
    echo"<script>alert('Data Deleted Successfully!!');window.location.href='view-brand.php'</script>";
}
else{
    echo"<script>alert('Try Again!!');window.location.href='view-brand.php'</script>";
}
?>