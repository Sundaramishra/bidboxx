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
<h2 class="mt-30 page-title"> view Varient </h2>
<ol class="breadcrumb mb-30">
<li class="breadcrumb-item active"> Varient</li>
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
        <th>Brand Name</th>
        <th>Year</th>
        <th>Modal Name</th>
        <th>Varient Name</th>
        <th>Action</th>
       
    </tr>
     </thead> 
      <tbody> 
<?php
$sno=1;
$usrs_dtl="select * from varient order by id desc";
$qst_usrs_dtl=$db->query($usrs_dtl);
while($clct_usrs_dtl=$qst_usrs_dtl->fetch_assoc())
{
$id=$clct_usrs_dtl['id'];
$brand_id=$clct_usrs_dtl['brand_id'];
$usrs_xxdtl="select * from brand where id='$brand_id'";
$qst_usrsddd_dtl=$db->query($usrs_xxdtl);
$daata =$qst_usrsddd_dtl->fetch_assoc();

$model_id=$clct_usrs_dtl['model_id'];
$usrs="select * from model where id='$model_id'";
$qst_usrsdd=$db->query($usrs);
$daatass =$qst_usrsdd->fetch_assoc();


$m_id=$clct_usrs_dtl['model'];
$sqlm="SELECT * FROM `year` WHERE id='$m_id'";
$rsesem=$db->query($sqlm);
$dataatat =$rsesem->fetch_assoc();
$m = $dataatat['year'];
?>


<tr id='tr_<?= $id ?>'>
<td><?php echo $sno++;?></td>
<td><?php echo $daata['name'];?></td>
<td><?php echo $daatass['model'];?></td>
<td><?php echo $m;?></td>
<td><?php echo $clct_usrs_dtl['varient'];?></td>
 <td>
     <!--<a href='verient-delete.php?id=<?php echo $id?>'onclick="return confirm('Are You Sure Want To Delete This Data')" class='btn btn-danger'>
     <i class='fa fa-trash'></i></a>-->
     <input type='checkbox' name='delete[]' value='<?= $id ?>' >
     
     </td>
</tr>
    
<?php
}
?>
  </tbody> 
  <tfoot>
       <tr>
        <th>Sno</th>
        <th>Brand Name</th>
        <th>Year</th>
        <th>Modal Name</th>
        <th>Varient Name</th>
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

      $deleteUser = "DELETE from varient WHERE id='$deleteid'";
      $dadad =mysqli_query($db,$deleteUser);
      if($dadad){
          echo"<script>alert('Data Delete Successfully!!!');window.location.href='view-Varient.php'</script>";
      }else{
          echo"<script>alert('Try Again!!!');window.location.href='view-Varient.php'</script>"; 
      }
    }
  }
 
}
?>	
<?php include 'footer.php'; 

ob_flush();

?>