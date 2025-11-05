<?php 


$servername="localhost";
$username="bidboxx_data";
$password="@Tech7272#$";
$dbname="bidboxx_data";

$db= mysqli_connect($servername,$username,$password,$dbname);

if (!$db) {
	die("connection failed". mysqli_connect_error());
}

/*function return_response($data){
	echo json_encode($data);
}

function pre($data){
	echo "<pre>";
	print_r($data);
	echo "</pre>";
}
*/


?>