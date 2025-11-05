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
<h2 class="mt-30 page-title"> view Products </h2>
<ol class="breadcrumb mb-30">
<li class="breadcrumb-item active"> Products</li>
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
        <th>Product Name</th>
        <th>Product Price</th>
        <th>Product Image</th>
        <th>category_id</th>
        <th>subcategory_id</th>
        <th>text</th>
        <th>organic</th>
        <th>business_type</th>
        <th>packaging_size</th>
        <th>packaging_type</th>
        <th>location</th>
        
        <th>Action</th>
       
    </tr>
    
<?php
$sno=1;
$usrs_dtl="select * from all_product";
$qst_usrs_dtl=$db->query($usrs_dtl);
while($clct_usrs_dtl=$qst_usrs_dtl->fetch_assoc())
{
$id=$clct_usrs_dtl['id'];
$c_id = $clct_usrs_dtl['category_id'];

$usrss_dtl="select * from category where id='$c_id'";
$qst_usrs_dtxl=$db->query($usrss_dtl);
$dwtw = $qst_usrs_dtxl->fetch_assoc();

$SUBC_ID= $clct_usrs_dtl['subcategory_id'];

$uszrss_dtl="select * from sub_category where id='$SUBC_ID' and category_id='$c_id'";
$qst_usrss_dtxl=$db->query($uszrss_dtl);
$dwddtw = $qst_usrss_dtxl->fetch_assoc();
?>


<tr>
<td><?php echo $sno++;?></td>
<td><?php echo $clct_usrs_dtl['product_name'];?></td>
<td><?php echo $clct_usrs_dtl['price'];?></td>
<td><img src="product_image/<?php echo $clct_usrs_dtl['product_image1'];?>" style="width:150px;height:100px"></td>
<td><?php echo $dwtw['category_name'];?></td>
<td><?php echo $dwddtw['subcategory_name'];?></td>
<td><?php echo substr($clct_usrs_dtl['description'],0,200);?></td>
<td><?php echo $clct_usrs_dtl['organic'];?></td>
<td><?php echo $clct_usrs_dtl['business_type'];?></td>
<td><?php echo $clct_usrs_dtl['packaging_size'];?></td>
<td><?php echo $clct_usrs_dtl['packaging_type'];?></td>
<td><?php echo $clct_usrs_dtl['location'];?></td>


 <td><a href='product_detele.php?id=<?php echo $id?>' class='btn btn-danger'>
     <i class='fa fa-trash'></i></a>
     <a href='product_edit.php?id=<?php echo $id?>' class='btn btn-info'>
     <i class='fa fa-edit'></i></a>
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