<?php

require_once 'config/config.php';
require_once 'config/helper.php'; 

$idd = $_GET['id'];
$sql  = "select * from finaldata2 where id='$idd'";
$res = $db->query($sql);
$fetch = $res->fetch_assoc();
     $image = $fetch['image5'];

 $url ='https://emotionindia.com/bidboxx/'.$image; 

//$file_url = 'http://www.myremoteserver.com/file.exe';  
header('Content-Type: application/octet-stream');  
header("Content-Transfer-Encoding: Binary");   
header("Content-disposition: attachment; filename=\"" . basename($url) . "\"");   
readfile($url);  


?>