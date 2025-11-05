<?php 
session_start();
// $m_id =$_SESSION['My_id'];

include('admin/config/config.php');
$id = $_POST['brandid'];

$rand = rand(1000,10000);
$_SESSION['My_id'] = $rand;
$sqlinsert = "INSERT INTO `data1`( `brand_id`, `my_id`) VALUES ('$id','$rand')";
mysqli_query($db,$sqlinsert);

 $slectyer = "SELECT * FROM `model` WHERE `brand_id`=$id and model>=2010 order by model desc";

$queryyer = mysqli_query($db,$slectyer);
?>

<?php 
while($showyear = mysqli_fetch_assoc($queryyer))
{
    $name = $showyear['model'];
    $idd = $showyear['id'];

?>

 <div class="col-lg-12 col-sm-12 ic-sec p-0">
    
                                                <div class="hght" onclick="yearss(<?php echo $idd; ?>,'<?php echo $name; ?>')" id="brandlogoicon<?= $showyear['id']; ?>">
                                                     <h6><?php echo $name; ?></h6>
                                                </div>
                                            </div>
                                            
                                            <?php } ?>
                                            