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
<h2 class="mt-30 page-title"> View Scrap Data Image </h2>
<ol class="breadcrumb mb-30">
<li class="breadcrumb-item active"> View Scrap Data Image</li>
</ol>

<?php 
if($usr_typ==1)
{
?>
<div>
<div class='table table-responsive'>
<table id="example" class="display nowrap" style="width:100px;" >
     <thead> 
    
    <tr>
       
         <th> RC</th>
         <th> Front Right</th>
         <th> Rear Left</th>
         <th> Front Right Tyres</th>
         <th> Front Left Tyres</th>
         <th> Rear Right Tyres</th>
          <th> Rear Left Tyres</th>
          <th> Video</th>
        <!-- <th> Action</th>-->
         
       
    </tr>
     </thead> 
      <tbody> 
<?php
$sno=1;
$id = $_GET['id'];
$usrs_dtla="select * from  finaldata2 where id='$id'";
$qst_usrsd_dtl=$db->query($usrs_dtla);
while($data=$qst_usrsd_dtl->fetch_assoc())
{   
    $id =$data['id'];
    $image_1 = $data['image1'];
    $image_2 = $data['image2'];
    $image_3 = $data['image3'];
    $image_4 = $data['image4'];
    $image_5 = $data['image5'];
    $image_6 = $data['image6'];
    $image_7 = $data['image7'];
    $video = $data['video'];
?>


<tr>
<td><img src='../brand/<?php echo $image_1?>' width="100px" height="100px;"><button class="btn btn-info"><a href='../brand/<?php echo $image_1?>' download><span class='fa fa-download'></span></a></button></td>
<td><img src='../brand/<?php echo $image_2?>' width="100px" height="100px;"><button class="btn btn-info"><a href='../brand/<?php echo $image_2?>' download><span class='fa fa-download'></span></a></button></td>
<td><img src='../brand/<?php echo $image_3?>' width="100px" height="100px;"><button class="btn btn-info"><a href='../brand/<?php echo $image_3?>' download><span class='fa fa-download'></span></a></button></td>
<td><img src='../brand/<?php echo $image_4?>' width="100px" height="100px;"><button class="btn btn-info"><a href='../brand/<?php echo $image_4?>' download><span class='fa fa-download'></span></a></button></td>
<td><img src='../brand/<?php echo $image_5?>' width="100px" height="100px;"><button class="btn btn-info"><a href='../brand/<?php echo $image_5?>' download><span class='fa fa-download'></span></a></button></td>
<td><img src='../brand/<?php echo $image_6?>' width="100px" height="100px;"><button class="btn btn-info"><a href='../brand/<?php echo $image_6?>' download><span class='fa fa-download'></span></a></button></td>
<td><img src='../brand/<?php echo $image_7?>' width="100px" height="100px;"><button class="btn btn-info"><a href='../brand/<?php echo $image_7?>' download><span class='fa fa-download'></span></a></button></td>
<td>

<video width="320" height="140" controls>
  <source src="../brand/<?php echo $video?>" type="" >
 
</video>



<button class="btn btn-info"><a href='../brand/<?php echo $video?>' download><span class='fa fa-download'></span></a></button></td>
<!--<td><button class="btn btn-info"><a href='download.php?id=<?php echo $id;?>'><span class='fa fa-download'></span></a></button></td>-->
 
</tr>
    
<?php
}
?>
  </tbody> 
  <tfoot>
      <tr>
      <th> RC</th>
         <th> Front Right</th>
         <th> Rear Left</th>
         <th> Front Right Tyres</th>
         <th> Front Left Tyres</th>
         <th> Rear Right Tyres</th>
          <th> Rear Left Tyres</th>
          <th> Video</th>
    </tr>
  
  </tfoot>
    
</table>
    
</div>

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