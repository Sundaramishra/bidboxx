<?php 
session_start();
// $m_id =$_SESSION['My_id'];

include('admin/config/config.php');
$id = $_POST['brandid'];

$rand = rand(1000,10000);
$_SESSION['My_id'] = $rand;
$sqlinsert = "INSERT INTO `scrap`(`brand_id`, `my_id`) VALUES ('$id','$rand') ";
mysqli_query($db,$sqlinsert);
$slectyer = "SELECT * FROM `model` WHERE `brand_id`=$id and model<=2010 ORDER BY model DESC";
$queryyer = mysqli_query($db,$slectyer);
while($showyear = mysqli_fetch_assoc($queryyer))
{
    $name = $showyear['model'];
    $iddd = $showyear['id'];

?>

 <div class="col-lg-12 col-sm-12 p-0 ic-sec">
                                                <div class="hght" onclick="yearss12(<?php echo $iddd; ?>,'<?php echo $name; ?>')" id="brandlogoicon12<?= $showyear['id']; ?>">
                                                     <h6><?php echo $name; ?></h6>
                                                </div>
                                            </div>
                                            
                                            <?php } ?>
                                            