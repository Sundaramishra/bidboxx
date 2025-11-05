<?php 
include('admin/config/config.php');
$id = $_POST['modelId'];
session_start();
$m_id =$_SESSION['My_id'];
 $sql="UPDATE `data1` SET `model_id`='$id' where `my_id`='$m_id'";
mysqli_query($db,$sql);

   $slectmodal = "SELECT * FROM `varient` WHERE `model`=$id";
$querymadel = mysqli_query($db,$slectmodal);
while($showmodel = mysqli_fetch_assoc($querymadel))
{

    $id = $showmodel['id'];
    $varient = $showmodel['varient'];

?>

 <div class="col-lg-12 col-sm-12 ic-sec p-0">
                                                <div class="hght" onclick="varient(<?php echo $id; ?>,'<?php echo $varient; ?>')" id="brandlogoicon<?= $showyear['id']; ?>">
                                                     <h6><?php echo $varient; ?></h6>
                                                </div>
                                            </div>
                                            
                                            <?php } ?>
                                            