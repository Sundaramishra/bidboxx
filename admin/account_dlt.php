<?php 

require_once 'config/config.php';
require_once 'config/helper.php';

$id=$_REQUEST['id'];
$sqll ="delete from bank_account where id='$id'";
$res =$db->query($sqll);
if($res){
echo "<script>alert('account deleted successfully...');window.location.href='view_account.php'</script>";
}
?>