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
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.3.4/css/buttons.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.2/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<script src='https://code.jquery.com/jquery-3.5.1.js'></script>
<script src='https://cdn.datatables.net/1.13.2/js/jquery.dataTables.min.js'></script>
<script src='https://cdn.datatables.net/buttons/2.3.4/js/dataTables.buttons.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js'></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js'></script>
<script src='https://cdn.datatables.net/buttons/2.3.4/js/buttons.html5.min.js'></script>
<script src='https://cdn.datatables.net/buttons/2.3.4/js/buttons.print.min.js'></script>
<script>
    $(document).ready(function() {
    $('#example').DataTable( {
        dom: 'Bfrtip',
        buttons: [
            'copy', 'csv', 'excel', 'pdf', 'print'
        ]
    } );
} );
</script>
<div id="layoutSidenav_content">
<main>
<div class="container-fluid">
<h2 class="mt-30 page-title"> View Scrap Data </h2>
<ol class="breadcrumb mb-30">
<li class="breadcrumb-item active"> View Scrap Data</li>
</ol>

<?php 
if($usr_typ==1)
{
?>
<div>
 <form method='post' action=''>
    <input type='submit' value='Delete'onclick="return confirm('Are You Sure Want To Delete This Data')" name='but_delete' class="btn btn-danger"><br><br>
<div class='table table-responsive'>
<table id="example" class="display nowrap" style="width:100px;" >
     <thead> 
    
    <tr>
        <th>Sno</th>
         <th> Name</th>
          <th> Number</th>
           <th>Address</th>
          
        <th>Brand Name</th>
        <th>Year</th>
        <th>Modal Name</th>
        
        <th>Fuel Type </th>
        <th>KM Driven</th>
        <th>Location</th>
        <th>Action</th>
       
    </tr>
     </thead> 
      <tbody> 
<?php
$sno=1;
$usrs_dtla="select * from  finaldata2";
$qst_usrsd_dtl=$db->query($usrs_dtla);
while($data=$qst_usrsd_dtl->fetch_assoc())
{   
    $id =$data['id'];
    $my_id =$data['my_id'];
    $usrs_dtl="select * from  scrap where my_id='$my_id'";
    $qst_usrs_dtl=$db->query($usrs_dtl);
    $data2=$qst_usrs_dtl->fetch_assoc();
   
     $location_id =$data2['location_id'];
     $km_id =$data2['km_id'];
     $fuel_id =$data2['fuel_id'];
     $brand_id =$data2['brand_id'];
     $model_id =$data2['model_id'];
     $year_id =$data2['year_id'];


$sqlbrand="select * from brand where id='$brand_id'";
$resbrand=$db->query($sqlbrand);
$branddata = $resbrand->fetch_assoc();
$brand_name = $branddata['name'];
$sqlyear="select * from model where id='$year_id'";
$resyear=$db->query($sqlyear);
$yeardata = $resyear->fetch_assoc();
$year_name = $yeardata['model'];
$sqlydd="select * from year where id='$model_id'";
$rexxsxyear=$db->query($sqlydd);
$yeardssata = $rexxsxyear->fetch_assoc();
$modfdd_name = $yeardssata['year'];



$sqlysdsdd="select * from Fuletype where id='$fuel_id'";
$reaownerr1=$db->query($sqlysdsdd);
$yeardssatassw = $reaownerr1->fetch_assoc();
$fuel_name = $yeardssatassw['fueltype'];

$sq="select * from kmDriven where id='$km_id'";
$r=$db->query($sq);
$yer = $r->fetch_assoc();
$km_name = $yer['kmDriven'];

$sqlocation="select * from location where id='$location_id'";
$ddr=$db->query($sqlocation);
$yecccr = $ddr->fetch_assoc();
$location_name = $yecccr['location'];


?>


<tr id='tr_<?= $id ?>'>
<td><?php echo $sno++;?></td>
<td><?php echo $data['name'];?></td>
<td><?php echo $data['number'];?></td>
<td><?php echo $data['address'];?></td>

<td><?php echo $brand_name;?></td>
<td><?php echo $year_name;?></td>
<td><?php echo $modfdd_name;?></td>

<td><?php echo $fuel_name;?></td>
<td><?php echo $km_name;?></td>
<td><?php echo $location_name;?></td>
 <td>
    
     <input type='checkbox' name='delete[]' value='<?= $id ?>' >
     <button class="btn btn-success"><a href='view_image.php?id=<?php echo $id?>' style="color:white;">View Img</a></button>
     </td>
</tr>
    
<?php
}
?>
  </tbody> 
  <tfoot>
       <tr>
        <th>Sno</th>
         <th> Name</th>
          <th> Number</th>
           <th>Address</th>
          
        <th>Brand Name</th>
        <th>Year</th>
        <th>Modal Name</th>
        
        <th>Fuel Type </th>
        <th>KM Driven</th>
        <th>Location</th>
        <th>Action</th>
       
    </tr> 
  </tfoot>
    
</table>
    
</div>
 </form>
</div>
<?php 
}
?>
</div>
</main>
<?php 
if(isset($_POST['but_delete'])){

  if(isset($_POST['delete'])){
    foreach($_POST['delete'] as $deleteid){

      $deleteUser = "DELETE from finaldata2 WHERE id='$deleteid'";
      $dadad =mysqli_query($db,$deleteUser);
      if($dadad){
          echo"<script>alert('Data Delete Successfully!!!');window.location.href='view-Scrap-final_data.php'</script>";
      }else{
          echo"<script>alert('Try Again!!!');window.location.href='view-Scrap-final_data.php'</script>"; 
      }
    }
  }
 
}
?>	
<?php include 'footer.php'; 

ob_flush();

?>