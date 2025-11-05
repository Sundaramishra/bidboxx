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
$a_company = $comp_fetch->a_company;
$check_a_name = $_SESSION['a_name'];

?>

<?php include 'header.php'; ?>
<?php

?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>


<div id="layoutSidenav_content">
<main>
<div class="container-fluid">
<h2 class="mt-30 page-title">Dashboard</h2>
<ol class="breadcrumb mb-30">
<li class="breadcrumb-item active">Dashboard</li>
</ol>


<div>

<h1 class="text-center">My Commission</h1>

 <form action="" method='POST' enctype='multipart/form-data'>
     <div class='row'>
    <div class="form-group col-md-6">
      <label for="pwd">Vendor Name:</label>
      <select name="vendor_name" class="form-control" id="vendor_id">
        <?php 
       
           $sql2 ="select * from vendor";
          $res2=$db->query($sql2);
          while($f =  $res2->fetch_assoc()){
            $id =$f['id'];
        ?>
       echo" <option value="<?php echo  $id;?>"><?php echo $f['display_name'];?></option>";
        <?php } 
         ?>
      </select>
     
    </div>
       
       <div id="vendor_product" class="form-group col-md-6">
       
       </div>
       <div class="form-group col-md-6">
          <label for="pwd">Commission (%)</label>
       <input type="text" name="percent" class="form-control" id="" value='<?php echo $grand;?>' >
       </div>
        <div  class="form-group col-md-6">
        <label for="pwd">Total</label>
       <input type="text"  name="totla" class="form-control" id="product_price" readonly >
       </div>
       
        <div class='col-md-12'>
        
        <button type='submit' class='btn btn-danger' name='sbmt'>Submit</button>
    </div>
    </div>
    </form>

<?php 
if(isset($_POST['sbmt']))
{
      $vendor_name=$_POST['vendor_name'];
      $percent=$_POST['percent'];
      $totla=$_POST['totla'];
      $g_ttol= $totla*($percent/100);
      $vendor_total =$totla-$g_ttol;
  
      //$sql ="select * from bank_account";
      //$rse =$db->query($sql);
      //$fetch =$rse->fetch_assoc();
      //$bank_name = $fetch['bank_name'];
      //$ifsc = $fetch['ifsc'];
      //$account_number= $fetch['account_number'];
      //$branch_name = $fetch['branch_name'];
      //$account_holder_name = $fetch['account_holder_name'];
      //$mobile = $fetch['mobile'];
  
       $sqldd ="select * from admin_account where vendor_id='$vendor_name'";
       $r =$db->query($sqldd);
       $count =mysqli_num_rows($r);
      if($count==1){

        $sqlld ="UPDATE `admin_account` SET `amount`='$g_ttol',`percent`='$percent' WHERE vendor_id='$vendor_name'";
        $rr =$db->query($sqlld);
         echo "<script>window.alert('Amount Updated Successfully');</script>";
        
        
        
        
        
      }
  else if($count==0)
  {
  $sqll ="INSERT INTO `admin_account`(`amount`,`vendor_id`,`percent`) VALUES ('$g_ttol','$vendor_name','$percent')";
  $db->query($sqll);
  
    //$ad_trsc_hsty="INSERT INTO `bank_account`( `bank_name`, `ifsc`, `account_number`, `branch_name`, `account_holder_name`, `mobile`, `amount`) 
  //  VALUES ('$bank_name','$ifsc','$account_number','$branch_name','$account_holder_name','$mobile','$vendor_total')";
   // $qst_ad_trsc_hsty=$db->query($ad_trsc_hsty);
    
    if($qst_ad_trsc_hsty)
   {
        echo "<script>window.alert('Amount Added Successfully');</script>";
    }
  }
        
    
    
    
}

?>


</div>
  <center><h3>Admin Commission</h3></center>
  <table class="table">
    <thead>
       <tr>
         <th>sr.no</th>
         <th>vendor name</th>
         <th>my commission(%)</th>
          <th>Total Amount </th>
         <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php 
      $sqlllc ="select * from admin_account ORDER BY id DESC";
       $rseshfd =$db->query($sqlllc);
      $gdg =1;
      while($acc_fetch=$rseshfd->fetch_assoc()){
      $vendor_id=$acc_fetch['vendor_id'];
      $percent=$acc_fetch['percent'];
      $amount=$acc_fetch['amount'];
        $id=$acc_fetch['id'];
        
      $sqld="select * from vendor where id='$vendor_id'";
      $rete = $db->query($sqld);
        while($fe = $rete->fetch_assoc()){
          $vendor_name =$fe['display_name'];
      ?>
       <tr>
         <td><?php echo $gdg++;?></td>
          <td><?php echo $vendor_name;?></td>
          <td><?php echo $percent;?>%</td>
          <td><?php echo $amount?></td>
         <td><button class="btn btn-danger"><a href='commission_dlt.php?id=<?php echo $id;?>'><span class="fa fa-trash"></span></a></button></td>
      </tr>
      <?php 
          }
      } ?>
    </tbody>
  </table>
  
  
  
  
  
</div>
</main>
<script>
$(document).ready(function(){
$('#vendor_id').change(function(){
var venr_id=$('#vendor_id').val();

$.ajax({
url: "get_vendor_id_ajax.php",
type: "POST",
data    : {txt1:venr_id},
cache: false,
success: function(data){
$('#vendor_product').html(data);

}
});
});
});
</script>
  
  
  
  <script>
$(document).ready(function(){
$('#vendor_id').change(function(){
var venr_id=$('#vendor_id').val();
$.ajax({
url: "get_vendor_total_ajax.php",
type: "POST",
data    : {txt1:venr_id},
cache: false,
success: function(data){
 alert(data);
  $('#product_price').val(data);


}
});
});
});
</script>
  
  
  
  
  
  
 
  
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="jquery-3.6.0.min.js"></script>
<?php include 'footer.php'; 

ob_flush();

?>