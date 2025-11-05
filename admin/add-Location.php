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

<h1 class="text-center">Add Location</h1>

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
         <label for="pwd">Year:</label>
         <select class="form-control" name='model_id' id="model_id">
         </select>
        </div>
         <div class="form-group col-md-6">
      <label for="pwd">Modal:</label>
      
     <select class="form-control" name='year_id' id="year_id">
         <option>Select Here</option>
         <?php
         $sqlmm ="select * from year order by id desc";
         $resd =$db->query($sqlmm);
         while($roe =$resd->fetch_assoc()){
         ?>
         <option value='<?php echo $roe['id'];?>'><?php echo $roe['year'];?></option>
         <?php } ?>
          </select>
        </div>
        <div class="form-group col-md-6">
      <label for="pwd">Varient Name:</label>
    <select class="form-control" name='Varient_id' id="Varient_id"> </select>
        </div>
         <!--<div class="form-group col-md-6">
      <label for="pwd">Modal No:</label>
     <select class="form-control" name='year_id' id="year_id"> </select>
        </div>-->
        <div class="form-group col-md-6">
         <label for="pwd">OwnerShip:</label>
          <select class="form-control" name='owner_id' id="owner_id"> </select>
        </div>
         <div class="form-group col-md-6">
         <label for="pwd">FuelType:</label>
          <select class="form-control" name='Fuletype_id' id="Fuletype_id">
              
               </select>
        </div>
        <div class="form-group col-md-6">
         <label for="pwd">KM Driven:</label>
          <select class="form-control" name='Driven_id' id="Driven_id">
              
               </select>
        </div>
        <div class="form-group col-md-6">
      <label for="pwd">Location:</label>
     <select class="form-control" name='location' placeholder="Enter location" id="location">
         <option value="Andhra Pradesh">Andhra Pradesh</option>
            <option value="Andaman and Nicobar Islands">Andaman and Nicobar Islands</option>
            <option value="Arunachal Pradesh">Arunachal Pradesh</option>
            <option value="Assam">Assam</option>
            <option value="Bihar">Bihar</option>
            <option value="Chandigarh">Chandigarh</option>
            <option value="Chhattisgarh">Chhattisgarh</option>
            <option value="Dadar and Nagar Haveli">Dadar and Nagar Haveli</option>
            <option value="Daman and Diu">Daman and Diu</option>
            <option value="Delhi">Delhi</option>
            <option value="Lakshadweep">Lakshadweep</option>
            <option value="Puducherry">Puducherry</option>
            <option value="Goa">Goa</option>
            <option value="Gujarat">Gujarat</option>
            <option value="Haryana">Haryana</option>
            <option value="Himachal Pradesh">Himachal Pradesh</option>
            <option value="Jammu and Kashmir">Jammu and Kashmir</option>
            <option value="Jharkhand">Jharkhand</option>
            <option value="Karnataka">Karnataka</option>
            <option value="Kerala">Kerala</option>
            <option value="Madhya Pradesh">Madhya Pradesh</option>
            <option value="Maharashtra">Maharashtra</option>
            <option value="Manipur">Manipur</option>
            <option value="Meghalaya">Meghalaya</option>
            <option value="Mizoram">Mizoram</option>
            <option value="Nagaland">Nagaland</option>
            <option value="Odisha">Odisha</option>
            <option value="Punjab">Punjab</option>
            <option value="Rajasthan">Rajasthan</option>
            <option value="Sikkim">Sikkim</option>
            <option value="Tamil Nadu">Tamil Nadu</option>
            <option value="Telangana">Telangana</option>
            <option value="Tripura">Tripura</option>
            <option value="Uttar Pradesh">Uttar Pradesh</option>
            <option value="Uttarakhand">Uttarakhand</option>
            <option value="West Bengal">West Bengal</option>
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
       $owner_id =$_POST['owner_id'];
       $Fuletype_id =$_POST['Fuletype_id'];
       $Driven_id =$_POST['Driven_id'];
       $location =$_POST['location'];
    $ad_trsc_hsty="INSERT INTO `location`( `brand_id`, `model_id`, `varient_id`,`year_id`,`owner_id`,`Fueltype_id`,`Driven_id`,`location`) 
    VALUES ('$brand_id','$model_id','$Varient_id','$year_id','$owner_id','$Fuletype_id','$Driven_id','$location')";
    
    $qst_ad_trsc_hsty=$db->query($ad_trsc_hsty);
    
    if($qst_ad_trsc_hsty)
    {
        echo "<script>window.alert('Location Added Successfully');window.location='';</script>";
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
$('#model_id').change(function(){
var model_id=$('#model_id').val();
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
$('#owner_id').html(data);

}
});
});
});
</script>
<!--<script>
$(document).ready(function(){
$('#year_id').change(function(){
var year_id=$('#year_id').val();
$.ajax({
url: "year_id_ajax.php",
type: "POST",
data    : {year_id:year_id},
cache: false,
success: function(data){
$('#owner_id').html(data);

}
});
});
});
</script>-->
<script>
$(document).ready(function(){
$('#owner_id').change(function(){
var owner_id=$('#owner_id').val();

$.ajax({
url: "owner_id_ajax.php",
type: "POST",
data    : {owner_id:owner_id},
cache: false,
success: function(data){
$('#Fuletype_id').html(data);

}
});
});
});
</script>
<script>
$(document).ready(function(){
$('#Fuletype_id').change(function(){
var Fuletype_id=$('#Fuletype_id').val();

$.ajax({
url: "Fuletype_id_ajax.php",
type: "POST",
data    : {Fuletype_id:Fuletype_id},
cache: false,
success: function(data){
$('#Driven_id').html(data);

}
});
});
});
</script>
</div>
</main>

<?php include 'footer.php'; 

ob_flush();

?>