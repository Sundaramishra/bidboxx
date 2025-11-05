<?php
include('admin/config/config.php');
$date = $_POST['date'];
$sql="update admin set date='$date' where a_id='1'";
$res = $db->query($sql);

?>