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

<h1 class="text-center">Add Blog</h1>

 <form action="" method='POST' enctype='multipart/form-data'>
     <div class='row'>
    
    
     <div class="form-group col-md-12">
      <label for="pwd">Category Image:</label>
      <input type="file" class="form-control" name='ctgy_img' id="pwd" id=''>
    </div>
 <div class="form-group col-md-12">
      <label for="pwd">Category:</label>
      <input type="text" placeholder='Enter Category'  class="form-control" name='ctgy' id="pwd" placeholder="Enter Amount" id=''>
    </div>

    <div class='col-md-12'>
        
        <button type='submit' class='btn btn-danger' name='sbmt'>Submit</button>
    </div>
    </div>
    </form>

<?php 
if(isset($_POST['sbmt']))
{
    $ctgey=$_POST['ctgy'];
   
   
$filename6 = $_FILES["ctgy_img"]["name"];
$tempname6 = $_FILES["ctgy_img"]["tmp_name"];    
$folder6= "category_image/".$filename6;
move_uploaded_file($tempname6, $folder6);
    
    $ad_trsc_hsty="insert into category set 
    category_name='$ctgey',
    category_image='$filename6'";
    $qst_ad_trsc_hsty=$db->query($ad_trsc_hsty);
    
    if($qst_ad_trsc_hsty)
    {
        echo "<script>window.alert('category Added Successfully');window.location='';</script>";
    }
    else
    {
        echo "<script>window.alert('Error');window.location='';</script>";
    }
        
    
    
    
}

?>













</div>

</div>
</main>

<?php include 'footer.php'; 

ob_flush();

?>