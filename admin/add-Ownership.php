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

<h1 class="text-center">Add Ownership</h1>

 <form action="" method='POST'>
     <div class='row'>
    <div class="form-group col-md-6">
      <label for="pwd">Brand:</label>
      <select class="form-control" name='brand' id="brand">
        
        <option value="">Choose Brand</option>
        <?php 
        
        $slt_ctgy="select * from brand";
        $qst_slt_ctgy=$db->query($slt_ctgy);
        while($clct_slt_ctgy=$qst_slt_ctgy->fetch_assoc())
        {
            $ctgy_nem=$clct_slt_ctgy['name'];
            $ctgy_id=$clct_slt_ctgy['id'];
        ?>
        <option value="<?php echo $ctgy_id?>"><?php echo $ctgy_nem;?></option>
        <?php 
        }
        ?>
        </select>
    </div>
 
<div class="form-group col-md-6">
      <label for="pwd"> Year:</label>
     <select class="form-control" name='model_id' id="model_id">
        </select>
        </div>
        <div class="form-group col-md-6">
      <label for="pwd">Modal:</label>
      
     <select class="form-control" name='year_id' id="year_idnew">
         
          </select>
        </div>
        
        
        <div class="form-group col-md-6">
      <label for="pwd">Varient Name:</label>
    <select class="form-control" name='Varient_id' id="Varient_id"> </select>
        </div>
         
        <div class="form-group col-md-6">
      <label for="pwd">Owner:</label>
     <select  class="form-control" name='owner' placeholder="Enter owner" id="owner">
         <option value='1st'>1st</option>
         <option value='2nd'>2nd</option>
         <option value='3rd'>3rd</option>
         <option value='4th'>4th</option>
         <option value='5th'>5th</option>
         </select>
        </div>
    <div class='col-md-12'>
        
        <button type='submit' class='btn btn-danger' name='sbmt'>Submit</button>
    </div>
    </div>
    </form>

<?php 
if(isset($_POST['sbmt']))
{
       $brand_id=$_POST['brand'];
      $model_id=$_POST['model_id'];
      $Varient_id=$_POST['Varient_id'];
       $year_id=$_POST['year_id'];
       $owner =$_POST['owner'];
    $ad_trsc_hsty="INSERT INTO `owner`( `brand_id`, `model_id`, `varient_id`,`year_id`,`owner`) 
    VALUES ('$brand_id','$model_id','$Varient_id','$year_id','$owner')";
    
    $qst_ad_trsc_hsty=$db->query($ad_trsc_hsty);
    
    if($qst_ad_trsc_hsty)
    {
        echo "<script>window.alert('Owner Added Successfully');window.location='';</script>";
    }
    else
    {
        echo "<script>window.alert('Error');window.location='';</script>";
    }
        
    
    
    
}

?>


</div>

<script>
$(document).ready(function(){
$('#brand').change(function(){
var brand_id=$('#brand').val();
$.ajax({
url: "brand_id_ajax.php",
type: "POST",
data    : {brand_id:brand_id},
cache: false,
success: function(data){
$('#model_id').html(data);

}
});
});
});
</script>

<script>
$(document).ready(function(){
$('#year_idnew').change(function(){
var model_id=$('#year_idnew').val();
alert(model_id);
$.ajax({
url: "model_id_ajax.php",
type: "POST",
data    : {model_id:model_id},
cache: false,
success: function(data){
$('#Varient_id').html(data);

}
});
});
});
</script>

<script>
$(document).ready(function(){
$('#Varient_id').change(function(){
var Varient_id=$('#Varient_id').val();
$.ajax({
url: "Varient_id_ajax.php",
type: "POST",
data    : {Varient_id:Varient_id},
cache: false,
success: function(data){
$('#year_id').html(data);

}
});
});
});
</script>
</div>
</main>
<script>
$(document).ready(function(){
$('#model_id').change(function(){
var model_id=$('#model_id').val();
var brand_id=$('#brand').val();

$.ajax({
url: "brand_id&&moddel_id_ajax.php",
type: "POST",
data    : {model_id:model_id,brand_id:brand_id},
cache: false,
success: function(data){

$('#year_idnew').html(data);
}
});
});
});
</script>
<?php include 'footer.php'; 

ob_flush();

?>