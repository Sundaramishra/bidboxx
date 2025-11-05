<?php 

require_once 'config/config.php';
require_once 'config/helper.php';

$id=$_REQUEST['id'];
$sqll ="delete from owner where id='$id'";
$res =$db->query($sqll);
if($res){
echo "<script>alert('Data deleted successfully...');window.location.href='view-Ownership.php'</script>";
}
?>