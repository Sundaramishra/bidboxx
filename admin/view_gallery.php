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
<h2 class="mt-30 page-title"> view Gallery </h2>
<ol class="breadcrumb mb-30">
<li class="breadcrumb-item active"> Gallery</li>
</ol>

<?php 
if($usr_typ==1)
{
?>
<div>

<div class='table table-responsive'>
<table class='table'>
    
    <tr>
        <th>Sno</th>
        
        <th>Image</th>
       
        <th>Action</th>
       
    </tr>
    
<?php
$sno=1;
$usrs_dtl="select * from gallery";
$qst_usrs_dtl=$db->query($usrs_dtl);
while($clct_usrs_dtl=$qst_usrs_dtl->fetch_assoc())
{
$id=$clct_usrs_dtl['id'];

?>


<tr>
<td><?php echo $sno++;?></td>
<td><img src='gallery/<?php echo $clct_usrs_dtl['image'];?>' style='width:100px;height:100px;'></td>

 <td><a href='gallery_dlt.php?id=<?php echo $id?>' class='btn btn-danger'>
     <i class='fa fa-trash'></i></a></td>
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