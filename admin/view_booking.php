<?php
@ob_start();
session_start();
require_once 'config/config.php';
require_once 'config/helper.php';

if (!empty($_SESSION['logintype'])) {
    
if ($_SESSION['ibc'] != session_id()) {
header('Location: index.php');
exit;
}
} else {
header('Location: login.php');
exit;
}
$logintype = $_SESSION['logintype'];
$a_idchk = $_SESSION['a_id'];

$ausernmae = $_SESSION['a_name'];
ob_start("ob_html_compress");
$comp_select = $db->query("SELECT * FROM `admin`");
$comp_fetch = $comp_select->fetch_object();
//$a_company = $comp_fetch->a_company;
$check_a_name = $_SESSION['a_name'];

?>

<?php include 'header.php'; ?>
<?php

?>
<div id="layoutSidenav_content">
<main>
<div class="container-fluid">
<h2 class="mt-30 page-title">Booking Enquiry</h2>
<ol class="breadcrumb mb-30">
<li class="breadcrumb-item active">Booking Enquiry</li>
</ol>

<?php 
if($usr_typ==1)
{
?>
<div>

<h1 class="text-center">View Booking</h1>




<div class='table table-responsive'>
<table class='table'>
    
    <tr>
          <th>Sno</th>
          <th>Slot Name</th>
          <th>Slot Image</th>
          <th>User Name</th>
          <th>Phone</th>
           <th>Email</th>
           <th>Price</th>
            <th>Slot Time</th>
         <th>Action</th>
    </tr>
    
<?php
$sno=1;
$usrs_dtl="select * from booking";
$qst_usrs_dtl=$db->query($usrs_dtl);
while($clct_usrs_dtl=$qst_usrs_dtl->fetch_assoc())
{
$id=$clct_usrs_dtl['id'];
$user_id= $clct_usrs_dtl['user_id'];
 $image = $clct_usrs_dtl['slot_image'];
 $time = $clct_usrs_dtl['end_date'];
 

$usrs_dtzzl="select * from register where id='$user_id'";
$qst_usrs_dtaal=$db->query($usrs_dtzzl);

$farara = $qst_usrs_dtaal->fetch_assoc();
$name=$farara['name'];
$email=$farara['email'];
$number=$farara['number'];

?>


<tr>
<td><?php echo $sno++;?></td>
<td><?php echo $clct_usrs_dtl['slot_name'];?></td>
<td><img src="slot_image/<?php echo $image;?>"style="height:50%;width:50%;"></td>
<td><?php echo $name;?></td>
<td><?php echo $number?></td>
<td><?php echo $email?></td>
<td><?php echo $clct_usrs_dtl['price'];?></td>
<td><?php echo $time?></td>

<td><a href='booking_delete.php?id=<?php echo $id?>' class='btn btn-danger'><i class='fa fa-trash'></i></a>
</td>
</tr>
    
<?php
}
?>
    
    
</table>
    
</div>

</div>
<?php 
}
?>
</div>
</main>

<?php include 'footer.php'; 

ob_flush();

?>