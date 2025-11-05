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

<h1 class="text-center">Add Varient</h1>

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
      <label for="pwd">Model No.:</label>
      <input type='text' placeholder='Enter Model No' class="form-control" name='mo_no' >
        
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
      $mo_no=$_POST['mo_no'];

    
    $ad_trsc_hsty="INSERT INTO `model`(`brand_id`, `model`) VALUES ('$brand_id','$mo_no')";
    
    $qst_ad_trsc_hsty=$db->query($ad_trsc_hsty);
    
    if($qst_ad_trsc_hsty)
    {
        echo "<script>window.alert('Model No. Added Successfully');window.location='';</script>";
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
alert('djjfkjsd');
$.ajax({
url: "sb_ctgy_ajax.php",
type: "POST",
data    : {txt1:pr_ctg_id},
cache: false,
success: function(data){
$('#prod_subctgy').html(data);

}
});

/*alert('sd');*/
});
});
</script>
</div>
</main>

<?php include 'footer.php'; 

ob_flush();

?>